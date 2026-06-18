<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$id = DB::table('appointments')
    ->whereIn('status', ['Completed', 'Cancelled'])
    ->where(function ($query) {
        $query->whereNull('hidden_from_appointment_management')
            ->orWhere('hidden_from_appointment_management', false);
    })
    ->value('id');

if (!$id) {
    echo "NO_ARCHIVE_SAMPLE\n";
    exit(0);
}

app(App\Http\Controllers\AdminAppointmentController::class)
    ->bulkDelete(Illuminate\Http\Request::create('/admin/appointments/bulk-delete', 'DELETE', [
        'appointment_ids' => [$id],
    ]));

$hidden = (bool) DB::table('appointments')
    ->where('id', $id)
    ->value('hidden_from_appointment_management');

DB::table('appointments')
    ->where('id', $id)
    ->update([
        'hidden_from_appointment_management' => false,
        'updated_at' => now(),
    ]);

echo 'ARCHIVE_TEST_' . $id . '_' . ($hidden ? 'OK' : 'FAIL') . PHP_EOL;
