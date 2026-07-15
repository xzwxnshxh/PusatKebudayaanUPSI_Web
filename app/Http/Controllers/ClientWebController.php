<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ClientWebController extends Controller
{
    private array $schemaTableCache = [];
    private array $schemaColumnsCache = [];
    private array $appointmentItemRowsCache = [];
    private array $rentalRecordExistsCache = [];

    private function hasTable(string $table): bool
    {
        $table = trim($table);

        if ($table === '') {
            return false;
        }

        if (array_key_exists($table, $this->schemaTableCache)) {
            return $this->schemaTableCache[$table];
        }

        try {
            $this->schemaTableCache[$table] = Schema::hasTable($table);
        } catch (\Throwable $e) {
            $this->schemaTableCache[$table] = false;
        }

        return $this->schemaTableCache[$table];
    }

    private function tableColumns(string $table): array
    {
        $table = trim($table);

        if ($table === '') {
            return [];
        }

        if (array_key_exists($table, $this->schemaColumnsCache)) {
            return $this->schemaColumnsCache[$table];
        }

        if (!$this->hasTable($table)) {
            $this->schemaColumnsCache[$table] = [];
            return [];
        }

        try {
            $this->schemaColumnsCache[$table] = Schema::getColumnListing($table);
        } catch (\Throwable $e) {
            $this->schemaColumnsCache[$table] = [];
        }

        return $this->schemaColumnsCache[$table];
    }

    private function hasColumn(string $table, string $column): bool
    {
        $column = trim($column);

        if ($column === '') {
            return false;
        }

        return in_array($column, $this->tableColumns($table), true);
    }

    private function pickColumn(string $table, array $columns): ?string
    {
        foreach ($columns as $column) {
            if ($this->hasColumn($table, $column)) {
                return $column;
            }
        }

        return null;
    }

    private function clientId(Request $request)
    {
        return session('client_id')
            ?? session('user_id')
            ?? session('profile_id')
            ?? session('auth_user_id')
            ?? session('supabase_user_id')
            ?? optional(Auth::user())->id;
    }

    private function clientEmail(Request $request): string
    {
        return session('client_email')
            ?? session('email')
            ?? session('user_email')
            ?? optional(Auth::user())->email
            ?? '';
    }

    private function clientName(Request $request): string
    {
        return session('client_name')
            ?? session('full_name')
            ?? optional(Auth::user())->name
            ?? 'Pengguna';
    }

    private function clientProfile(Request $request): object
    {
        $profile = null;
        $clientId = $this->clientId($request);
        $email = $this->clientEmail($request);

        $emailCandidates = collect([
                $email,
                $request->email ?? null,
                $request->client_email ?? null,
                $request->user_email ?? null,
                $request->customer_email ?? null,
            ])
            ->map(fn ($value) => trim((string) ($value ?? '')))
            ->filter()
            ->unique()
            ->values();

        if ($this->hasTable('profiles')) {
            if ($clientId !== null && $this->hasColumn('profiles', 'id')) {
                $profile = DB::table('profiles')->where('id', $clientId)->first();
            }

            if (!$profile && $emailCandidates->isNotEmpty() && $this->hasColumn('profiles', 'email')) {
                $profile = DB::table('profiles')
                    ->whereIn('email', $emailCandidates->all())
                    ->first();
            }
        }

        if ($profile) {
            return $profile;
        }

        return (object) [
            'id' => $clientId,
            'full_name' => $this->clientName($request),
            'name' => $this->clientName($request),
            'email' => $email,
            'phone' => '',
            'client_type' => '',
            'user_status' => '',
            'matric_no' => '',
            'staff_no' => '',
            'ptj' => '',
            'programme' => '',
            'jurusan' => '',
            'semester' => '',
            'avatar_url' => '',
        ];
    }

    private function baseViewData(Request $request, string $active = 'home'): array
    {
        $profile = $this->clientProfile($request);

        return [
            'active' => $active,
            'profile' => $profile,
            'clientName' => $this->text($profile->full_name ?? $profile->name ?? $this->clientName($request), 'Pengguna'),
            'clientEmail' => $this->text($profile->email ?? $this->clientEmail($request), ''),
        ];
    }

    private function text($value, string $fallback = '-'): string
    {
        if ($value === null) {
            return $fallback;
        }

        $text = trim((string) $value);

        if ($text === '' || strtolower($text) === 'null') {
            return $fallback;
        }

        return $text;
    }

    private function number($value, float $fallback = 0): float
    {
        if ($value === null || $value === '') {
            return $fallback;
        }

        return (float) str_replace(',', '', (string) $value);
    }

    private function money($value): string
    {
        return 'RM ' . number_format((float) $value, 2);
    }

    private function dateText($value): string
    {
        if (!$value) {
            return '-';
        }

        try {
            return Carbon::parse($value)->format('d/m/Y');
        } catch (\Throwable $e) {
            $raw = (string) $value;
            if (strlen($raw) >= 10 && str_contains($raw, '-')) {
                $parts = explode('-', substr($raw, 0, 10));
                if (count($parts) === 3) {
                    return "{$parts[2]}/{$parts[1]}/{$parts[0]}";
                }
            }

            return $raw;
        }
    }

    private function buildImageUrl(?string $path): string
    {
        $path = trim((string) $path);

        if ($path === '') {
            return '';
        }

        $path = str_replace('\\', '/', $path);

        if (str_starts_with($path, 'data:image/')) {
            return $path;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $path = ltrim($path, '/');

        if (str_starts_with($path, 'storage/invoices/')) {
            return route('invoices.public', substr($path, strlen('storage/invoices/')));
        }

        if (str_starts_with($path, 'invoices/')) {
            return route('invoices.public', substr($path, strlen('invoices/')));
        }

        if (str_starts_with($path, 'storage/') || str_starts_with($path, 'uploads/')) {
            return asset($path);
        }

        if (str_starts_with($path, 'public/')) {
            return asset(substr($path, 7));
        }

        return asset('storage/' . $path);
    }

    private function buildInvoiceUrl(?string $path): string
    {
        $path = trim((string) $path);

        if ($path === '') {
            return '';
        }

        $path = str_replace('\\', '/', $path);
        $urlPath = parse_url($path, PHP_URL_PATH) ?: $path;
        $urlPath = ltrim($urlPath, '/');

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        foreach (['storage/app/public/invoices/', 'storage/invoices/', 'public/invoices/', 'invoices/', 'uploads/invoices/'] as $prefix) {
            if (str_starts_with($urlPath, $prefix)) {
                return route('invoices.public', substr($urlPath, strlen($prefix)));
            }
        }

        if (!str_contains($urlPath, '/')) {
            return route('invoices.public', $urlPath);
        }

        return $this->buildImageUrl($path);
    }

    private function itemImage($item): string
    {
        $image = $item->image_url ?? $item->image ?? $item->photo ?? '';

        if (!$image && isset($item->image_urls)) {
            $images = $this->decodeImages($item->image_urls);
            $image = $images[0] ?? '';
        }

        return $this->buildImageUrl($image);
    }

    private function decodeImages($value): array
    {
        if (!$value) {
            return [];
        }

        if (is_array($value)) {
            return array_values(array_filter($value));
        }

        $raw = trim((string) $value);

        if ($raw === '') {
            return [];
        }

        $decoded = json_decode($raw, true);

        if (is_array($decoded)) {
            return array_values(array_filter($decoded));
        }

        if (str_contains($raw, ',')) {
            return array_values(array_filter(array_map('trim', explode(',', $raw))));
        }

        return [$raw];
    }

    private function itemStatus($item): string
    {
        $status = $this->text($item->status ?? '', '');

        if ($status !== '') {
            return $status;
        }

        $quantity = (int) ($item->quantity ?? 0);

        return $quantity > 0 ? 'Available' : 'Not Available';
    }

    private function itemCategoryName($item, array $categoryMap = []): string
    {
        $direct = $this->text($item->category_name ?? $item->category ?? '', '');

        if ($direct !== '') {
            return $direct;
        }

        $categoryId = $item->category_id ?? null;

        return $categoryId !== null && isset($categoryMap[$categoryId])
            ? $categoryMap[$categoryId]
            : '-';
    }

    private function categoryMap(): array
    {
        if (!$this->hasTable('categories')) {
            return [];
        }

        return DB::table('categories')
            ->select('id', 'name')
            ->get()
            ->mapWithKeys(fn ($row) => [$row->id => $row->name])
            ->toArray();
    }

    private function currentUserAppointmentsQuery(Request $request, string $visibilityContext = 'default')
    {
        $query = DB::table('appointments');

        if ($visibilityContext === 'status' && $this->hasColumn('appointments', 'hidden_from_client_status')) {
            $query->where(function ($subQuery) {
                $subQuery->whereNull('hidden_from_client_status')
                    ->orWhere('hidden_from_client_status', false);
            });
        }

        if ($visibilityContext === 'records' && $this->hasColumn('appointments', 'hidden_from_client_records')) {
            $query->where(function ($subQuery) {
                $subQuery->whereNull('hidden_from_client_records')
                    ->orWhere('hidden_from_client_records', false);
            });
        }

        $clientId = $this->clientId($request);
        $email = $this->clientEmail($request);

        if ($clientId !== null && $this->hasColumn('appointments', 'user_id')) {
            $query->where('user_id', $clientId);
        } elseif ($email !== '' && $this->hasColumn('appointments', 'email')) {
            $query->where('email', $email);
        } elseif ($email !== '' && $this->hasColumn('appointments', 'client_email')) {
            $query->where('client_email', $email);
        }

        return $query;
    }

    private function appointmentStatus($appointment): string
    {
        return $this->text($appointment->status ?? $appointment->appointment_status ?? 'Pending', 'Pending');
    }

    private function paymentStatus($appointment): string
    {
        return $this->text($appointment->payment_status ?? $appointment->payment ?? '', '');
    }

    private function warmRentalRecordExistsCache($appointmentIds): void
    {
        $appointmentIds = collect($appointmentIds)
            ->map(fn ($id) => (string) $id)
            ->filter()
            ->unique()
            ->values();

        if ($appointmentIds->isEmpty()) {
            return;
        }

        $missingIds = $appointmentIds
            ->filter(fn ($id) => !array_key_exists($id, $this->rentalRecordExistsCache))
            ->values();

        if ($missingIds->isEmpty()) {
            return;
        }

        foreach ($missingIds as $id) {
            $this->rentalRecordExistsCache[$id] = false;
        }

        if (!$this->hasTable('rental_records') || !$this->hasColumn('rental_records', 'appointment_id')) {
            return;
        }

        $existingIds = DB::table('rental_records')
            ->whereIn('appointment_id', $missingIds->all())
            ->pluck('appointment_id')
            ->map(fn ($id) => (string) $id)
            ->unique()
            ->values();

        foreach ($existingIds as $id) {
            $this->rentalRecordExistsCache[$id] = true;
        }
    }

    private function hasRentalUpdate($appointment): bool
    {
        $id = $appointment->id ?? null;

        if ($id) {
            $cacheKey = (string) $id;

            if (!array_key_exists($cacheKey, $this->rentalRecordExistsCache)) {
                $this->warmRentalRecordExistsCache([$id]);
            }

            if (($this->rentalRecordExistsCache[$cacheKey] ?? false) === true) {
                return true;
            }
        }

        $flag = strtolower(str_replace(' ', '', $this->text(
            $appointment->has_rental_record
                ?? $appointment->rental_record_exists
                ?? $appointment->record_updated
                ?? '',
            ''
        )));

        if (in_array($flag, ['true', '1', 'yes', 'ya'], true)) {
            return true;
        }

        $recordId = $this->text($appointment->rental_record_id ?? $appointment->rental_id ?? $appointment->record_id ?? '', '');

        if ($recordId !== '') {
            return true;
        }

        $price = $this->number($appointment->price ?? $appointment->total_price ?? $appointment->amount ?? 0);
        $paymentStatus = strtolower(str_replace(' ', '', $this->paymentStatus($appointment)));
        $invoice = $this->text(
            $appointment->invoice_url
                ?? $appointment->invoice_file
                ?? $appointment->file_url
                ?? $appointment->receipt_url
                ?? '',
            ''
        );

        /*
            Jangan guna return_date sebagai tanda Update Details.
            return_date boleh wujud sejak user buat booking.
        */
        return $price > 0 || $paymentStatus === 'paid' || $invoice !== '';
    }

    private function returnDate($appointment)
    {
        return $appointment->return_date
            ?? $appointment->expected_return_date
            ?? $appointment->expected_return_on
            ?? $appointment->tarikh_pemulangan
            ?? $appointment->tarikh_pulang
            ?? $appointment->due_date
            ?? null;
    }

    private function isOverdueReturn($appointment): bool
    {
        $returnDate = $this->returnDate($appointment);

        if (!$returnDate) {
            return false;
        }

        try {
            return Carbon::parse($returnDate)->startOfDay()->lt(Carbon::today());
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function displayStatus($appointment): string
    {
        $status = $this->appointmentStatus($appointment);
        $lower = strtolower(trim($status));

        if ($lower === 'confirmed' && $this->hasRentalUpdate($appointment)) {
            return $this->isOverdueReturn($appointment) ? 'Not Returned' : 'Not Completed';
        }

        return $status;
    }

    private function pickupDate($appointment): string
    {
        return $this->dateText(
            $appointment->pickup_date
                ?? $appointment->appointment_date
                ?? $appointment->date
                ?? null
        );
    }

    private function appointmentTime($appointment): string
    {
        /*
            Utamakan masa yang admin update.
            Kalau admin tidak update, baru guna masa asal client.
            Format juga buang saat supaya 10:00:00 menjadi 10:00.
        */
        $formatTimeValue = function ($value) use (&$formatTimeValue) {
            $value = trim((string) ($value ?? ''));

            if ($value === '' || strtolower($value) === 'null' || $value === '-') {
                return '';
            }

            $value = str_replace('–', '-', $value);

            if (str_contains($value, ' - ')) {
                $parts = array_map('trim', explode(' - ', $value, 2));

                return trim($formatTimeValue($parts[0] ?? '') . ' - ' . $formatTimeValue($parts[1] ?? ''));
            }

            if (preg_match('/(\d{1,2}):(\d{2})(?::\d{2})?\s*([AP]M)?/i', $value, $match)) {
                $time = $match[1] . ':' . $match[2];
                $ampm = isset($match[3]) ? trim(strtoupper($match[3])) : '';

                return trim($time . ' ' . $ampm);
            }

            return $value;
        };

        $startColumns = [
            'appointment_start_time',
            'start_time',
            'time_start',
            'pickup_start_time',
            'masa_mula',
            'waktu_mula',
        ];

        $endColumns = [
            'appointment_end_time',
            'end_time',
            'time_end',
            'pickup_end_time',
            'masa_tamat',
            'waktu_tamat',
        ];

        $start = '';
        $end = '';

        foreach ($startColumns as $column) {
            if ($start === '' && isset($appointment->{$column})) {
                $start = $formatTimeValue($appointment->{$column});
            }
        }

        foreach ($endColumns as $column) {
            if ($end === '' && isset($appointment->{$column})) {
                $end = $formatTimeValue($appointment->{$column});
            }
        }

        if ($start !== '' && $end !== '') {
            return $start . ' - ' . $end;
        }

        if ($start !== '') {
            return $start;
        }

        if ($end !== '') {
            return $end;
        }

        $directColumns = [
            'admin_appointment_time',
            'appointment_time_admin',
            'confirmed_appointment_time',
            'approved_appointment_time',
            'final_appointment_time',
            'updated_appointment_time',
            'time_admin',
            'appointment_time',
            'time',
            'time_slot',
            'slot_time',
            'selected_time',
            'booking_time',
            'masa',
            'masa_temu_janji',
        ];

        foreach ($directColumns as $column) {
            if (isset($appointment->{$column})) {
                $value = $formatTimeValue($appointment->{$column});

                if ($value !== '') {
                    return $value;
                }
            }
        }

        return '-';
    }


    private function warmAppointmentItemRowsCache($appointmentIds): void
    {
        $appointmentIds = collect($appointmentIds)
            ->map(fn ($id) => (string) $id)
            ->filter()
            ->unique()
            ->values();

        if ($appointmentIds->isEmpty()) {
            return;
        }

        $missingIds = $appointmentIds
            ->filter(fn ($id) => !array_key_exists($id, $this->appointmentItemRowsCache))
            ->values();

        if ($missingIds->isEmpty()) {
            return;
        }

        foreach ($missingIds as $id) {
            $this->appointmentItemRowsCache[$id] = [];
        }

        if (!$this->hasTable('appointment_items')) {
            return;
        }

        $rows = DB::table('appointment_items')
            ->whereIn('appointment_id', $missingIds->all())
            ->get();

        if ($rows->isEmpty()) {
            return;
        }

        $itemIds = $rows
            ->pluck('item_id')
            ->filter()
            ->unique()
            ->values();

        $itemsById = collect();

        if ($itemIds->isNotEmpty() && $this->hasTable('items')) {
            $itemsById = DB::table('items')
                ->whereIn('id', $itemIds->all())
                ->get()
                ->keyBy('id');
        }

        $categoryIds = $rows
            ->map(function ($row) use ($itemsById) {
                $itemId = $row->item_id ?? null;
                $item = $itemId && $itemsById->has($itemId) ? $itemsById->get($itemId) : null;

                return $row->category_id ?? $item->category_id ?? null;
            })
            ->filter()
            ->unique()
            ->values();

        $categoriesById = collect();

        if ($categoryIds->isNotEmpty() && $this->hasTable('categories')) {
            $categoriesById = DB::table('categories')
                ->whereIn('id', $categoryIds->all())
                ->get()
                ->keyBy('id');
        }

        foreach ($rows as $row) {
            $appointmentId = (string) ($row->appointment_id ?? '');

            if ($appointmentId === '') {
                continue;
            }

            $item = null;
            $itemId = $row->item_id ?? null;

            if ($itemId && $itemsById->has($itemId)) {
                $item = $itemsById->get($itemId);
            }

            $category = null;
            $categoryId = $row->category_id ?? $item->category_id ?? null;

            if ($categoryId && $categoriesById->has($categoryId)) {
                $category = $categoriesById->get($categoryId);
            }

            $categoryName = $this->text(
                $row->category_name
                    ?? $row->category
                    ?? $row->kategori
                    ?? $row->item_category
                    ?? $row->item_category_name
                    ?? $category->name
                    ?? $item->category_name
                    ?? $item->category
                    ?? '',
                ''
            );

            $this->appointmentItemRowsCache[$appointmentId][] = [
                'item_id' => $itemId,
                'name' => $this->text(
                    $row->item_name
                        ?? $row->barang_name
                        ?? $row->name
                        ?? $row->item
                        ?? $row->nama_barang
                        ?? $item->name
                        ?? '',
                    'Barangan'
                ),
                'category' => $categoryName !== '' ? $categoryName : '-',
                'quantity' => $this->text(
                    $row->quantity
                        ?? $row->qty
                        ?? $row->booked_quantity
                        ?? $row->rented_quantity
                        ?? 1,
                    '1'
                ),
                'image' => $item ? $this->itemImage($item) : '',
            ];
        }
    }

    private function itemRowsForAppointment($appointmentId): array
    {
        if (!$appointmentId) {
            return [];
        }

        $cacheKey = (string) $appointmentId;

        if (!array_key_exists($cacheKey, $this->appointmentItemRowsCache)) {
            $this->warmAppointmentItemRowsCache([$appointmentId]);
        }

        return $this->appointmentItemRowsCache[$cacheKey] ?? [];
    }

    private function itemNames($appointment): string
    {
        $direct = $this->text(
            $appointment->item_names
                ?? $appointment->items
                ?? $appointment->item_name
                ?? $appointment->barang_name
                ?? $appointment->item
                ?? '',
            ''
        );

        if ($direct !== '') {
            return $direct;
        }

        $id = $appointment->id ?? null;
        $rows = $this->itemRowsForAppointment($id);

        if (!empty($rows)) {
            return collect($rows)->pluck('name')->implode(', ');
        }

        $notes = $this->text($appointment->notes ?? '', '');
        $names = [];

        foreach (explode("\n", $notes) as $line) {
            $clean = trim($line);

            if (str_starts_with($clean, '-')) {
                 $clean = ltrim($clean, '- ');
        $parts = explode('|', $clean);
        $name = trim($parts[0] ?? '');
                if ($name !== '') {
                    $names[] = $name;
                }
            }
        }

        return !empty($names) ? implode(', ', $names) : 'Barangan';
    }

    private function itemQuantity($appointment): string
    {
        $rows = $this->itemRowsForAppointment($appointment->id ?? null);

        if (!empty($rows)) {
            $total = collect($rows)->sum(fn ($row) => (int) ($row['quantity'] ?? 0));
            return $total > 0 ? (string) $total : '-';
        }

        $direct = $this->text(
            $appointment->quantity
                ?? $appointment->qty
                ?? $appointment->total_quantity
                ?? $appointment->item_quantity
                ?? '',
            ''
        );

        if ($direct !== '') {
            return $direct;
        }

        return '-';
    }


    private function itemTitleSummary($appointment): string
    {
        $direct = $this->text($appointment->item_name ?? $appointment->barang_name ?? '', '');

        if ($direct !== '') {
            return $direct;
        }

        $names = collect(explode(',', $this->itemNames($appointment)))
            ->map(fn ($name) => trim((string) $name))
            ->filter()
            ->values();

        if ($names->count() > 1) {
            return $names->first() . ' +' . ($names->count() - 1) . ' lagi';
        }

        return $names->first() ?? 'Barangan disewa';
    }

    private function itemCategorySummary($appointment): string
    {
        $direct = $this->text(
            $appointment->category_name
                ?? $appointment->category
                ?? $appointment->kategori
                ?? $appointment->item_category
                ?? '',
            ''
        );

        if ($direct !== '') {
            return $direct;
        }

        $rows = $this->itemRowsForAppointment($appointment->id ?? null);

        if (!empty($rows)) {
            $categories = collect($rows)
                ->pluck('category')
                ->map(fn ($category) => trim((string) $category))
                ->filter(fn ($category) => $category !== '' && $category !== '-')
                ->unique()
                ->values();

            if ($categories->count() > 1) {
                return 'Pelbagai';
            }

            if ($categories->count() === 1) {
                return $categories->first();
            }
        }

        return '-';
    }

    private function warningRows($appointment): array
    {
        $rows = $this->itemRowsForAppointment($appointment->id ?? null);

        if (!empty($rows)) {
            return array_map(fn ($row) => [
                'name' => $row['name'],
                'quantity' => $row['quantity'],
            ], $rows);
        }

        return [
            [
                'name' => $this->itemNames($appointment),
                'quantity' => $this->itemQuantity($appointment),
            ],
        ];
    }

    public function home(Request $request)
    {
        $data = $this->baseViewData($request, 'home');

        $posters = $this->hasTable('app_posters')
            ? DB::table('app_posters')->orderByDesc('created_at')->limit(10)->get()
            : collect();

        $announcements = $this->hasTable('app_announcements')
            ? DB::table('app_announcements')->orderByDesc('created_at')->limit(5)->get()
            : collect();

        $appointments = $this->hasTable('appointments')
            ? $this->currentUserAppointmentsQuery($request, 'status')->orderByDesc('created_at')->get()
            : collect();

        $statusAppointments = $appointments->filter(function ($appointment) {
            $status = strtolower(trim($this->appointmentStatus($appointment)));

            if ($status === 'pending') {
                return true;
            }

            if ($status === 'confirmed') {
                return !$this->hasRentalUpdate($appointment);
            }

            return false;
        })->values();

        $returnReminderAppointments = $appointments->filter(function ($appointment) {
            $status = strtolower(trim($this->appointmentStatus($appointment)));

            return $status === 'confirmed'
                && $this->hasRentalUpdate($appointment)
                && !$this->isOverdueReturn($appointment);
        })->values();

        $urgentReturnAppointments = $appointments->filter(function ($appointment) {
            $status = strtolower(trim($this->appointmentStatus($appointment)));

            return $status === 'confirmed'
                && $this->hasRentalUpdate($appointment)
                && $this->isOverdueReturn($appointment);
        })->values();

        $warningRows = [];

        foreach ($urgentReturnAppointments as $appointment) {
            $warningRows = array_merge($warningRows, $this->warningRows($appointment));
        }

        $data += [
            'posters' => $posters,
            'announcements' => $announcements,
            'statusAppointments' => $statusAppointments,
            'returnReminderAppointments' => $returnReminderAppointments,
            'urgentReturnAppointments' => $urgentReturnAppointments,
            'warningRows' => $warningRows,
            'helpers' => $this,
        ];

        return view('client.home', $data);
    }

    public function items(Request $request)
    {
        $data = $this->baseViewData($request, 'items');

        $categoryMap = $this->categoryMap();
        $categories = $this->hasTable('categories') ? DB::table('categories')->orderBy('name')->get() : collect();

        $query = DB::table('items');

        if ($request->filled('q')) {
            $q = $request->q;

            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'ilike', "%{$q}%");

                if ($this->hasColumn('items', 'description')) {
                    $sub->orWhere('description', 'ilike', "%{$q}%");
                }
            });
        }

        if ($request->filled('category') && $request->category !== 'all') {
            $category = strtolower((string) $request->category);

            if ($this->hasColumn('items', 'category_id')) {
                $ids = collect($categoryMap)
                    ->filter(fn ($name) => str_contains(strtolower($name), $category))
                    ->keys()
                    ->values()
                    ->all();

                if (!empty($ids)) {
                    $query->whereIn('category_id', $ids);
                }
            } elseif ($this->hasColumn('items', 'category')) {
                $query->where('category', 'ilike', "%{$category}%");
            }
        }

        if ($request->filled('status') && $request->status !== 'all' && $this->hasColumn('items', 'status')) {
            $query->where('status', $request->status);
        }

        $items = $query->orderBy('name')->get();

        $data += [
            'items' => $items,
            'categories' => $categories,
            'categoryMap' => $categoryMap,
            'helpers' => $this,
        ];

        return view('client.items', $data);
    }

    public function itemDetail(Request $request, $id)
    {
        $data = $this->baseViewData($request, 'items');

        $item = DB::table('items')->where('id', $id)->first();

        if (!$item) {
            abort(404);
        }

        $category = null;

        if (($item->category_id ?? null) && $this->hasTable('categories')) {
            $category = DB::table('categories')->where('id', $item->category_id)->first();
        }

        $images = $this->decodeImages($item->image_urls ?? null);

        if (empty($images)) {
            $main = $item->image_url ?? $item->image ?? '';
            if ($main) {
                $images[] = $main;
            }
        }

        $data += [
            'item' => $item,
            'category' => $category,
            'images' => array_map(fn ($path) => $this->buildImageUrl($path), $images),
            'helpers' => $this,
        ];

        return view('client.item-detail', $data);
    }

    public function addToCart(Request $request, $id)
    {
        $item = DB::table('items')->where('id', $id)->first();

        if (!$item) {
            return back()->with('error', 'Barang tidak dijumpai.');
        }

        $categoryName = '-';

        if (!empty($item->category_id) && $this->hasTable('categories')) {
            $category = DB::table('categories')->where('id', $item->category_id)->first();
            $categoryName = $this->text($category->name ?? '', '-');
        }

        $quantity = max(1, (int) $request->input('quantity', 1));
        $cart = session('client_cart', []);
        $key = (string) $id;
        $current = (int) ($cart[$key]['quantity'] ?? 0);

        $cartRow = [
            'item_id' => $id,
            'name' => $item->name,
            'quantity' => $quantity,
            'available_quantity' => (int) ($item->quantity ?? 0),
            'category_id' => $item->category_id ?? null,
            'category_name' => $categoryName,
            'category' => $categoryName,
            'image' => $this->itemImage($item),
        ];

        if ($request->input('direct_booking') == '1' || $request->input('intent') === 'booking') {
            session([
                'client_cart' => [$key => $cartRow],
                'client_booking_cart' => [$key => $cartRow],
            ]);

            return redirect()->route('client.booking');
        }

        $cartRow['quantity'] = $current + $quantity;
        $cart[$key] = $cartRow;

        session(['client_cart' => $cart]);

        return redirect()->route('client.cart')->with('success', 'Barang berjaya ditambah ke troli.');
    }

    public function cart(Request $request)
    {
        $data = $this->baseViewData($request, 'cart');

        $cart = session('client_cart', []);
        $cart = $this->enrichCartWithCategories($cart);
        session(['client_cart' => $cart]);

        $data += [
            'cart' => $cart,
        ];

        return view('client.cart', $data);
    }

    public function updateCart(Request $request)
    {
        $cart = session('client_cart', []);
        $cart = $this->enrichCartWithCategories($cart);
        $quantities = $request->input('quantities', []);

        foreach ($quantities as $itemId => $quantity) {
            $itemId = (string) $itemId;

            if (!isset($cart[$itemId])) {
                continue;
            }

            $quantity = max(1, (int) $quantity);
            $cart[$itemId]['quantity'] = $quantity;
        }

        session(['client_cart' => $cart]);

        if ($request->input('intent') === 'booking') {
            $selectedItems = $request->input('selected_items', []);

            if (empty($selectedItems)) {
                $selectedItems = array_keys($cart);
            }

            $selectedCart = [];

            foreach ($selectedItems as $itemId) {
                $itemId = (string) $itemId;

                if (isset($cart[$itemId])) {
                    $selectedCart[$itemId] = $cart[$itemId];
                }
            }

            if (empty($selectedCart)) {
                return back()->with('error', 'Sila pilih sekurang-kurangnya satu barang untuk membuat temu janji.');
            }

            session([
                'client_cart' => $selectedCart,
                'client_booking_cart' => $selectedCart,
            ]);

            return redirect()->route('client.booking');
        }

        return back()->with('success', 'Troli berjaya dikemaskini.');
    }

    public function removeCartItem($id)
    {
        $cart = session('client_cart', []);
        unset($cart[(string) $id]);
        session(['client_cart' => $cart]);

        return back()->with('success', 'Barang berjaya dipadam daripada troli.');
    }

    public function clearCart()
    {
        session()->forget(['client_cart', 'client_booking_cart']);

        return back()->with('success', 'Troli berjaya dikosongkan.');
    }

    private function enrichCartWithCategories(array $cart): array
    {
        if (empty($cart)) {
            return $cart;
        }

        foreach ($cart as $key => $row) {
            $item = null;
            $itemId = $row['item_id'] ?? $key;

            if ($itemId && $this->hasTable('items')) {
                $item = DB::table('items')->where('id', $itemId)->first();
            }

            $categoryId = $row['category_id'] ?? $item->category_id ?? null;
            $categoryName = $this->text($row['category_name'] ?? $row['category'] ?? '', '');

            if ($categoryName === '' && $categoryId && $this->hasTable('categories')) {
                $category = DB::table('categories')->where('id', $categoryId)->first();
                $categoryName = $this->text($category->name ?? '', '');
            }

            $cart[$key]['item_id'] = $row['item_id'] ?? $itemId;
            $cart[$key]['name'] = $row['name'] ?? $item->name ?? 'Barangan';
            $cart[$key]['category_id'] = $categoryId;
            $cart[$key]['category_name'] = $categoryName !== '' ? $categoryName : '-';
            $cart[$key]['category'] = $categoryName !== '' ? $categoryName : '-';
            $cart[$key]['available_quantity'] = $row['available_quantity'] ?? (int) ($item->quantity ?? 0);
            $cart[$key]['image'] = $row['image'] ?? ($item ? $this->itemImage($item) : '');
        }

        return $cart;
    }

    private function workingDateAfter(Carbon $date, int $workingDays): Carbon
    {
        $count = 0;
        $current = $date->copy()->startOfDay();

        while ($count < $workingDays) {
            $current->addDay();

            if (!$current->isWeekend()) {
                $count++;
            }
        }

        return $current;
    }

    public function booking(Request $request)
    {
        $data = $this->baseViewData($request, 'booking');

        $cart = session('client_cart', []);

        if (empty($cart)) {
            $cart = session('client_booking_cart', []);
        }

        if (empty($cart)) {
            return redirect()->route('client.items')->with('error', 'Sila tambah barang ke troli dahulu.');
        }

        $cart = $this->enrichCartWithCategories($cart);
        session([
            'client_cart' => $cart,
            'client_booking_cart' => $cart,
        ]);

        $profile = $this->clientProfile($request);
        $minimumPickupDate = $this->workingDateAfter(Carbon::today(), 3);
        $minimumReturnDate = $this->workingDateAfter($minimumPickupDate, 2);

        $categoryMap = [];
        if ($this->hasTable('categories')) {
            $categoryMap = DB::table('categories')->pluck('name', 'id')->toArray();
        }

        $data += [
            'cart' => $cart,
            'categoryMap' => $categoryMap,
            'minimumPickupDate' => $minimumPickupDate,
            'minimumReturnDate' => $minimumReturnDate,
            'profile' => $profile,
        ];

        return view('client.appointment-booking', $data);
    }

    public function storeBooking(Request $request)
    {
        $cart = session('client_cart', []);

        if (empty($cart)) {
            $cart = session('client_booking_cart', []);
        }

        if (empty($cart)) {
            return redirect()->route('client.items')->with('error', 'Temu Janji telah berjaya dibuat. Sila semak status temu janji anda.');
        }

        $request->validate([
            'client_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'client_type' => ['required', 'string', 'max:50'],
            'appointment_date' => ['required', 'date'],
            'return_date' => ['required', 'date', 'after_or_equal:appointment_date'],
            'appointment_time' => ['required', 'string', 'max:50'],
            'purpose' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::beginTransaction();

        try {
            $now = now();
            $appointmentTime = trim((string) $request->appointment_time);
            $appointmentTimeStart = null;
            $appointmentTimeEnd = null;

            if (str_contains($appointmentTime, '-')) {
                [$appointmentTimeStart, $appointmentTimeEnd] = array_pad(
                    array_map('trim', explode('-', $appointmentTime, 2)),
                    2,
                    null
                );
            } else {
                $appointmentTimeStart = $appointmentTime !== '' ? $appointmentTime : null;
            }

           
            $profile = $this->clientProfile($request);

/*
    Fix No. Pekerja dan PTJ:
    Kadang-kadang clientProfile() tidak jumpa profile melalui session/user_id.
    Jadi kita paksa cari semula profile ikut email atau phone yang dihantar dari form booking.
*/
$bookingEmail = trim((string) ($request->email ?? $this->clientEmail($request)));
$bookingPhone = preg_replace('/\D/', '', (string) ($request->phone ?? ''));

if ($this->hasTable('profiles')) {
    $profileByBooking = null;

    if ($bookingEmail !== '' && $this->hasColumn('profiles', 'email')) {
        $profileByBooking = DB::table('profiles')
            ->whereRaw('lower(email) = ?', [strtolower($bookingEmail)])
            ->first();
    }

    if (!$profileByBooking && $bookingPhone !== '' && $this->hasColumn('profiles', 'phone')) {
        $profileByBooking = DB::table('profiles')
            ->whereRaw("regexp_replace(coalesce(phone, ''), '\\D', '', 'g') = ?", [$bookingPhone])
            ->first();
    }

    if ($profileByBooking) {
        $profile = $profileByBooking;
    }
}

            $firstFilled = function (...$values) {
                foreach ($values as $value) {
                    $value = trim((string) ($value ?? ''));

                    if ($value !== '' && strtolower($value) !== 'null' && $value !== '-') {
                        return $value;
                    }
                }

                return null;
            };

            $clientType = $firstFilled(
                $request->client_type,
                $profile->client_type ?? null,
                $profile->user_status ?? null,
                $profile->user_type ?? null
            );

            $icNo = $firstFilled(
                $request->ic_no,
                $request->identity_no,
                $request->no_kad_pengenalan,
                $profile->ic_no ?? null,
                $profile->identity_no ?? null,
                $profile->no_kad_pengenalan ?? null,
                $profile->ic ?? null
            );

            $matricNo = $firstFilled(
                $request->matric_no,
                $request->matrik_no,
                $request->matrix_no,
                $request->matric_number,
                $request->student_id,
                $request->student_no,
                $request->no_matrik,
                $profile->matric_no ?? null,
                $profile->matrik_no ?? null,
                $profile->matrix_no ?? null,
                $profile->matric_number ?? null,
                $profile->student_id ?? null,
                $profile->student_no ?? null,
                $profile->no_matrik ?? null
            );

            $programme = $firstFilled(
                $request->programme,
                $request->program,
                $request->course,
                $request->jurusan,
                $request->program_kursus,
                $profile->programme ?? null,
                $profile->program ?? null,
                $profile->course ?? null,
                $profile->jurusan ?? null,
                $profile->program_kursus ?? null
            );

            $semester = $firstFilled(
                $request->semester,
                $profile->semester ?? null
            );

            $staffNo = $firstFilled(
                $request->staff_no,
                $request->profile_staff_no,
                $request->staff_id,
                $request->staff_number,
                $request->employee_no,
                $request->employee_id,
                $request->employee_number,
                $request->no_pekerja,
                $request->nombor_pekerja,
                $request->no_staf,
                $request->nombor_staf,
                $profile->staff_no ?? null,
                $profile->staff_id ?? null,
                $profile->staff_number ?? null,
                $profile->employee_no ?? null,
                $profile->employee_id ?? null,
                $profile->employee_number ?? null,
                $profile->no_pekerja ?? null,
                $profile->nombor_pekerja ?? null,
                $profile->no_staf ?? null,
                $profile->nombor_staf ?? null
            );

            $ptj = $firstFilled(
                $request->ptj,
                $request->profile_ptj,
                $request->ptj_name,
                $request->department,
                $request->department_name,
                $request->pusat_tanggungjawab,
                $request->pusat_tanggung_jawab,
                $request->jabatan,
                $request->bahagian,
                $request->unit,
                $profile->ptj ?? null,
                $profile->ptj_name ?? null,
                $profile->department ?? null,
                $profile->department_name ?? null,
                $profile->pusat_tanggungjawab ?? null,
                $profile->pusat_tanggung_jawab ?? null,
                $profile->jabatan ?? null,
                $profile->bahagian ?? null,
                $profile->unit ?? null
            );

            $cart = $this->enrichCartWithCategories($cart);
            $cartCollection = collect($cart);

            $cartItems = $cartCollection
                ->map(function ($row) {
                    $itemName = trim((string) ($row['name'] ?? 'Barangan'));
                    $categoryName = trim((string) ($row['category_name'] ?? $row['category'] ?? ''));

                    return [
                        'item_id' => $row['item_id'] ?? null,
                        'item_name' => $itemName !== '' ? $itemName : 'Barangan',
                        'category_id' => $row['category_id'] ?? null,
                        'category_name' => $categoryName !== '' && $categoryName !== '-' ? $categoryName : null,
                        'quantity' => max(1, (int) ($row['quantity'] ?? $row['qty'] ?? 1)),
                    ];
                })
                ->values();

            $itemNames = $cartItems
                ->pluck('item_name')
                ->map(fn ($name) => trim((string) $name))
                ->filter()
                ->values();

            $itemNamesText = $itemNames->implode(', ');
            $itemSummary = $itemNames->count() > 1
                ? $itemNames->first() . ' +' . ($itemNames->count() - 1) . ' lagi'
                : ($itemNames->first() ?? 'Barangan disewa');

            $categoryNames = $cartItems
                ->pluck('category_name')
                ->map(fn ($category) => trim((string) $category))
                ->filter()
                ->unique()
                ->values();

            $categoryNamesText = $categoryNames->implode(', ');
            $categorySummary = $categoryNames->count() > 1
                ? 'Pelbagai'
                : ($categoryNames->first() ?? '-');

            $totalQuantity = (int) $cartItems->sum('quantity');

            $appointmentData = [
                'user_id' => $this->clientId($request),
                'client_name' => $request->client_name,
                'name' => $request->client_name,
                'email' => $request->email ?? $this->clientEmail($request),
                'client_email' => $request->email ?? $this->clientEmail($request),
                'phone' => $request->phone,
                'client_type' => $clientType,
                'user_status' => $clientType,
                'user_type' => $clientType,

                'ic_no' => $icNo,
                'ic' => $icNo,
                'identity_no' => $icNo,
                'id_number' => $icNo,
                'no_kad_pengenalan' => $icNo,

                'matric_no' => $matricNo,
                'matrik_no' => $matricNo,
                'matrix_no' => $matricNo,
                'matric_number' => $matricNo,
                'student_id' => $matricNo,
                'student_no' => $matricNo,
                'no_matrik' => $matricNo,

                'staff_no' => $staffNo,
                'staff_id' => $staffNo,
                'staff_number' => $staffNo,
                'employee_no' => $staffNo,
                'employee_id' => $staffNo,
                'employee_number' => $staffNo,
                'no_pekerja' => $staffNo,
                'nombor_pekerja' => $staffNo,
                'no_staf' => $staffNo,
                'nombor_staf' => $staffNo,

                'ptj' => $ptj,
                'ptj_name' => $ptj,
                'department' => $ptj,
                'department_name' => $ptj,
                'pusat_tanggungjawab' => $ptj,
                'pusat_tanggung_jawab' => $ptj,
                'jabatan' => $ptj,
                'bahagian' => $ptj,
                'unit' => $ptj,

                'programme' => $programme,
                'program' => $programme,
                'course' => $programme,
                'jurusan' => $programme,
                'program_kursus' => $programme,
                'semester' => $semester,
                'appointment_date' => $request->appointment_date,
                'pickup_date' => $request->appointment_date,

                'appointment_time' => $appointmentTime,
                'time' => $appointmentTime,
                'time_slot' => $appointmentTime,
                'slot_time' => $appointmentTime,
                'selected_time' => $appointmentTime,
                'booking_time' => $appointmentTime,
                'masa' => $appointmentTime,
                'masa_temu_janji' => $appointmentTime,

                'start_time' => $appointmentTimeStart,
                'end_time' => $appointmentTimeEnd,
                'appointment_start_time' => $appointmentTimeStart,
                'appointment_end_time' => $appointmentTimeEnd,
                'time_start' => $appointmentTimeStart,
                'time_end' => $appointmentTimeEnd,
                'pickup_start_time' => $appointmentTimeStart,
                'pickup_end_time' => $appointmentTimeEnd,
                'masa_mula' => $appointmentTimeStart,
                'masa_tamat' => $appointmentTimeEnd,
                'waktu_mula' => $appointmentTimeStart,
                'waktu_tamat' => $appointmentTimeEnd,

                'return_date' => $request->return_date,
                'expected_return_date' => $request->return_date,

                'item_name' => $itemSummary,
                'barang_name' => $itemSummary,
                'item' => $itemSummary,
                'nama_barang' => $itemSummary,
                'item_title' => $itemSummary,
                'item_names' => $itemNamesText,
                'items' => $itemNamesText,
                'items_name' => $itemNamesText,
                'barang_names' => $itemNamesText,

                'category_name' => $categorySummary,
                'category' => $categorySummary,
                'kategori' => $categorySummary,
                'item_category' => $categorySummary,
                'item_category_name' => $categorySummary,
                'kategori_barang' => $categorySummary,
                'category_names' => $categoryNamesText,

                'quantity' => $totalQuantity,
                'qty' => $totalQuantity,
                'total_quantity' => $totalQuantity,
                'item_quantity' => $totalQuantity,
                'total_item_quantity' => $totalQuantity,
                'total_items' => $totalQuantity,

                'purpose' => $request->purpose,
                'notes' => $request->purpose,
                'status' => 'Pending',
                'appointment_status' => 'Pending',
                'stock_deducted' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            $appointmentData = $this->filterColumns('appointments', $appointmentData);
            $appointmentId = DB::table('appointments')->insertGetId($appointmentData);

            foreach ($cartItems as $row) {
                $itemRow = [
                    'appointment_id' => $appointmentId,
                    'item_id' => $row['item_id'],
                    'item_name' => $row['item_name'],
                    'barang_name' => $row['item_name'],
                    'name' => $row['item_name'],
                    'item' => $row['item_name'],
                    'nama_barang' => $row['item_name'],
                    'quantity' => (int) ($row['quantity'] ?? 1),
                    'qty' => (int) ($row['quantity'] ?? 1),
                    'booked_quantity' => (int) ($row['quantity'] ?? 1),
                    'rented_quantity' => (int) ($row['quantity'] ?? 1),
                    'category_id' => $row['category_id'],
                    'category_name' => $row['category_name'],
                    'category' => $row['category_name'],
                    'kategori' => $row['category_name'],
                    'item_category' => $row['category_name'],
                    'item_category_name' => $row['category_name'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                DB::table('appointment_items')->insert($this->filterColumns('appointment_items', $itemRow));
            }

            DB::commit();
            session()->forget(['client_cart', 'client_booking_cart']);

            return redirect()->route('client.status')->with('success', 'Permohonan temu janji berjaya dihantar.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withInput()->with('error', 'Permohonan gagal dihantar. Sila cuba semula. ' . $e->getMessage());
        }
    }

    private function filterColumns(string $table, array $data): array
    {
        $columns = $this->tableColumns($table);

        if (empty($columns)) {
            return [];
        }

        return array_intersect_key($data, array_flip($columns));
    }

    public function status(Request $request)
    {
        $data = $this->baseViewData($request, 'status');

        $appointments = $this->hasTable('appointments')
            ? $this->currentUserAppointmentsQuery($request, 'status')->orderByDesc('created_at')->get()
            : collect();

        $appointments = $appointments->filter(function ($appointment) {
            $status = strtolower($this->appointmentStatus($appointment));

            if (!in_array($status, ['cancelled', 'completed'], true)) {
                return true;
            }

            $date = $status === 'completed'
                ? ($appointment->completed_on ?? $appointment->updated_at ?? $appointment->created_at ?? null)
                : ($appointment->cancelled_on ?? $appointment->updated_at ?? $appointment->created_at ?? null);

            try {
                return Carbon::parse($date)->diffInDays(now()) < 3;
            } catch (\Throwable $e) {
                return true;
            }
        })->values();

        $statusFilter = trim((string) $request->input(
            'status',
            $request->input(
                'filter_status',
                $request->input(
                    'status_filter',
                    $request->input(
                        'appointment_status',
                        $request->input(
                            'record_status',
                            $request->input('filter', '')
                        )
                    )
                )
            )
        ));

        $normalizeStatus = function ($value) {
            return strtolower(str_replace([' ', '-'], '_', trim((string) $value)));
        };

        $statusFilterKey = $normalizeStatus($statusFilter);

        if ($statusFilterKey !== '' && !in_array($statusFilterKey, ['semua', 'all', 'all_status', 'semua_status'], true)) {
            $appointments = $appointments->filter(function ($appointment) use ($statusFilterKey, $normalizeStatus) {
                return $normalizeStatus($this->displayStatus($appointment)) === $statusFilterKey;
            })->values();
        }

        $appointmentIds = $appointments->pluck('id')->all();
        $this->warmAppointmentItemRowsCache($appointmentIds);
        $this->warmRentalRecordExistsCache($appointmentIds);

        $data += [
            'appointments' => $appointments,
            'helpers' => $this,
        ];

        return view('client.appointment-status', $data);
    }

    public function statusDetail(Request $request, $id)
    {
        $data = $this->baseViewData($request, 'status');

        $appointment = DB::table('appointments')->where('id', $id)->first();

        if (!$appointment) {
            abort(404);
        }

        $items = $this->itemRowsForAppointment($id);
        $rentalRecord = $this->hasTable('rental_records')
            ? DB::table('rental_records')->where('appointment_id', $id)->orderByDesc('created_at')->first()
            : null;

        $invoice = $this->hasTable('invoices')
            ? DB::table('invoices')->where('appointment_id', $id)->orderByDesc('created_at')->first()
            : null;

        $data += [
            'appointment' => $appointment,
            'items' => $items,
            'rentalRecord' => $rentalRecord,
            'invoice' => $invoice,
            'helpers' => $this,
        ];

        return view('client.appointment-detail', $data);
    }

    public function cancelAppointment(Request $request, $id)
    {
        $appointment = DB::table('appointments')->where('id', $id)->first();

        if (!$appointment) {
            return back()->with('error', 'Temu janji tidak dijumpai.');
        }

        $status = strtolower($this->appointmentStatus($appointment));

        if (!in_array($status, ['pending', 'confirmed'], true)) {
            return back()->with('error', 'Temu janji ini tidak boleh dibatalkan.');
        }

        $update = [
            'status' => 'Cancelled',
            'appointment_status' => 'Cancelled',
            'cancelled_on' => now()->toDateString(),
            'updated_at' => now(),
        ];

        DB::table('appointments')->where('id', $id)->update($this->filterColumns('appointments', $update));

        return redirect()->route('client.status')->with('success', 'Temu janji berjaya dibatalkan.');
    }

    private function selectedAppointmentIds(Request $request, $id = null): array
    {
        $rawIds = $request->input(
            'ids',
            $request->input(
                'selected_ids',
                $request->input(
                    'appointment_ids',
                    $request->input(
                        'records',
                        $request->input(
                            'record_ids',
                            $request->input('selected', $id !== null ? [$id] : [])
                        )
                    )
                )
            )
        );

        if (is_string($rawIds)) {
            $decoded = json_decode($rawIds, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $rawIds = $decoded;
            } else {
                $rawIds = preg_split('/\s*,\s*/', $rawIds);
            }
        }

        if (!is_array($rawIds)) {
            $rawIds = [$rawIds];
        }

        return collect($rawIds)
            ->flatten()
            ->map(fn ($value) => trim((string) $value))
            ->filter(fn ($value) => $value !== '')
            ->unique()
            ->values()
            ->all();
    }

    private function clientDeleteResponse(Request $request, bool $success, string $message, array $extra = [])
    {
        if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
            return response()->json(array_merge([
                'success' => $success,
                'message' => $message,
            ], $extra), $success ? 200 : 422);
        }

        return back()->with($success ? 'success' : 'error', $message);
    }

    private function softDeleteClientAppointments(Request $request, array $ids, bool $recordsOnly = false)
    {
        if (empty($ids)) {
            return $this->clientDeleteResponse($request, false, 'Sila pilih rekod untuk dipadam.');
        }

        if (!$this->hasTable('appointments')) {
            return $this->clientDeleteResponse($request, false, 'Table appointments tidak wujud.');
        }

        $visibilityColumn = $recordsOnly ? 'hidden_from_client_records' : 'hidden_from_client_status';

        if (!$this->hasColumn('appointments', $visibilityColumn)) {
            return $this->clientDeleteResponse($request, false, 'Column delete client belum wujud. Sila run migration archive dahulu.');
        }

        $appointments = $this->currentUserAppointmentsQuery($request, $recordsOnly ? 'records' : 'status')
            ->whereIn('id', $ids)
            ->get();

        if ($appointments->isEmpty()) {
            return $this->clientDeleteResponse($request, false, 'Rekod tidak dijumpai atau telah dipadam.');
        }

        /*
            Delete client hanya untuk Completed dan Cancelled seperti flow asal.
            Jika user pilih Pending/Confirmed sekali, rekod itu akan skip, bukan gagalkan semua delete.
        */
        $deletableIds = $appointments
            ->filter(function ($appointment) {
                $status = strtolower(trim($this->displayStatus($appointment)));

                return in_array($status, ['completed', 'cancelled'], true);
            })
            ->pluck('id')
            ->map(fn ($value) => (string) $value)
            ->values()
            ->all();

        if (empty($deletableIds)) {
            return $this->clientDeleteResponse($request, true, 'Tiada rekod Completed atau Cancelled untuk dipadam.', [
                'deleted_count' => 0,
                'skipped_count' => count($ids),
            ]);
        }

        $deleteData = [];

        $deleteData[$visibilityColumn] = true;

        if ($this->hasColumn('appointments', 'updated_at')) {
            $deleteData['updated_at'] = now();
        }

        DB::table('appointments')
            ->whereIn('id', $deletableIds)
            ->update($deleteData);

        $deletedCount = count($deletableIds);
        $skippedCount = count($ids) - $deletedCount;

        $message = $deletedCount . ' rekod berjaya dihilangkan daripada paparan pelanggan. Data masih kekal dalam database.';

        if ($skippedCount > 0) {
            $message .= ' ' . $skippedCount . ' rekod tidak dipadam kerana bukan Completed atau Cancelled.';
        }

        return $this->clientDeleteResponse($request, true, $message, [
            'deleted_count' => $deletedCount,
            'skipped_count' => max(0, $skippedCount),
        ]);
    }

    public function deleteAppointment(Request $request, $id)
    {
        return $this->softDeleteClientAppointments(
            $request,
            $this->selectedAppointmentIds($request, $id),
            false
        );
    }

    public function deleteRentalRecord(Request $request, $id)
    {
        return $this->softDeleteClientAppointments(
            $request,
            $this->selectedAppointmentIds($request, $id),
            true
        );
    }

    public function bulkDeleteAppointments(Request $request)
    {
        return $this->softDeleteClientAppointments(
            $request,
            $this->selectedAppointmentIds($request),
            false
        );
    }

    public function bulkDeleteRentalRecords(Request $request)
    {
        return $this->softDeleteClientAppointments(
            $request,
            $this->selectedAppointmentIds($request),
            true
        );
    }

    public function deleteSelectedAppointments(Request $request)
    {
        return $this->bulkDeleteAppointments($request);
    }

    public function deleteSelectedRentalRecords(Request $request)
    {
        return $this->bulkDeleteRentalRecords($request);
    }

    public function rentalRecords(Request $request)
    {
        $data = $this->baseViewData($request, 'records');

        $appointments = $this->hasTable('appointments')
            ? $this->currentUserAppointmentsQuery($request, 'records')
                ->orderByDesc('created_at')
                ->get()
            : collect();

        $appointments = $appointments->filter(function ($appointment) {
            $status = strtolower(trim($this->appointmentStatus($appointment)));

            return in_array($status, ['completed', 'cancelled'], true);
        })->values();

        $statusFilter = trim((string) $request->input(
            'status',
            $request->input(
                'filter_status',
                $request->input(
                    'status_filter',
                    $request->input(
                        'appointment_status',
                        $request->input(
                            'record_status',
                            $request->input('filter', '')
                        )
                    )
                )
            )
        ));

        $yearFilter = trim((string) $request->input(
            'year',
            $request->input(
                'filter_year',
                $request->input(
                    'tahun',
                    $request->input(
                        'record_year',
                        $request->input('year_filter', '')
                    )
                )
            )
        ));

        $normalizeStatus = function ($value) {
            return strtolower(str_replace([' ', '-'], '_', trim((string) $value)));
        };

        $statusFilterKey = $normalizeStatus($statusFilter);
        $selectedStatus = $statusFilterKey !== '' && !in_array($statusFilterKey, ['semua', 'all', 'all_status', 'semua_status'], true)
            ? $statusFilterKey
            : 'all';

        if ($statusFilterKey !== '' && !in_array($statusFilterKey, ['semua', 'all', 'all_status', 'semua_status'], true)) {
            $appointments = $appointments->filter(function ($appointment) use ($statusFilterKey, $normalizeStatus) {
                return $normalizeStatus($this->displayStatus($appointment)) === $statusFilterKey;
            })->values();
        }

        $recordYears = $appointments
            ->map(function ($appointment) {
                $date = $appointment->appointment_date
                    ?? $appointment->pickup_date
                    ?? $appointment->return_date
                    ?? $appointment->created_at
                    ?? null;

                if (!$date) {
                    return null;
                }

                try {
                    return Carbon::parse($date)->format('Y');
                } catch (\Throwable $e) {
                    return null;
                }
            })
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        if ($yearFilter !== '' && !in_array(strtolower($yearFilter), ['semua', 'all', 'semua tahun', 'semua_tahun'], true)) {
            $appointments = $appointments->filter(function ($appointment) use ($yearFilter) {
                $date = $appointment->appointment_date
                    ?? $appointment->pickup_date
                    ?? $appointment->return_date
                    ?? $appointment->created_at
                    ?? null;

                if (!$date) {
                    return false;
                }

                try {
                    return Carbon::parse($date)->format('Y') === $yearFilter;
                } catch (\Throwable $e) {
                    return false;
                }
            })->values();
        }

        $appointmentIds = $appointments->pluck('id')->all();
        $this->warmAppointmentItemRowsCache($appointmentIds);
        $this->warmRentalRecordExistsCache($appointmentIds);

        $data += [
            'appointments' => $appointments,
            'selectedStatus' => $selectedStatus,
            'selectedYear' => $yearFilter !== '' ? $yearFilter : 'all',
            'recordYears' => $recordYears,
            'helpers' => $this,
        ];

        return view('client.rental-records', $data);
    }

    public function rentalRecordDetail(Request $request, $id)
    {
        $data = $this->baseViewData($request, 'records');

        $appointment = DB::table('appointments')->where('id', $id)->first();

        if (!$appointment) {
            abort(404);
        }

        $items = $this->itemRowsForAppointment($id);

        $rentalRecord = $this->hasTable('rental_records')
            ? DB::table('rental_records')->where('appointment_id', $id)->orderByDesc('created_at')->first()
            : null;

        $data += [
            'appointment' => $appointment,
            'items' => $items,
            'rentalRecord' => $rentalRecord,
            'helpers' => $this,
        ];

        return view('client.rental-record-detail', $data);
    }

    public function profile(Request $request)
    {
        $data = $this->baseViewData($request, 'profile');

        return view('client.profile', $data);
    }

    public function updateProfile(Request $request)
    {
        if (!$this->hasTable('profiles')) {
            return back()->with('error', 'Table profiles tidak dijumpai.');
        }

        $profile = $this->clientProfile($request);
        $id = $profile->id ?? $this->clientId($request);

        if (!$id) {
            return back()->with('error', 'Akaun tidak dijumpai.');
        }

        $clientType = $request->client_type === 'Staff' ? 'Staf' : $request->client_type;

        $data = $this->filterColumns('profiles', [
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'client_type' => $clientType,
            'user_type' => $clientType,
            'user_status' => $clientType,
            'matric_no' => $clientType === 'Pelajar' ? $request->matric_no : null,
            'staff_no' => $clientType === 'Staf' ? $request->staff_no : null,
            'ptj' => $clientType === 'Staf' ? $request->ptj : null,
            'programme' => $clientType === 'Pelajar' ? $request->programme : null,
            'program' => $clientType === 'Pelajar' ? $request->programme : null,
            'jurusan' => $clientType === 'Pelajar' ? $request->programme : null,
            'semester' => $request->semester,
            'updated_at' => now(),
        ]);

        try {
            DB::table('profiles')->where('id', $id)->update($data);
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Profil gagal dikemaskini. Sila semak jenis pelanggan dan maklumat yang diisi.');
        }

        return back()->with('success', 'Profil berjaya dikemaskini.');
    }

    public function helperText($value, string $fallback = '-'): string
    {
        return $this->text($value, $fallback);
    }

    public function helperMoney($value): string
    {
        return $this->money($value);
    }

    public function helperDate($value): string
    {
        return $this->dateText($value);
    }

    public function helperDisplayStatus($appointment): string
    {
        return $this->displayStatus($appointment);
    }

    public function helperPickupDate($appointment): string
    {
        return $this->pickupDate($appointment);
    }

    public function helperReturnDate($appointment): string
    {
        return $this->dateText($this->returnDate($appointment));
    }

    public function helperItemNames($appointment): string
    {
        return $this->itemNames($appointment);
    }

    public function helperItemQuantity($appointment): string
    {
        return $this->itemQuantity($appointment);
    }

    public function helperItemTitleSummary($appointment): string
    {
        return $this->itemTitleSummary($appointment);
    }

    public function helperItemCategorySummary($appointment): string
    {
        return $this->itemCategorySummary($appointment);
    }

    public function helperCanClientDelete($appointment): bool
    {
        $status = strtolower(trim($this->appointmentStatus($appointment)));

        return in_array($status, ['cancelled', 'completed'], true);
    }


    public function helperPurpose($appointment): string
    {
        return $this->text(
            $appointment->purpose
                ?? $appointment->notes
                ?? $appointment->tujuan
                ?? $appointment->rental_purpose
                ?? $appointment->booking_purpose
                ?? $appointment->description
                ?? '',
            '-'
        );
    }

    public function helperConfirmedDate($appointment): string
    {
        return $this->dateText(
            $appointment->appointment_date_confirmed_on
                ?? $appointment->confirmed_date
                ?? $appointment->confirmed_at
                ?? $appointment->admin_confirmed_date
                ?? $appointment->approved_at
                ?? $appointment->approved_date
                ?? null
        );
    }

    public function helperClosedDate($appointment): string
    {
        /*
            Tarikh selesai/dikemaskini hanya dipaparkan untuk rekod yang sudah ditutup.
            Untuk Pending/Confirmed, jangan guna updated_at supaya tarikh admin sahkan tidak muncul sebagai tarikh selesai.
        */
        $status = strtolower(str_replace([' ', '-'], '_', $this->appointmentStatus($appointment)));

        if (!in_array($status, ['completed', 'cancelled', 'not_completed', 'not_returned'], true)) {
            return '-';
        }

        return $this->dateText(
            $appointment->completed_on
                ?? $appointment->cancelled_on
                ?? $appointment->closed_date
                ?? $appointment->closed_at
                ?? $appointment->updated_at
                ?? null
        );
    }


    public function helperPrice($appointment, $rentalRecord = null): string
    {
        $price = $rentalRecord->price
            ?? $rentalRecord->total_price
            ?? $rentalRecord->amount
            ?? $rentalRecord->total_amount
            ?? $appointment->price
            ?? $appointment->total_price
            ?? $appointment->amount
            ?? $appointment->total_amount
            ?? 0;

        return $this->money($this->number($price, 0));
    }

    public function helperPaymentStatus($appointment, $rentalRecord = null): string
    {
        return $this->text(
            $rentalRecord->payment_status
                ?? $rentalRecord->payment
                ?? $rentalRecord->status_bayaran
                ?? $appointment->payment_status
                ?? $appointment->payment
                ?? $appointment->status_bayaran
                ?? '',
            '-'
        );
    }

    public function helperActualReturnDate($appointment, $rentalRecord = null): string
    {
        return $this->dateText(
            $rentalRecord->actual_return_date
                ?? $rentalRecord->return_date
                ?? $rentalRecord->returned_date
                ?? $rentalRecord->returned_at
                ?? $rentalRecord->tarikh_pemulangan
                ?? $appointment->actual_return_date
                ?? $appointment->returned_date
                ?? $appointment->returned_at
                ?? $appointment->completed_on
                ?? null
        );
    }

    public function helperReturnedQuantity($appointment, $rentalRecord = null, $items = null): string
    {
        $direct = $rentalRecord->returned_quantity
            ?? $rentalRecord->return_quantity
            ?? $rentalRecord->quantity_returned
            ?? $rentalRecord->quantity
            ?? $rentalRecord->qty
            ?? $appointment->returned_quantity
            ?? $appointment->return_quantity
            ?? $appointment->quantity_returned
            ?? '';

        if ($this->text($direct, '') !== '') {
            return $this->text($direct, '-');
        }

        if ($items) {
            try {
                $total = collect($items)->sum(function ($item) {
                    return (int) (
                        $item['quantity']
                            ?? $item['qty']
                            ?? $item->quantity
                            ?? $item->qty
                            ?? 0
                    );
                });

                if ($total > 0) {
                    return (string) $total;
                }
            } catch (\Throwable $e) {
                //
            }
        }

        return $this->itemQuantity($appointment);
    }

    public function helperAdminNote($appointment, $rentalRecord = null): string
    {
        return $this->text(
            $rentalRecord->admin_note
                ?? $rentalRecord->admin_notes
                ?? $rentalRecord->notes
                ?? $rentalRecord->catatan_admin
                ?? $appointment->admin_note
                ?? $appointment->admin_notes
                ?? $appointment->return_note
                ?? $appointment->return_notes
                ?? $appointment->catatan_admin
                ?? '',
            '-'
        );
    }

    public function helperShouldShowRentalInfo($appointment, $rentalRecord = null): bool
    {
        if ($rentalRecord) {
            return true;
        }

        $status = strtolower(str_replace(' ', '_', $this->displayStatus($appointment)));

        if (in_array($status, ['not_completed', 'not_returned', 'completed'], true)) {
            return true;
        }

        return $this->hasRentalUpdate($appointment);
    }

    public function helperInvoiceUrl($appointment, $rentalRecord = null, $invoice = null): string
    {
        $invoice = $this->invoicePathFrom($invoice)
            ?: $this->invoicePathFrom($rentalRecord)
            ?: $this->invoicePathFrom($appointment);

        return $invoice !== '' ? $this->buildInvoiceUrl($invoice) : '';
    }

    private function invoicePathFrom($source): string
    {
        if (!$source) {
            return '';
        }

        if (is_string($source)) {
            return trim($source);
        }

        foreach ([
            'invoice_url',
            'invoice_file',
            'invoice',
            'receipt_url',
            'receipt_file',
            'file_url',
            'payment_receipt',
            'path',
            'file_path',
            'url',
        ] as $column) {
            if (isset($source->{$column}) && trim((string) $source->{$column}) !== '') {
                return trim((string) $source->{$column});
            }
        }

        return '';
    }

    public function helperImageUrl(?string $path): string
    {
        return $this->buildImageUrl($path);
    }

    public function helperItemImage($item): string
    {
        return $this->itemImage($item);
    }

    public function helperItemStatus($item): string
    {
        return $this->itemStatus($item);
    }

    public function helperCategoryName($item, array $categoryMap = []): string
    {
        return $this->itemCategoryName($item, $categoryMap);
    }

    public function helperAppointmentTime($appointment): string
    {
        return $this->appointmentTime($appointment);
    }

    public function helperClientType($appointment): string
    {
        return $this->text($appointment->client_type ?? $appointment->user_status ?? '-', '-');
    }
}
