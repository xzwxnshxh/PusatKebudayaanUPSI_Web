<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$email = strtolower(trim($argv[1] ?? ''));

if ($email === '') {
    fwrite(STDERR, "Usage: php scripts/mark-supabase-admin.php admin@example.com\n");
    exit(1);
}

$roleJson = json_encode([
    'role' => 'admin',
    'user_role' => 'admin',
    'is_admin' => true,
], JSON_THROW_ON_ERROR);

$user = DB::table('auth.users')
    ->whereRaw('lower(email) = ?', [$email])
    ->first();

if (!$user) {
    throw new RuntimeException('Admin user not found: ' . $email);
}

DB::statement(
    "update auth.users
     set raw_app_meta_data = coalesce(raw_app_meta_data, '{}'::jsonb) || ?::jsonb,
         raw_user_meta_data = coalesce(raw_user_meta_data, '{}'::jsonb) || ?::jsonb
     where id = ?",
    [$roleJson, $roleJson, $user->id]
);

echo "ADMIN_ROLE_UPDATED: {$email}\n";
