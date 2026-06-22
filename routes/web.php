<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminItemController;
use App\Http\Controllers\AdminAppointmentController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\AdminAppointmentRecordController;
use App\Http\Controllers\AdminRentalRecordController;
use App\Http\Controllers\AdminAppContentController;

use App\Http\Controllers\ClientAuthController;
use App\Http\Controllers\ClientWebController;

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
            $item = DB::table('items')
                ->where('id', $itemId)
                ->lockForUpdate()
                ->first();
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
| Main Welcome Route
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

$invoiceResponse = function ($filename) {
    $filename = rawurldecode(ltrim(str_replace('\\', '/', (string) $filename), '/'));

    abort_if($filename === '' || str_contains($filename, '..'), 404);

    foreach (['storage/app/public/invoices/', 'storage/invoices/', 'public/invoices/', 'invoices/', 'uploads/invoices/'] as $prefix) {
        if (str_starts_with($filename, $prefix)) {
            $filename = substr($filename, strlen($prefix));
            break;
        }
    }

    abort_if($filename === '' || str_contains($filename, '..'), 404);

    $storagePath = 'invoices/' . $filename;

    if (Storage::disk('public')->exists($storagePath)) {
        return Storage::disk('public')->response($storagePath);
    }

    $legacyPath = public_path('uploads/invoices/' . $filename);

    if (is_file($legacyPath)) {
        return response()->file($legacyPath);
    }

    $storageBasenamePath = 'invoices/' . basename($filename);

    if ($storageBasenamePath !== $storagePath && Storage::disk('public')->exists($storageBasenamePath)) {
        return Storage::disk('public')->response($storageBasenamePath);
    }

    $legacyBasenamePath = public_path('uploads/invoices/' . basename($filename));

    if ($legacyBasenamePath !== $legacyPath && is_file($legacyBasenamePath)) {
        return response()->file($legacyBasenamePath);
    }

    return response(
        '<!doctype html><html><head><meta charset="utf-8"><title>Invois Tidak Dijumpai</title></head><body style="font-family:Arial,sans-serif;padding:32px;color:#0f172a;"><h1 style="font-size:22px;margin:0 0 12px;">Fail invois tidak dijumpai</h1><p style="margin:0;color:#475569;">Rekod invois masih wujud dalam sistem, tetapi fail asal tidak ditemui dalam storage. Sila semak fail backup atau muat naik semula invois untuk rekod ini.</p></body></html>',
        200,
        ['Content-Type' => 'text/html; charset=UTF-8']
    );
};

Route::get('/invoices/{filename}', $invoiceResponse)
    ->where('filename', '.*')
    ->name('invoices.public');

Route::get('/storage/invoices/{filename}', $invoiceResponse)
    ->where('filename', '.*')
    ->name('invoices.storage');

Route::get('/storage/app/public/invoices/{filename}', $invoiceResponse)
    ->where('filename', '.*')
    ->name('invoices.storage-app-public');

Route::get('/uploads/invoices/{filename}', $invoiceResponse)
    ->where('filename', '.*')
    ->name('invoices.uploads');

Route::get('/public/uploads/invoices/{filename}', $invoiceResponse)
    ->where('filename', '.*')
    ->name('invoices.public-uploads');

Route::get('/public/invoices/{filename}', $invoiceResponse)
    ->where('filename', '.*')
    ->name('invoices.public-folder');

/*
|--------------------------------------------------------------------------
| Admin Authentication
|--------------------------------------------------------------------------
| Route login mesti berada di luar middleware.
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [AdminAuthController::class, 'showLogin']);
Route::post('/admin/login', [AdminAuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Protected Admin Routes
|--------------------------------------------------------------------------
| Jangan ubah route admin.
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

/*
|--------------------------------------------------------------------------
| Client Routes
|--------------------------------------------------------------------------
| Route ini disusun ikut nama route yang memang digunakan dalam blade baru.
| Jangan letak dalam AdminAuth middleware.
|--------------------------------------------------------------------------
*/

