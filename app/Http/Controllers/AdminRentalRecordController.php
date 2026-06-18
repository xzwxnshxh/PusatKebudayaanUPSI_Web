<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class AdminRentalRecordController extends Controller
{
    private array $schemaTableCache = [];
    private array $schemaColumnsCache = [];

    private function adminName()
    {
        return session('admin_name', env('ADMIN_NAME', 'Admin'));
    }

    private function hasTable($table)
    {
        $table = trim((string) $table);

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

    private function hasColumn($table, $column)
    {
        $table = trim((string) $table);
        $column = trim((string) $column);

        if ($table === '' || $column === '') {
            return false;
        }

        if (!array_key_exists($table, $this->schemaColumnsCache)) {
            if (!$this->hasTable($table)) {
                $this->schemaColumnsCache[$table] = [];
            } else {
                try {
                    $this->schemaColumnsCache[$table] = Schema::getColumnListing($table);
                } catch (\Throwable $e) {
                    $this->schemaColumnsCache[$table] = [];
                }
            }
        }

        return in_array($column, $this->schemaColumnsCache[$table], true);
    }

    private function monthName($month)
    {
        $months = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mac',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Ogos',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Dis',
        ];

        return $months[(int) $month] ?? '';
    }

    private function completedRentalQuery()
    {
        $query = DB::table('rental_records as rr')
            ->join('appointments as a', 'a.id', '=', 'rr.appointment_id');

        if ($this->hasColumn('appointments', 'status')) {
            $query->where('a.status', 'Completed');
        }

        return $this->applyRentalRecordVisibility($query);
    }

    private function applyRentalRecordVisibility($query)
    {
        if ($this->hasColumn('appointments', 'hidden_from_rental_record')) {
            $query->where(function ($subQuery) {
                $subQuery->whereNull('a.hidden_from_rental_record')
                    ->orWhere('a.hidden_from_rental_record', false);
            });
        }

        if ($this->hasColumn('rental_records', 'hidden_from_rental_record')) {
            $query->where(function ($subQuery) {
                $subQuery->whereNull('rr.hidden_from_rental_record')
                    ->orWhere('rr.hidden_from_rental_record', false);
            });
        }

        return $query;
    }

    private function applyPickupDateRange($query, $startDate, $endDate)
    {
        if ($this->hasColumn('appointments', 'pickup_date')) {
            $query->whereBetween('a.pickup_date', [
                $startDate->format('Y-m-d'),
                $endDate->format('Y-m-d'),
            ]);
        }

        return $query;
    }

    private function getPeriodData($period, $dateInputValue, $weekInputValue, $monthInputValue, $yearInputValue)
    {
        if ($period == 'daily') {
            $selectedDate = Carbon::parse($dateInputValue);

            return [
                'startDate' => $selectedDate->copy(),
                'endDate' => $selectedDate->copy(),
                'periodTitle' => 'Harian (' . $selectedDate->format('d/m/Y') . ')',
            ];
        }

        if ($period == 'weekly') {
            if (!preg_match('/^(\d{4})-W(\d{2})$/', $weekInputValue, $matches)) {
                $weekInputValue = now()->format('o-\WW');
                preg_match('/^(\d{4})-W(\d{2})$/', $weekInputValue, $matches);
            }

            $selectedYear = (int) $matches[1];
            $selectedWeek = (int) $matches[2];

            $startOfWeek = Carbon::now()
                ->setISODate($selectedYear, $selectedWeek)
                ->startOfWeek(Carbon::MONDAY);

            $endOfWeek = $startOfWeek->copy()->endOfWeek(Carbon::SUNDAY);

            return [
                'startDate' => $startOfWeek,
                'endDate' => $endOfWeek,
                'periodTitle' => 'Minggu ' . $selectedWeek . ' (' . $startOfWeek->format('d/m') . ' - ' . $endOfWeek->format('d/m/Y') . ')',
            ];
        }

        if ($period == 'monthly') {
            $selectedMonth = Carbon::parse($monthInputValue . '-01');

            return [
                'startDate' => $selectedMonth->copy()->startOfMonth(),
                'endDate' => $selectedMonth->copy()->endOfMonth(),
                'periodTitle' => 'Bulanan (' . $this->monthName($selectedMonth->month) . ' ' . $selectedMonth->year . ')',
            ];
        }

        $selectedYear = (int) $yearInputValue;

        return [
            'startDate' => Carbon::create($selectedYear, 1, 1),
            'endDate' => Carbon::create($selectedYear, 12, 31),
            'periodTitle' => 'Tahunan (' . $selectedYear . ')',
        ];
    }

    private function buildCompletedChart($period, $dateInputValue, $weekInputValue, $monthInputValue, $yearInputValue)
    {
        $completedChart = [
            'labels' => [],
            'data' => [],
        ];

        if (!$this->hasTable('rental_records') || !$this->hasTable('appointments')) {
            return $completedChart;
        }

        if (!$this->hasColumn('appointments', 'pickup_date')) {
            return $completedChart;
        }

        if ($period == 'daily') {
            $selectedDate = Carbon::parse($dateInputValue);

            $completedChart['labels'] = [$selectedDate->format('d/m')];

            $completedChart['data'][] = $this->completedRentalQuery()
                ->whereDate('a.pickup_date', $selectedDate->format('Y-m-d'))
                ->count();
        }

        elseif ($period == 'weekly') {
            if (!preg_match('/^(\d{4})-W(\d{2})$/', $weekInputValue, $matches)) {
                $weekInputValue = now()->format('o-\WW');
                preg_match('/^(\d{4})-W(\d{2})$/', $weekInputValue, $matches);
            }

            $selectedYear = (int) $matches[1];
            $selectedWeek = (int) $matches[2];

            $startOfWeek = Carbon::now()
                ->setISODate($selectedYear, $selectedWeek)
                ->startOfWeek(Carbon::MONDAY);

            $days = [
                'Isn' => $startOfWeek->copy(),
                'Sel' => $startOfWeek->copy()->addDays(1),
                'Rab' => $startOfWeek->copy()->addDays(2),
                'Kha' => $startOfWeek->copy()->addDays(3),
                'Jum' => $startOfWeek->copy()->addDays(4),
                'Sab' => $startOfWeek->copy()->addDays(5),
                'Aha' => $startOfWeek->copy()->addDays(6),
            ];

            foreach ($days as $label => $date) {
                $completedChart['labels'][] = $label;

                $completedChart['data'][] = $this->completedRentalQuery()
                    ->whereDate('a.pickup_date', $date->format('Y-m-d'))
                    ->count();
            }
        }

        elseif ($period == 'monthly') {
            $selectedMonth = Carbon::parse($monthInputValue . '-01');

            $startOfMonth = $selectedMonth->copy()->startOfMonth();
            $endOfMonth = $selectedMonth->copy()->endOfMonth();

            for ($weekNo = 1; $weekNo <= 5; $weekNo++) {
                $weekStart = $startOfMonth->copy()->addWeeks($weekNo - 1);
                $weekEnd = $weekStart->copy()->addDays(6);

                $completedChart['labels'][] = 'Minggu ' . $weekNo;

                if ($weekStart->gt($endOfMonth)) {
                    $completedChart['data'][] = 0;
                    continue;
                }

                if ($weekEnd->gt($endOfMonth)) {
                    $weekEnd = $endOfMonth->copy();
                }

                $completedChart['data'][] = $this->completedRentalQuery()
                    ->whereBetween('a.pickup_date', [
                        $weekStart->format('Y-m-d'),
                        $weekEnd->format('Y-m-d'),
                    ])
                    ->count();
            }
        }

        else {
            $selectedYear = (int) $yearInputValue;

            for ($monthNo = 1; $monthNo <= 12; $monthNo++) {
                $completedChart['labels'][] = $this->monthName($monthNo);

                $completedChart['data'][] = $this->completedRentalQuery()
                    ->whereYear('a.pickup_date', $selectedYear)
                    ->whereMonth('a.pickup_date', $monthNo)
                    ->count();
            }
        }

        return $completedChart;
    }


    private function syncCompletedAppointmentsToRentalRecords()
    {
        if (!$this->hasTable('appointments') || !$this->hasTable('rental_records')) {
            return;
        }

        if (!$this->hasColumn('rental_records', 'appointment_id')) {
            return;
        }

        $completedAppointments = DB::table('appointments as a')
            ->leftJoin('rental_records as rr', 'rr.appointment_id', '=', 'a.id')
            ->where('a.status', 'Completed')
            ->whereNull('rr.appointment_id')
            ->select('a.*')
            ->get();

        foreach ($completedAppointments as $appointment) {
            $recordData = [];

            $setRentalColumn = function ($column, $value) use (&$recordData) {
                if ($this->hasColumn('rental_records', $column)) {
                    $recordData[$column] = $value;
                }
            };

            $setRentalColumn('appointment_id', $appointment->id);
            $setRentalColumn('client_name', $appointment->client_name ?? null);
            $setRentalColumn('phone', $appointment->phone ?? $appointment->phone_number ?? null);
            $setRentalColumn('phone_number', $appointment->phone_number ?? $appointment->phone ?? null);
            $setRentalColumn('client_type', $appointment->client_type ?? $appointment->user_status ?? null);
            $setRentalColumn('user_status', $appointment->user_status ?? $appointment->client_type ?? null);
            $setRentalColumn('matric_no', $appointment->matric_no ?? null);
            $setRentalColumn('programme', $appointment->programme ?? null);
            $setRentalColumn('staff_no', $appointment->staff_no ?? null);
            $setRentalColumn('ptj', $appointment->ptj ?? null);
            $setRentalColumn('pickup_date', $appointment->pickup_date ?? null);
            $setRentalColumn('return_date', $appointment->return_date ?? null);
            $setRentalColumn('actual_return_date', $appointment->actual_return_date ?? $appointment->completed_on ?? null);
            $setRentalColumn('returned_on', $appointment->returned_on ?? $appointment->actual_return_date ?? $appointment->completed_on ?? null);
            $setRentalColumn('completed_on', $appointment->completed_on ?? $appointment->actual_return_date ?? null);

            $finalPrice = $appointment->total_price ?? $appointment->price ?? 0;

            $setRentalColumn('total_price', $finalPrice);
            $setRentalColumn('price', $finalPrice);
            $setRentalColumn('amount', $finalPrice);
            $setRentalColumn('payment_status', $appointment->payment_status ?? null);
            $setRentalColumn('invoice_file', $appointment->invoice_file ?? null);
            $setRentalColumn('invoice_url', $appointment->invoice_url ?? null);
            $setRentalColumn('file_url', $appointment->file_url ?? null);
            $setRentalColumn('receipt_url', $appointment->receipt_url ?? null);
            $setRentalColumn('admin_note', $appointment->admin_note ?? $appointment->completion_notes ?? null);
            $setRentalColumn('completion_notes', $appointment->completion_notes ?? $appointment->admin_note ?? null);
            $setRentalColumn('created_at', now());
            $setRentalColumn('updated_at', now());

            DB::table('rental_records')->insert($recordData);
        }
    }

    public function index(Request $request)
    {
        // Sync hanya untuk appointment yang sudah Completed tetapi belum ada dalam rental_records.
        // Ini fix supaya Rekod Sewaan dan trend ikut status Completed tanpa ubah design/function lain.
        $this->syncCompletedAppointmentsToRentalRecords();

        $adminName = $this->adminName();

        $period = $request->period ?? 'monthly';

        if (!in_array($period, ['daily', 'weekly', 'monthly', 'yearly'])) {
            $period = 'monthly';
        }

        $dateInputValue = $request->date ?? now()->format('Y-m-d');
        $weekInputValue = $request->week ?? now()->format('o-\WW');
        $monthInputValue = $request->month ?? now()->format('Y-m');
        $yearInputValue = $request->year ?? now()->format('Y');

        $topLimit = (int) ($request->top ?? 10);

        if (!in_array($topLimit, [5, 10, 15, 20])) {
            $topLimit = 10;
        }

        $selectedCategory = $request->item_category ?? 'all';
        $selectedPayment = $request->payment_status ?? 'all';
        $search = $request->search ?? '';

        $fixedCategories = [
            'Pakaian & Aksesori Kebudayaan',
            'Peralatan Muzik Moden/Tradisional',
        ];

        $periodData = $this->getPeriodData(
            $period,
            $dateInputValue,
            $weekInputValue,
            $monthInputValue,
            $yearInputValue
        );

        $startDate = $periodData['startDate'];
        $endDate = $periodData['endDate'];
        $periodTitle = $periodData['periodTitle'];

        $completedChart = $this->buildCompletedChart(
            $period,
            $dateInputValue,
            $weekInputValue,
            $monthInputValue,
            $yearInputValue
        );

        $totalRentalRecords = 0;
        $totalIncome = 0;
        $totalItemsRented = 0;
        $topCategory = '-';

        if ($this->hasTable('rental_records') && $this->hasTable('appointments')) {
            $totalRentalRecordsQuery = $this->completedRentalQuery();
            $totalRentalRecordsQuery = $this->applyPickupDateRange($totalRentalRecordsQuery, $startDate, $endDate);
            $totalRentalRecords = $totalRentalRecordsQuery->count();

            if ($this->hasColumn('rental_records', 'total_price')) {
                $incomeQuery = $this->completedRentalQuery();
                $incomeQuery = $this->applyPickupDateRange($incomeQuery, $startDate, $endDate);
                $totalIncome = $incomeQuery->sum('rr.total_price');
            }
        }

        if (
            $this->hasTable('appointment_items') &&
            $this->hasTable('appointments') &&
            $this->hasTable('rental_records')
        ) {
            $itemsQuery = DB::table('appointment_items as ai')
                ->join('appointments as a', 'a.id', '=', 'ai.appointment_id')
                ->join('rental_records as rr', 'rr.appointment_id', '=', 'a.id');

            if ($this->hasColumn('appointments', 'status')) {
                $itemsQuery->where('a.status', 'Completed');
            }

            if ($this->hasColumn('appointments', 'pickup_date')) {
                $itemsQuery->whereBetween('a.pickup_date', [
                    $startDate->format('Y-m-d'),
                    $endDate->format('Y-m-d'),
                ]);
            }

            $itemsQuery = $this->applyRentalRecordVisibility($itemsQuery);

            $totalItemsRented = $itemsQuery->sum('ai.quantity');
        }

        $categoryChart = [
            'labels' => $fixedCategories,
            'data' => [],
        ];

        foreach ($fixedCategories as $fixedCategory) {
            $categoryTotal = 0;

            if (
                $this->hasTable('appointment_items') &&
                $this->hasTable('appointments') &&
                $this->hasTable('rental_records') &&
                $this->hasTable('items') &&
                $this->hasTable('categories')
            ) {
                $categoryQuery = DB::table('appointment_items as ai')
                    ->join('appointments as a', 'a.id', '=', 'ai.appointment_id')
                    ->join('rental_records as rr', 'rr.appointment_id', '=', 'a.id')
                    ->join('items as i', 'i.id', '=', 'ai.item_id')
                    ->leftJoin('categories as c', 'c.id', '=', 'i.category_id');

                if ($this->hasColumn('appointments', 'status')) {
                    $categoryQuery->where('a.status', 'Completed');
                }

                if ($this->hasColumn('appointments', 'pickup_date')) {
                    $categoryQuery->whereBetween('a.pickup_date', [
                        $startDate->format('Y-m-d'),
                        $endDate->format('Y-m-d'),
                    ]);
                }

                $categoryQuery = $this->applyRentalRecordVisibility($categoryQuery);

                $categoryTotal = $categoryQuery
                    ->where('c.name', $fixedCategory)
                    ->sum('ai.quantity');
            }

            $categoryChart['data'][] = (int) $categoryTotal;
        }

        if (!empty($categoryChart['data'])) {
            $maxCategoryValue = max($categoryChart['data']);

            if ($maxCategoryValue > 0) {
                $maxIndex = array_search($maxCategoryValue, $categoryChart['data']);
                $topCategory = $categoryChart['labels'][$maxIndex] ?? '-';
            }
        }

        $topItemChart = [
            'labels' => [],
            'data' => [],
        ];

        if (
            $this->hasTable('appointment_items') &&
            $this->hasTable('appointments') &&
            $this->hasTable('rental_records') &&
            $this->hasTable('items') &&
            $this->hasTable('categories')
        ) {
            $topItemQuery = DB::table('appointment_items as ai')
                ->join('appointments as a', 'a.id', '=', 'ai.appointment_id')
                ->join('rental_records as rr', 'rr.appointment_id', '=', 'a.id')
                ->join('items as i', 'i.id', '=', 'ai.item_id')
                ->leftJoin('categories as c', 'c.id', '=', 'i.category_id');

            if ($this->hasColumn('appointments', 'status')) {
                $topItemQuery->where('a.status', 'Completed');
            }

            if ($this->hasColumn('appointments', 'pickup_date')) {
                $topItemQuery->whereBetween('a.pickup_date', [
                    $startDate->format('Y-m-d'),
                    $endDate->format('Y-m-d'),
                ]);
            }

            $topItemQuery = $this->applyRentalRecordVisibility($topItemQuery);

            if ($selectedCategory !== 'all') {
                $topItemQuery->where('c.name', $selectedCategory);
            }

            $topItems = $topItemQuery
                ->select('i.name as item_name', DB::raw('sum(ai.quantity) as total_quantity'))
                ->groupBy('i.name')
                ->orderByDesc('total_quantity')
                ->limit($topLimit)
                ->get();

            foreach ($topItems as $item) {
                $topItemChart['labels'][] = $item->item_name ?? '-';
                $topItemChart['data'][] = (int) $item->total_quantity;
            }
        }

        $tableRecords = collect();

        if ($this->hasTable('rental_records') && $this->hasTable('appointments')) {
            $selectColumns = [
                'rr.*',
                'a.id as appointment_id',
            ];

            if ($this->hasColumn('rental_records', 'return_date')) {
                $selectColumns[] = 'rr.return_date as rental_return_date';
            } else {
                $selectColumns[] = DB::raw("null as rental_return_date");
            }

            if ($this->hasColumn('appointments', 'return_date')) {
                $selectColumns[] = 'a.return_date as appointment_return_date';
            } else {
                $selectColumns[] = DB::raw("null as appointment_return_date");
            }

            if ($this->hasColumn('appointments', 'client_name')) {
                $selectColumns[] = 'a.client_name';
            } else {
                $selectColumns[] = DB::raw("'-' as client_name");
            }

            if ($this->hasColumn('appointments', 'client_type')) {
                $selectColumns[] = 'a.client_type';
            } else {
                $selectColumns[] = DB::raw("'-' as client_type");
            }

            if ($this->hasColumn('appointments', 'matric_no')) {
                $selectColumns[] = 'a.matric_no';
            } elseif ($this->hasColumn('appointments', 'no_matrik')) {
                $selectColumns[] = 'a.no_matrik as matric_no';
            } else {
                $selectColumns[] = DB::raw("null as matric_no");
            }

            if ($this->hasColumn('appointments', 'programme')) {
                $selectColumns[] = 'a.programme';
            } elseif ($this->hasColumn('appointments', 'jurusan')) {
                $selectColumns[] = 'a.jurusan as programme';
            } else {
                $selectColumns[] = DB::raw("null as programme");
            }

            if ($this->hasColumn('appointments', 'staff_no')) {
    $selectColumns[] = 'a.staff_no';
} elseif ($this->hasColumn('rental_records', 'staff_no')) {
    $selectColumns[] = 'rr.staff_no';
} else {
    $selectColumns[] = DB::raw("null as staff_no");
}

if ($this->hasColumn('appointments', 'ptj')) {
    $selectColumns[] = 'a.ptj';
} elseif ($this->hasColumn('rental_records', 'ptj')) {
    $selectColumns[] = 'rr.ptj';
} else {
    $selectColumns[] = DB::raw("null as ptj");
}

            if ($this->hasColumn('appointments', 'pickup_date')) {
                $selectColumns[] = 'a.pickup_date';
            } else {
                $selectColumns[] = DB::raw("null as pickup_date");
            }

            $tableQuery = DB::table('rental_records as rr')
                ->join('appointments as a', 'a.id', '=', 'rr.appointment_id')
                ->select($selectColumns);

            if ($this->hasColumn('appointments', 'status')) {
                $tableQuery->where('a.status', 'Completed');
            }

            $tableQuery = $this->applyRentalRecordVisibility($tableQuery);

            if ($this->hasColumn('appointments', 'pickup_date')) {
                $tableQuery->whereBetween('a.pickup_date', [
                    $startDate->format('Y-m-d'),
                    $endDate->format('Y-m-d'),
                ]);
            }

            if ($selectedPayment !== 'all' && $this->hasColumn('rental_records', 'payment_status')) {
                $tableQuery->where('rr.payment_status', $selectedPayment);
            }

            if ($this->hasColumn('rental_records', 'return_date')) {
                $tableQuery->orderBy('rr.return_date', 'desc');
            } else {
                $tableQuery->orderBy('rr.id', 'desc');
            }

            $tableRecords = $tableQuery->get();

            $appointmentIds = $tableRecords->pluck('appointment_id')->toArray();

            $itemsByAppointment = collect();

            if (
                count($appointmentIds) > 0 &&
                $this->hasTable('appointment_items') &&
                $this->hasTable('items')
            ) {
                $itemsByAppointment = DB::table('appointment_items as ai')
                    ->join('items as i', 'i.id', '=', 'ai.item_id')
                    ->leftJoin('categories as c', 'c.id', '=', 'i.category_id')
                    ->whereIn('ai.appointment_id', $appointmentIds)
                    ->select(
                        'ai.appointment_id',
                        'ai.quantity',
                        'i.name as item_name',
                        'c.name as category_name'
                    )
                    ->get()
                    ->groupBy('appointment_id');
            }

            $tableRecords = $tableRecords->map(function ($record) use ($itemsByAppointment) {
                $items = $itemsByAppointment[$record->appointment_id] ?? collect();

                $record->item_names = $items->pluck('item_name')->filter()->implode(', ');
                $record->category_names = $items->pluck('category_name')->filter()->unique()->implode(', ');
                $record->total_quantity = $items->sum('quantity');

                $record->display_return_date = $record->rental_return_date
                    ?? $record->appointment_return_date
                    ?? null;

                return $record;
            });

            if ($selectedCategory !== 'all') {
                $tableRecords = $tableRecords->filter(function ($record) use ($selectedCategory) {
                    return str_contains($record->category_names ?? '', $selectedCategory);
                })->values();
            }

            if (!empty($search)) {
                $searchLower = strtolower($search);

                $tableRecords = $tableRecords->filter(function ($record) use ($searchLower) {
                    $clientName = strtolower($record->client_name ?? '');
                    $matricNo = strtolower($record->matric_no ?? '');
$programme = strtolower($record->programme ?? '');
$staffNo = strtolower($record->staff_no ?? '');
$ptj = strtolower($record->ptj ?? '');
$itemNames = strtolower($record->item_names ?? '');
$categoryNames = strtolower($record->category_names ?? '');

                   return str_contains($clientName, $searchLower)
    || str_contains($matricNo, $searchLower)
    || str_contains($programme, $searchLower)
    || str_contains($staffNo, $searchLower)
    || str_contains($ptj, $searchLower)
    || str_contains($itemNames, $searchLower)
    || str_contains($categoryNames, $searchLower);
    
                })->values();
            }
        }

        $availableYears = collect();

        if ($this->hasTable('rental_records') && $this->hasTable('appointments') && $this->hasColumn('appointments', 'pickup_date')) {
            $availableYears = $this->completedRentalQuery()
                ->select(DB::raw('extract(year from a.pickup_date) as year'))
                ->whereNotNull('a.pickup_date')
                ->groupBy(DB::raw('extract(year from a.pickup_date)'))
                ->orderByDesc(DB::raw('extract(year from a.pickup_date)'))
                ->pluck('year')
                ->map(function ($year) {
                    return (string) ((int) $year);
                })
                ->values();
        }

        return view('admin.rental-records', compact(
            'adminName',
            'period',
            'periodTitle',
            'dateInputValue',
            'weekInputValue',
            'monthInputValue',
            'yearInputValue',
            'topLimit',
            'selectedCategory',
            'selectedPayment',
            'search',
            'fixedCategories',
            'totalRentalRecords',
            'totalIncome',
            'totalItemsRented',
            'topCategory',
            'completedChart',
            'categoryChart',
            'topItemChart',
            'tableRecords',
            'availableYears'
        ));
    }

    private function archiveRentalRecords(array $ids)
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));

        if (count($ids) === 0) {
            return 0;
        }

        return DB::transaction(function () use ($ids) {
            $appointmentUpdate = [];

            if ($this->hasColumn('appointments', 'hidden_from_rental_record')) {
                $appointmentUpdate['hidden_from_rental_record'] = true;
            }

            if ($this->hasColumn('appointments', 'updated_at')) {
                $appointmentUpdate['updated_at'] = now();
            }

            $updated = 0;

            if (!empty($appointmentUpdate)) {
                $updated = DB::table('appointments')
                    ->whereIn('id', $ids)
                    ->update($appointmentUpdate);
            }

            $rentalUpdate = [];

            if ($this->hasColumn('rental_records', 'hidden_from_rental_record')) {
                $rentalUpdate['hidden_from_rental_record'] = true;
            }

            if ($this->hasColumn('rental_records', 'updated_at')) {
                $rentalUpdate['updated_at'] = now();
            }

            if (!empty($rentalUpdate) && $this->hasTable('rental_records')) {
                DB::table('rental_records')
                    ->whereIn('appointment_id', $ids)
                    ->update($rentalUpdate);
            }

            return $updated;
        });
    }

    private function recalculateItemStock($itemId)
    {
        if (!$this->hasTable('items')) {
            return;
        }

        $item = DB::table('items')
            ->where('id', $itemId)
            ->lockForUpdate()
            ->first();

        if (!$item) {
            return;
        }

        $reservedQuantity = 0;

        if ($this->hasTable('appointment_items') && $this->hasTable('appointments')) {
            $reservedQuery = DB::table('appointment_items')
                ->join('appointments', 'appointments.id', '=', 'appointment_items.appointment_id')
                ->where('appointment_items.item_id', $itemId);

            if ($this->hasColumn('appointments', 'status')) {
                $reservedQuery->whereNotIn(DB::raw("lower(coalesce(appointments.status, ''))"), [
                    'completed',
                    'cancelled',
                ]);
            }

            $reservedQuantity = (int) $reservedQuery->sum('appointment_items.quantity');
        }

        $originalQuantity = $this->hasColumn('items', 'original_quantity')
            ? (int) ($item->original_quantity ?? 0)
            : (int) ($item->quantity ?? 0);

        $newQuantity = max($originalQuantity - $reservedQuantity, 0);

        $update = [];

        if ($this->hasColumn('items', 'quantity')) {
            $update['quantity'] = $newQuantity;
        }

        if ($this->hasColumn('items', 'status') && ($item->status ?? '') !== 'Under Maintenance') {
            $update['status'] = $newQuantity > 0 ? 'Available' : 'Not Available';
        }

        if (!empty($update)) {
            DB::table('items')
                ->where('id', $itemId)
                ->update($update);
        }
    }


    private function selectedIdsFromRequest(Request $request)
    {
        $ids = $request->input('selected_ids', []);

        if (empty($ids)) {
            $ids = $request->input('record_ids', []);
        }

        if (is_string($ids)) {
            $ids = array_filter(explode(',', $ids));
        }

        if (!is_array($ids)) {
            $ids = [];
        }

        return array_values(array_unique(array_filter(array_map('intval', $ids))));
    }

    public function bulkDelete(Request $request)
    {
        $ids = $this->selectedIdsFromRequest($request);

        if (count($ids) === 0) {
            return back()->with('error', 'Sila pilih rekod sewaan yang ingin dipadam.');
        }

        $deleted = $this->archiveRentalRecords($ids);

        return back()->with('success', $deleted . ' rekod sewaan berjaya dihilangkan daripada paparan Rekod Sewaan. Data masih kekal dalam database.');
    }

    public function deleteByYear(Request $request)
    {
        $year = $request->input('delete_year') ?? $request->input('year');

        if (empty($year)) {
            return back()->with('error', 'Sila pilih tahun rekod sewaan yang ingin dipadam.');
        }

        if (!$this->hasTable('rental_records') || !$this->hasTable('appointments')) {
            return back()->with('error', 'Table rekod sewaan tidak lengkap.');
        }

        $idsQuery = DB::table('rental_records as rr')
            ->join('appointments as a', 'a.id', '=', 'rr.appointment_id')
            ->whereYear('a.pickup_date', $year);

        if ($this->hasColumn('appointments', 'status')) {
            $idsQuery->where('a.status', 'Completed');
        }

        $idsQuery = $this->applyRentalRecordVisibility($idsQuery);

        $ids = $idsQuery
            ->pluck('a.id')
            ->filter()
            ->unique()
            ->values()
            ->toArray();

        if (count($ids) === 0) {
            return back()->with('error', 'Tiada rekod sewaan dijumpai untuk tahun ' . $year . '.');
        }

        $deleted = $this->archiveRentalRecords($ids);

        return back()->with('success', $deleted . ' rekod sewaan tahun ' . $year . ' berjaya dihilangkan daripada paparan Rekod Sewaan. Data masih kekal dalam database.');
    }
}
