<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminItemController;
use App\Http\Controllers\AdminAppointmentController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\AdminAppointmentRecordController;
use App\Http\Controllers\AdminRentalRecordController;
use App\Http\Controllers\AdminAppContentController;

use App\Http\Middleware\AdminAuth;

/*
|--------------------------------------------------------------------------
| API UNTUK FLUTTER CLIENT APP
|--------------------------------------------------------------------------
| Route ini untuk app client baca senarai barang dan hantar appointment.
| Letak di luar middleware admin supaya app boleh akses.
|--------------------------------------------------------------------------
*/

Route::get('/api/items', function () {
    if (!Schema::hasTable('items')) {
        return response()->json([
            'message' => 'Table items tidak wujud.'
        ], 500);
    }

    $items = DB::table('items')
        ->orderBy('id', 'desc')
        ->get();

    return response()->json([
        'data' => $items
    ]);
});

Route::post('/api/appointments', function (Request $request) {
    if (!Schema::hasTable('appointments')) {
        return response()->json([
            'message' => 'Table appointments tidak wujud.'
        ], 500);
    }

    $request->validate([
        'item_id' => ['nullable'],
        'item_name' => ['required', 'string'],
        'category' => ['nullable', 'string'],
        'quantity' => ['required', 'integer', 'min:1'],
        'customer_name' => ['required', 'string'],
        'phone_number' => ['required', 'string'],
        'customer_type' => ['required', 'string'],
        'appointment_date' => ['required', 'date'],
        'appointment_time' => ['required', 'string'],
        'matric_no' => ['nullable', 'string'],
        'course' => ['nullable', 'string'],
        'staff_no' => ['nullable', 'string'],
        'ptj' => ['nullable', 'string'],
        'user_email' => ['nullable', 'email'],
    ]);

    $calculateExpectedReturnDate = function ($pickupDate) {
        $date = \Carbon\Carbon::parse($pickupDate)->startOfDay();
        $workingDays = 0;

        while ($workingDays < 3) {
            if (!$date->isWeekend()) {
                $workingDays++;
            }

            if ($workingDays < 3) {
                $date->addDay();
            }
        }

        return $date->toDateString();
    };

    $quantity = (int) $request->input('quantity', 1);
    $itemId = $request->input('item_id');

    DB::beginTransaction();

    try {
        $item = null;

        if ($itemId && Schema::hasTable('items')) {
            $item = DB::table('items')->where('id', $itemId)->lockForUpdate()->first();
        }

        if ($item) {
            if (($item->status ?? '') === 'Under Maintenance') {
                DB::rollBack();

                return response()->json([
                    'message' => 'Barang sedang dalam penyelenggaraan.'
                ], 422);
            }

            if ((int) ($item->quantity ?? 0) < $quantity) {
                DB::rollBack();

                return response()->json([
                    'message' => 'Stok barang tidak mencukupi.'
                ], 422);
            }
        }

        $price = 0;

        if ($item) {
            foreach (['price', 'rental_price', 'harga', 'harga_sewaan'] as $priceColumn) {
                if (isset($item->$priceColumn) && is_numeric($item->$priceColumn)) {
                    $price = (float) $item->$priceColumn;
                    break;
                }
            }
        }

        $totalPrice = $price * $quantity;

        $appointmentData = [];

        $set = function (array $columns, $value) use (&$appointmentData) {
            foreach ($columns as $column) {
                if (Schema::hasColumn('appointments', $column)) {
                    $appointmentData[$column] = $value;
                }
            }
        };

        $appointmentDate = $request->input('appointment_date');
        $appointmentTime = $request->input('appointment_time');
        $returnDate = $calculateExpectedReturnDate($appointmentDate);

        $timeParts = preg_split('/\s*-\s*/', $appointmentTime);
        $startTime = $timeParts[0] ?? null;
        $endTime = $timeParts[1] ?? null;

        $set(['item_id', 'barang_id'], $itemId);
        $set(['item_name', 'barang', 'nama_barang'], $request->input('item_name'));
        $set(['category', 'kategori'], $request->input('category'));
        $set(['quantity', 'kuantiti'], $quantity);

        $set(['client_name', 'customer_name', 'nama_pelanggan', 'name'], $request->input('customer_name'));
        $set(['phone_number', 'phone', 'nombor_telefon', 'no_telefon'], $request->input('phone_number'));
        $set(['client_type', 'customer_type', 'jenis_pelanggan'], $request->input('customer_type'));
        $set(['matric_no', 'no_matrik', 'student_id'], $request->input('matric_no'));
        $set(['programme', 'course', 'jurusan', 'jabatan'], $request->input('course'));
        $set(['staff_no', 'employee_no', 'nombor_pekerja'], $request->input('staff_no'));
        $set(['ptj', 'pusat_tanggungjawab'], $request->input('ptj'));

        $set(['pickup_date', 'appointment_date', 'tarikh_temu_janji', 'date'], $appointmentDate);
        $set(['appointment_time', 'masa_temu_janji', 'time'], $appointmentTime);
        $set(['appointment_start_time'], $startTime);
        $set(['appointment_end_time'], $endTime);
        $set(['return_date', 'expected_return_date'], $returnDate);

        $set(['user_email', 'email'], $request->input('user_email'));

        $set(['status', 'appointment_status'], 'Pending');
        $set(['payment_status', 'status_bayaran'], 'UNPAID');
        $set(['total_price', 'jumlah_harga', 'amount', 'total'], $totalPrice);

        if (Schema::hasColumn('appointments', 'stock_deducted')) {
            $appointmentData['stock_deducted'] = false;
        }

        if (Schema::hasColumn('appointments', 'created_at')) {
            $appointmentData['created_at'] = now();
        }

        if (Schema::hasColumn('appointments', 'updated_at')) {
            $appointmentData['updated_at'] = now();
        }

        if (empty($appointmentData)) {
            DB::rollBack();

            return response()->json([
                'message' => 'Tiada column yang sesuai dijumpai dalam table appointments.'
            ], 500);
        }

        $appointmentId = DB::table('appointments')->insertGetId($appointmentData);

        if ($itemId && Schema::hasTable('appointment_items')) {
            $appointmentItemData = [
                'appointment_id' => $appointmentId,
                'item_id' => $itemId,
                'quantity' => $quantity,
            ];

            if (Schema::hasColumn('appointment_items', 'returned_quantity')) {
                $appointmentItemData['returned_quantity'] = 0;
            }

            if (Schema::hasColumn('appointment_items', 'created_at')) {
                $appointmentItemData['created_at'] = now();
            }

            if (Schema::hasColumn('appointment_items', 'updated_at')) {
                $appointmentItemData['updated_at'] = now();
            }

            DB::table('appointment_items')->insert($appointmentItemData);
        }

        DB::commit();

        return response()->json([
            'message' => 'Appointment berjaya dihantar.',
            'id' => $appointmentId,
            'data' => $appointmentData
        ], 201);
    } catch (\Exception $e) {
        DB::rollBack();

        return response()->json([
            'message' => 'Gagal menghantar appointment.',
            'error' => $e->getMessage(),
        ], 500);
    }
})->withoutMiddleware([
    \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,
    \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
]);

