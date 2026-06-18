<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

DB::statement('alter table profiles drop constraint if exists profiles_user_status_check');
DB::statement("
    alter table profiles
    add constraint profiles_user_status_check
    check (user_status = any (array['Pelajar'::text, 'Staf'::text, 'Orang Luar'::text]))
");

echo "PROFILE_STAF_ALLOWED\n";