Route::prefix('client')->name('client.')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Client Entry
    |--------------------------------------------------------------------------
    */

    Route::get('/', function () {
        return redirect()->route('client.home');
    })->name('index');

    /*
    |--------------------------------------------------------------------------
    | Client Authentication
    |--------------------------------------------------------------------------
    */

    Route::get('/login', [ClientAuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [ClientAuthController::class, 'login'])
        ->name('login.submit');

    Route::get('/register', [ClientAuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [ClientAuthController::class, 'register'])
        ->name('register.submit');

    Route::get('/forgot-password', [ClientAuthController::class, 'showForgotPassword'])
        ->name('forgot-password');

    Route::post('/forgot-password', [ClientAuthController::class, 'sendResetInstruction'])
        ->name('forgot-password.submit');

    Route::get('/reset-password', [ClientAuthController::class, 'showResetPassword'])
        ->name('reset-password');

    Route::post('/reset-password', [ClientAuthController::class, 'resetPassword'])
        ->name('reset-password.submit');

    Route::get('/complete-profile', [ClientAuthController::class, 'showCompleteProfile'])
        ->name('complete-profile');

    Route::post('/complete-profile', [ClientAuthController::class, 'updateProfile'])
        ->name('complete-profile.submit');

    Route::get('/logout', [ClientAuthController::class, 'logout'])
        ->name('logout');

    /*
    |--------------------------------------------------------------------------
    | Client Homepage
    |--------------------------------------------------------------------------
    */

    Route::get('/home', [ClientWebController::class, 'home'])
        ->name('home');

    /*
    |--------------------------------------------------------------------------
    | Client Items
    |--------------------------------------------------------------------------
    | Blade guna:
    | - client.items
    | - client.items.show
    |--------------------------------------------------------------------------
    */

    Route::get('/items', [ClientWebController::class, 'items'])
        ->name('items');

    Route::get('/items/{id}', [ClientWebController::class, 'itemDetail'])
        ->name('items.show');

    /*
    |--------------------------------------------------------------------------
    | Client Cart
    |--------------------------------------------------------------------------
    | Blade guna:
    | - client.cart
    | - client.cart.add
    | - client.cart.update
    | - client.cart.remove
    | - client.cart.clear
    |--------------------------------------------------------------------------
    */

    Route::get('/cart', [ClientWebController::class, 'cart'])
        ->name('cart');

    Route::post('/cart/add/{id}', [ClientWebController::class, 'addToCart'])
        ->name('cart.add');

    Route::post('/cart/update', [ClientWebController::class, 'updateCart'])
        ->name('cart.update');

    Route::get('/cart/remove/{id}', [ClientWebController::class, 'removeCartItem'])
        ->name('cart.remove');

    Route::get('/cart/clear', [ClientWebController::class, 'clearCart'])
        ->name('cart.clear');

    /*
    |--------------------------------------------------------------------------
    | Client Booking
    |--------------------------------------------------------------------------
    | Blade guna:
    | - client.booking
    | - client.booking.store
    |--------------------------------------------------------------------------
    */

    Route::get('/booking', [ClientWebController::class, 'booking'])
        ->name('booking');

    Route::post('/booking/store', [ClientWebController::class, 'storeBooking'])
        ->name('booking.store');

    /*
    |--------------------------------------------------------------------------
    | Client Appointment Status
    |--------------------------------------------------------------------------
    | Blade guna:
    | - client.status
    | - client.status.show
    | - client.status.cancel
    |--------------------------------------------------------------------------
    */

    Route::get('/status', [ClientWebController::class, 'status'])
        ->name('status');

    Route::get('/status/{id}', [ClientWebController::class, 'statusDetail'])
        ->name('status.show');

    Route::post('/status/{id}/cancel', [ClientWebController::class, 'cancelAppointment'])
        ->name('status.cancel');

    Route::delete('/status/{id}/delete', [ClientWebController::class, 'deleteAppointment'])
    ->name('status.delete');

    /*
    |--------------------------------------------------------------------------
    | Client Rental Records
    |--------------------------------------------------------------------------
    | Controller method sebenar:
    | - rentalRecords
    | - rentalRecordDetail
    |
    | Blade guna:
    | - client.records
    | - client.records.show
    |--------------------------------------------------------------------------
    */

    Route::get('/records', [ClientWebController::class, 'rentalRecords'])
        ->name('records');

    Route::get('/records/{id}', [ClientWebController::class, 'rentalRecordDetail'])
        ->name('records.show');

    Route::delete('/records/{id}/delete', [ClientWebController::class, 'deleteRentalRecord'])
    ->name('records.delete');
    
    /*
    |--------------------------------------------------------------------------
    | Client Profile
    |--------------------------------------------------------------------------
    | Blade guna:
    | - client.profile
    | - client.profile.update
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ClientWebController::class, 'profile'])
        ->name('profile');

    Route::post('/profile/update', [ClientWebController::class, 'updateProfile'])
        ->name('profile.update');
});