/*
|--------------------------------------------------------------------------
| Main Route
|--------------------------------------------------------------------------
| Bila buka web, terus pergi ke Login Admin
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/admin/login');
});

/*
|--------------------------------------------------------------------------
| Admin Authentication
|--------------------------------------------------------------------------
| Route login mesti berada di luar middleware
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [AdminAuthController::class, 'showLogin']);
Route::post('/admin/login', [AdminAuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Protected Admin Routes
|--------------------------------------------------------------------------
| Semua route dalam group ini hanya boleh akses selepas admin login
|--------------------------------------------------------------------------
*/

Route::middleware([AdminAuth::class])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index']); 
    Route::post('/admin/posters/upload', [AdminAppContentController::class, 'uploadPoster']);
    Route::delete('/admin/posters/{poster}', [AdminAppContentController::class, 'deletePoster']);

    Route::post('/admin/announcements/add', [AdminAppContentController::class, 'addAnnouncement']);
    Route::put('/admin/announcements/{announcement}', [AdminAppContentController::class, 'updateAnnouncement']);
    Route::delete('/admin/announcements/{announcement}', [AdminAppContentController::class, 'deleteAnnouncement']);

    /*
    |--------------------------------------------------------------------------
    | Admin Profile
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/profile', [AdminProfileController::class, 'edit']);
    Route::post('/admin/profile/update', [AdminProfileController::class, 'update']);

    /*
    |--------------------------------------------------------------------------
    | Pengurusan Barangan
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/items', [AdminItemController::class, 'index']);
    Route::get('/admin/items/create', [AdminItemController::class, 'create']);
    Route::post('/admin/items/store', [AdminItemController::class, 'store']);

    Route::get('/admin/items/{id}', [AdminItemController::class, 'show']);
    Route::get('/admin/items/{id}/edit', [AdminItemController::class, 'edit']);

    Route::put('/admin/items/{id}/update', [AdminItemController::class, 'update']);
    Route::post('/admin/items/{id}/update', [AdminItemController::class, 'update']);

    Route::delete('/admin/items/{id}/delete', [AdminItemController::class, 'destroy']);

    /*
    |--------------------------------------------------------------------------
    | Pengurusan Temu Janji
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/appointments', [AdminAppointmentController::class, 'index']);

    Route::delete('/admin/appointments/bulk-delete', [AdminAppointmentController::class, 'bulkDelete']);
    Route::delete('/admin/appointments/delete-year', [AdminAppointmentController::class, 'deleteByYear']);

    /*
    |--------------------------------------------------------------------------
    | Rekod Sewaan / Update Details
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/appointments/{id}/record', [AdminAppointmentController::class, 'record']);
    Route::post('/admin/appointments/{id}/record', [AdminAppointmentController::class, 'storeRecord']);

    /*
    |--------------------------------------------------------------------------
    | Mark As Completed
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/appointments/{id}/complete', [AdminAppointmentController::class, 'completeForm']);
    Route::post('/admin/appointments/{id}/complete/update', [AdminAppointmentController::class, 'completeUpdate']);

    /*
    |--------------------------------------------------------------------------
    | Confirm / Cancel Appointment
    |--------------------------------------------------------------------------
    */

    Route::post('/admin/appointments/{id}/confirm', [AdminAppointmentController::class, 'confirm']);
    Route::post('/admin/appointments/{id}/cancel', [AdminAppointmentController::class, 'cancel']);

    /*
    |--------------------------------------------------------------------------
    | Butiran Temu Janji
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/appointments/{id}', [AdminAppointmentController::class, 'show']);

    /*
    |--------------------------------------------------------------------------
    | Rekod Temu Janji
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/appointment-records', [AdminAppointmentRecordController::class, 'index']);
    Route::delete('/admin/appointment-records/bulk-delete', [AdminAppointmentRecordController::class, 'bulkDelete']);
    Route::delete('/admin/appointment-records/delete-year', [AdminAppointmentRecordController::class, 'deleteByYear']);

    /*
    |--------------------------------------------------------------------------
    | Rekod Sewaan
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/rental-records', [AdminRentalRecordController::class, 'index']);
    Route::delete('/admin/rental-records/bulk-delete', [AdminRentalRecordController::class, 'bulkDelete']);
    Route::delete('/admin/rental-records/delete-year', [AdminRentalRecordController::class, 'deleteByYear']);

    /*
    |--------------------------------------------------------------------------
    | Logout Admin
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/logout', [AdminAuthController::class, 'logout']);
});