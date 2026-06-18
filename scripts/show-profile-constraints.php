<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo json_encode(DB::select("
    select conname, pg_get_constraintdef(oid) as definition
    from pg_constraint
    where conrelid = 'profiles'::regclass
    order by conname
"), JSON_PRETTY_PRINT) . PHP_EOL;
