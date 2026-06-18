<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$storage = app(App\Services\SupabaseStorage::class);

if (!$storage->isConfigured()) {
    fwrite(STDERR, "Supabase storage is not configured.\n");
    exit(1);
}

$mimeType = function (string $path): string {
    return mime_content_type($path) ?: 'application/octet-stream';
};

$localPathFromUrl = function (?string $url): ?string {
    $url = trim((string) $url);

    if ($url === '') {
        return null;
    }

    $path = parse_url($url, PHP_URL_PATH) ?: $url;
    $path = ltrim(str_replace('\\', '/', $path), '/');

    $candidates = [
        public_path($path),
        storage_path('app/public/' . $path),
    ];

    foreach ($candidates as $candidate) {
        if (is_file($candidate)) {
            return $candidate;
        }
    }

    return null;
};

$migrated = [
    'items' => 0,
    'posters' => 0,
    'profiles' => 0,
    'missing' => [],
];

$migrateUrl = function (?string $url, string $bucket, string $folder) use ($storage, $localPathFromUrl, $mimeType, &$migrated): ?string {
    $url = trim((string) $url);

    if ($url === '' || str_contains($url, '/storage/v1/object/public/')) {
        return $url ?: null;
    }

    $localPath = $localPathFromUrl($url);

    if (!$localPath) {
        $migrated['missing'][] = $url;
        return $url;
    }

    $objectPath = trim($folder, '/') . '/' . basename($localPath);

    return $storage->uploadPath($localPath, $mimeType($localPath), $bucket, $objectPath) ?: $url;
};

foreach (DB::table('items')->select('id', 'image_url', 'image_urls')->get() as $item) {
    $changed = false;
    $imageUrl = $migrateUrl($item->image_url ?? null, 'item-images', 'items');

    if ($imageUrl !== ($item->image_url ?? null)) {
        $changed = true;
    }

    $images = [];
    $rawImages = $item->image_urls ?? null;

    if (is_string($rawImages) && trim($rawImages) !== '') {
        $decoded = json_decode($rawImages, true);
        $images = is_array($decoded) ? $decoded : [];
    } elseif (is_array($rawImages)) {
        $images = $rawImages;
    }

    $newImages = [];

    foreach ($images as $image) {
        $newImage = $migrateUrl($image, 'item-images', 'items');
        $newImages[] = $newImage;

        if ($newImage !== $image) {
            $changed = true;
        }
    }

    if ($changed) {
        DB::table('items')->where('id', $item->id)->update([
            'image_url' => $imageUrl,
            'image_urls' => json_encode(array_values(array_filter($newImages))),
        ]);
        $migrated['items']++;
    }
}

foreach (DB::table('app_posters')->select('id', 'image_path')->get() as $poster) {
    $path = trim((string) ($poster->image_path ?? ''));

    if ($path === '' || str_contains($path, '/storage/v1/object/public/')) {
        continue;
    }

    $localPath = storage_path('app/public/' . str_replace('\\', '/', $path));

    if (!is_file($localPath)) {
        $migrated['missing'][] = $path;
        continue;
    }

    $url = $storage->uploadPath($localPath, $mimeType($localPath), 'app-posters', 'posters/' . basename($localPath));

    if ($url) {
        DB::table('app_posters')->where('id', $poster->id)->update([
            'image_path' => $url,
            'updated_at' => now(),
        ]);
        $migrated['posters']++;
    }
}

foreach (DB::table('profiles')->select('id', 'avatar_url', 'profile_image_url')->get() as $profile) {
    $avatarUrl = $migrateUrl($profile->avatar_url ?? null, 'profile-images', 'legacy');
    $profileImageUrl = $migrateUrl($profile->profile_image_url ?? null, 'profile-images', 'legacy');

    if ($avatarUrl !== ($profile->avatar_url ?? null) || $profileImageUrl !== ($profile->profile_image_url ?? null)) {
        DB::table('profiles')->where('id', $profile->id)->update([
            'avatar_url' => $avatarUrl,
            'profile_image_url' => $profileImageUrl,
            'updated_at' => now(),
        ]);
        $migrated['profiles']++;
    }
}

echo json_encode($migrated, JSON_PRETTY_PRINT) . PHP_EOL;
