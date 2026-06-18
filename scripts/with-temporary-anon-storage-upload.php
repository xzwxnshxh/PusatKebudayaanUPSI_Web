<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$buckets = "'item-images', 'profile-images', 'app-posters'";

$policies = [
    'Temporary anon upload migration' => "create policy \"Temporary anon upload migration\" on storage.objects for insert to anon with check (bucket_id in ({$buckets}))",
    'Temporary anon update migration' => "create policy \"Temporary anon update migration\" on storage.objects for update to anon using (bucket_id in ({$buckets})) with check (bucket_id in ({$buckets}))",
];

foreach ($policies as $statement) {
    try {
        DB::statement($statement);
    } catch (Throwable $e) {
        if (!str_contains($e->getMessage(), 'already exists')) {
            throw $e;
        }
    }
}

try {
    passthru(PHP_BINARY . ' ' . escapeshellarg(__DIR__ . '/migrate-local-images-to-supabase.php'), $exitCode);
} finally {
    foreach (array_keys($policies) as $policyName) {
        DB::statement('drop policy if exists "' . str_replace('"', '""', $policyName) . '" on storage.objects');
    }
}

exit($exitCode ?? 0);
