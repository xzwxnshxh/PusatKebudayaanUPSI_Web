<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$buckets = [
    'invoices',
    'item-images',
    'profile-images',
    'app-posters',
];

foreach ($buckets as $bucket) {
    DB::statement(
        "insert into storage.buckets (id, name, public) values (?, ?, true)
         on conflict (id) do update set public = excluded.public",
        [$bucket, $bucket]
    );
}

$statements = [
    "create policy \"Anyone can view invoices\" on storage.objects for select to public using (bucket_id = 'invoices')",
    "create policy \"Authenticated users can upload invoices\" on storage.objects for insert to authenticated with check (bucket_id = 'invoices')",
    "create policy \"Authenticated users can update invoices\" on storage.objects for update to authenticated using (bucket_id = 'invoices') with check (bucket_id = 'invoices')",
    "create policy \"Authenticated users can delete invoices\" on storage.objects for delete to authenticated using (bucket_id = 'invoices')",
    "create policy \"Anyone can view item images\" on storage.objects for select to public using (bucket_id = 'item-images')",
    "create policy \"Authenticated users can upload item images\" on storage.objects for insert to authenticated with check (bucket_id = 'item-images')",
    "create policy \"Authenticated users can update item images\" on storage.objects for update to authenticated using (bucket_id = 'item-images') with check (bucket_id = 'item-images')",
    "create policy \"Authenticated users can delete item images\" on storage.objects for delete to authenticated using (bucket_id = 'item-images')",
    "create policy \"Anyone can view profile images\" on storage.objects for select to public using (bucket_id = 'profile-images')",
    "create policy \"Authenticated users can upload profile images\" on storage.objects for insert to authenticated with check (bucket_id = 'profile-images')",
    "create policy \"Authenticated users can update profile images\" on storage.objects for update to authenticated using (bucket_id = 'profile-images') with check (bucket_id = 'profile-images')",
    "create policy \"Authenticated users can delete profile images\" on storage.objects for delete to authenticated using (bucket_id = 'profile-images')",
    "create policy \"Anyone can view app posters\" on storage.objects for select to public using (bucket_id = 'app-posters')",
    "create policy \"Authenticated users can upload app posters\" on storage.objects for insert to authenticated with check (bucket_id = 'app-posters')",
    "create policy \"Authenticated users can update app posters\" on storage.objects for update to authenticated using (bucket_id = 'app-posters') with check (bucket_id = 'app-posters')",
    "create policy \"Authenticated users can delete app posters\" on storage.objects for delete to authenticated using (bucket_id = 'app-posters')",
];

foreach ($statements as $statement) {
    try {
        DB::statement($statement);
    } catch (Throwable $e) {
        if (!str_contains($e->getMessage(), 'already exists')) {
            throw $e;
        }
    }
}

echo "STORAGE_POLICIES_READY\n";
