<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class AdminAppointmentRecordController extends Controller
{
    private function adminName()
    {
        return session('admin_name', env('ADMIN_NAME', 'Admin'));
    }

    private function hasTable($table)
    {
        return Schema::hasTable($table);
    }

    private function hasColumn($table, $column)
    {
        return Schema::hasColumn($table, $column);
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

    private function dayName($day)
    {
        $days = [
            'Monday' => 'Isnin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Khamis',
            'Friday' => 'Jumaat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Ahad',
        ];

        return $days[$day] ?? $day;
    }

    private function getPeriodData($period, $dateInputValue, $weekInputValue, $monthInputValue, $yearInputValue)
    {
        if ($period == 'daily') {
            $selectedDate = Carbon::parse($dateInputValue);

            return [
                'startDate' => $selectedDate->copy()->startOfDay(),
                'endDate' => $selectedDate->copy()->endOfDay(),
                'periodTitle' => 'Harian (' . $selectedDate->format('d/m/Y') . ' - ' . $this->dayName($selectedDate->format('l')) . ')',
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
            'startDate' => Carbon::create($selectedYear, 1, 1)->startOfYear(),
            'endDate' => Carbon::create($selectedYear, 12, 31)->endOfYear(),
            'periodTitle' => 'Tahunan (' . $selectedYear . ')',
        ];
    }

    private function getRawAppointmentRecords()
    {
        if (!$this->hasTable('appointments')) {
            return collect();
        }

        $query = DB::table('appointments as a');

        if ($this->hasTable('rental_records')) {
            $query->leftJoin('rental_records as rr', 'rr.appointment_id', '=', 'a.id');
        }

        $selectColumns = [
            'a.id',
        ];

        if ($this->hasColumn('appointments', 'hidden_from_appointment_record')) {
            $selectColumns[] = 'a.hidden_from_appointment_record';
        } else {
            $selectColumns[] = DB::raw('false as hidden_from_appointment_record');
        }

        if ($this->hasColumn('appointments', 'status')) {
            $selectColumns[] = 'a.status';
        } else {
            $selectColumns[] = DB::raw("'-' as status");
        }

        if ($this->hasColumn('appointments', 'client_name')) {
            $selectColumns[] = 'a.client_name';
        } else {
            $selectColumns[] = DB::raw("'-' as client_name");
        }

        if ($this->hasColumn('appointments', 'phone_number')) {
            $selectColumns[] = 'a.phone_number';
        } elseif ($this->hasColumn('appointments', 'phone')) {
            $selectColumns[] = 'a.phone as phone_number';
        } else {
            $selectColumns[] = DB::raw("'-' as phone_number");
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
        } elseif ($this->hasColumn('appointments', 'employee_no')) {
            $selectColumns[] = 'a.employee_no as staff_no';
        } else {
            $selectColumns[] = DB::raw("null as staff_no");
        }

        if ($this->hasColumn('appointments', 'ptj')) {
            $selectColumns[] = 'a.ptj';
        } elseif ($this->hasColumn('appointments', 'pusat_tanggungjawab')) {
            $selectColumns[] = 'a.pusat_tanggungjawab as ptj';
        } else {
            $selectColumns[] = DB::raw("null as ptj");
        }

        if ($this->hasColumn('appointments', 'pickup_date')) {
            $selectColumns[] = 'a.pickup_date';
        } else {
            $selectColumns[] = DB::raw("null as pickup_date");
        }

        if ($this->hasColumn('appointments', 'appointment_date_confirmed_on')) {
            $selectColumns[] = 'a.appointment_date_confirmed_on as appointment_confirmed_on';
        } elseif ($this->hasColumn('appointments', 'appointment_confirmed_on')) {
            $selectColumns[] = 'a.appointment_confirmed_on';
        } else {
            $selectColumns[] = DB::raw("null as appointment_confirmed_on");
        }

        if ($this->hasColumn('appointments', 'completed_on')) {
            $selectColumns[] = 'a.completed_on';
        } else {
            $selectColumns[] = DB::raw("null as completed_on");
        }

        if ($this->hasColumn('appointments', 'cancelled_on')) {
            $selectColumns[] = 'a.cancelled_on';
        } elseif ($this->hasColumn('appointments', 'cancelled_at')) {
            $selectColumns[] = 'a.cancelled_at as cancelled_on';
        } else {
            $selectColumns[] = DB::raw("null as cancelled_on");
        }

        if ($this->hasColumn('appointments', 'created_at')) {
            $selectColumns[] = 'a.created_at';
        } else {
            $selectColumns[] = DB::raw("null as created_at");
        }

        if ($this->hasColumn('appointments', 'updated_at')) {
            $selectColumns[] = 'a.updated_at';
        } else {
            $selectColumns[] = DB::raw("null as updated_at");
        }

        if ($this->hasColumn('appointments', 'return_date')) {
            $selectColumns[] = 'a.return_date as appointment_return_date';
        } else {
            $selectColumns[] = DB::raw("null as appointment_return_date");
        }

        if ($this->hasTable('rental_records') && $this->hasColumn('rental_records', 'return_date')) {
            $selectColumns[] = 'rr.return_date as rental_return_date';
        } else {
            $selectColumns[] = DB::raw("null as rental_return_date");
        }

        $query->select($selectColumns);

        if ($this->hasColumn('appointments', 'status')) {
            $query->whereIn('a.status', ['Cancelled', 'Completed']);
        }

        $records = $query->get();

        return $records->map(function ($record) {
            $status = $record->status ?? '-';

            $record->display_return_date = $record->rental_return_date
                ?? $record->appointment_return_date
                ?? null;

            $record->display_record_date = $record->appointment_confirmed_on
                ?? $record->completed_on
                ?? $record->cancelled_on
                ?? $record->updated_at
                ?? $record->pickup_date
                ?? $record->created_at
                ?? null;

            $record->status_key = strtolower($status);

            return $record;
        });
    }

    private function filterByPeriod($records, $startDate, $endDate)
    {
        return $records->filter(function ($record) use ($startDate, $endDate) {
            if (empty($record->display_record_date)) {
                return false;
            }

            try {
                $recordDate = Carbon::parse($record->display_record_date);
                return $recordDate->betweenIncluded($startDate, $endDate);
            } catch (\Exception $e) {
                return false;
            }
        })->values();
    }

    private function buildTrendChart($records, $period, $dateInputValue, $weekInputValue, $monthInputValue, $yearInputValue)
    {
        $labels = [];
        $completed = [];
        $cancelled = [];

        if ($period == 'daily') {
            $selectedDate = Carbon::parse($dateInputValue);

            $labels[] = $selectedDate->format('d/m');

            $completed[] = $records->filter(function ($record) use ($selectedDate) {
                return $record->status_key == 'completed'
                    && !empty($record->display_record_date)
                    && Carbon::parse($record->display_record_date)->isSameDay($selectedDate);
            })->count();

            $cancelled[] = $records->filter(function ($record) use ($selectedDate) {
                return $record->status_key == 'cancelled'
                    && !empty($record->display_record_date)
                    && Carbon::parse($record->display_record_date)->isSameDay($selectedDate);
            })->count();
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
                $labels[] = $label;

                $completed[] = $records->filter(function ($record) use ($date) {
                    return $record->status_key == 'completed'
                        && !empty($record->display_record_date)
                        && Carbon::parse($record->display_record_date)->isSameDay($date);
                })->count();

                $cancelled[] = $records->filter(function ($record) use ($date) {
                    return $record->status_key == 'cancelled'
                        && !empty($record->display_record_date)
                        && Carbon::parse($record->display_record_date)->isSameDay($date);
                })->count();
            }
        }

        elseif ($period == 'monthly') {
            $selectedMonth = Carbon::parse($monthInputValue . '-01');
            $startOfMonth = $selectedMonth->copy()->startOfMonth();
            $endOfMonth = $selectedMonth->copy()->endOfMonth();

            for ($weekNo = 1; $weekNo <= 5; $weekNo++) {
                $weekStart = $startOfMonth->copy()->addWeeks($weekNo - 1);
                $weekEnd = $weekStart->copy()->addDays(6);

                if ($weekEnd->gt($endOfMonth)) {
                    $weekEnd = $endOfMonth->copy();
                }

                $labels[] = 'Minggu ' . $weekNo;

                if ($weekStart->gt($endOfMonth)) {
                    $completed[] = 0;
                    $cancelled[] = 0;
                    continue;
                }

                $completed[] = $records->filter(function ($record) use ($weekStart, $weekEnd) {
                    if ($record->status_key != 'completed' || empty($record->display_record_date)) {
                        return false;
                    }

                    $date = Carbon::parse($record->display_record_date);
                    return $date->betweenIncluded($weekStart, $weekEnd);
                })->count();

                $cancelled[] = $records->filter(function ($record) use ($weekStart, $weekEnd) {
                    if ($record->status_key != 'cancelled' || empty($record->display_record_date)) {
                        return false;
                    }

                    $date = Carbon::parse($record->display_record_date);
                    return $date->betweenIncluded($weekStart, $weekEnd);
                })->count();
            }
        }

        else {
            $selectedYear = (int) $yearInputValue;

            for ($monthNo = 1; $monthNo <= 12; $monthNo++) {
                $labels[] = $this->monthName($monthNo);

                $completed[] = $records->filter(function ($record) use ($selectedYear, $monthNo) {
                    if ($record->status_key != 'completed' || empty($record->display_record_date)) {
                        return false;
                    }

                    $date = Carbon::parse($record->display_record_date);

                    return (int) $date->year == $selectedYear && (int) $date->month == $monthNo;
                })->count();

                $cancelled[] = $records->filter(function ($record) use ($selectedYear, $monthNo) {
                    if ($record->status_key != 'cancelled' || empty($record->display_record_date)) {
                        return false;
                    }

                    $date = Carbon::parse($record->display_record_date);

                    return (int) $date->year == $selectedYear && (int) $date->month == $monthNo;
                })->count();
            }
        }

        return [
            'labels' => $labels,
            'completed' => $completed,
            'cancelled' => $cancelled,
        ];
    }

    public function index(Request $request)
    {
        $adminName = $this->adminName();

        $period = $request->period ?? 'weekly';

        if (!in_array($period, ['daily', 'weekly', 'monthly', 'yearly'])) {
            $period = 'weekly';
        }

        $dateInputValue = $request->date ?? now()->format('Y-m-d');
        $weekInputValue = $request->week ?? now()->format('o-\WW');
        $monthInputValue = $request->month ?? now()->format('Y-m');
        $yearInputValue = $request->year ?? now()->format('Y');

        $search = $request->search ?? '';
        $selectedStatus = $request->status ?? 'all';
        $selectedClientType = $request->client_type ?? 'all';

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

        $allRecords = $this->getRawAppointmentRecords();

        $periodRecords = $this->filterByPeriod($allRecords, $startDate, $endDate);

        $totalRecords = $periodRecords->count();

        $completedCount = $periodRecords->filter(function ($record) {
            return $record->status_key == 'completed';
        })->count();

        $cancelledCount = $periodRecords->filter(function ($record) {
            return $record->status_key == 'cancelled';
        })->count();

        $completedRate = $totalRecords > 0
            ? round(($completedCount / $totalRecords) * 100)
            : 0;

        $cancelledRate = $totalRecords > 0
            ? round(($cancelledCount / $totalRecords) * 100)
            : 0;

        $statusChart = [
            'labels' => ['Completed', 'Cancelled'],
            'data' => [$completedCount, $cancelledCount],
        ];

        $trendChart = $this->buildTrendChart(
            $allRecords,
            $period,
            $dateInputValue,
            $weekInputValue,
            $monthInputValue,
            $yearInputValue
        );

        $tableRecords = $periodRecords->filter(function ($record) {
            return empty($record->hidden_from_appointment_record);
        })->values();

        if ($selectedStatus !== 'all') {
            $tableRecords = $tableRecords->filter(function ($record) use ($selectedStatus) {
                return strtolower($record->status ?? '') == strtolower($selectedStatus);
            })->values();
        }

        if ($selectedClientType !== 'all') {
            $tableRecords = $tableRecords->filter(function ($record) use ($selectedClientType) {
                return strtolower($record->client_type ?? '') == strtolower($selectedClientType);
            })->values();
        }

        if (!empty($search)) {
            $searchLower = strtolower($search);

            $tableRecords = $tableRecords->filter(function ($record) use ($searchLower) {
                $clientName = strtolower($record->client_name ?? '');
                $phone = strtolower($record->phone_number ?? '');
                $matricNo = strtolower($record->matric_no ?? '');
                $programme = strtolower($record->programme ?? '');
                $staffNo = strtolower($record->staff_no ?? '');
                $ptj = strtolower($record->ptj ?? '');

                return str_contains($clientName, $searchLower)
                    || str_contains($phone, $searchLower)
                    || str_contains($matricNo, $searchLower)
                    || str_contains($programme, $searchLower)
                    || str_contains($staffNo, $searchLower)
                    || str_contains($ptj, $searchLower);
            })->values();
        }

        $tableRecords = $tableRecords->sortByDesc(function ($record) {
    return !empty($record->pickup_date)
        ? Carbon::parse($record->pickup_date)->timestamp
        : 0;
})->values();

        $clientTypes = $allRecords
            ->pluck('client_type')
            ->filter()
            ->unique()
            ->values();

        if (!$clientTypes->contains('Staff')) {
            $clientTypes->push('Staff');
        }

        $availableDeleteYears = $tableRecords
            ->map(function ($record) {
                $dateValue = $record->pickup_date
                    ?? $record->appointment_confirmed_on
                    ?? $record->completed_on
                    ?? $record->cancelled_on
                    ?? $record->created_at
                    ?? null;

                if (empty($dateValue)) {
                    return null;
                }

                try {
                    return Carbon::parse($dateValue)->format('Y');
                } catch (\Exception $e) {
                    return null;
                }
            })
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        return view('admin.record-appointments', compact(
            'adminName',
            'period',
            'periodTitle',
            'dateInputValue',
            'weekInputValue',
            'monthInputValue',
            'yearInputValue',
            'search',
            'selectedStatus',
            'selectedClientType',
            'clientTypes',
            'totalRecords',
            'completedCount',
            'cancelledCount',
            'completedRate',
            'cancelledRate',
            'statusChart',
            'trendChart',
            'tableRecords',
            'availableDeleteYears'
        ));
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->appointment_ids ?? $request->record_ids ?? $request->selected_ids ?? [];

        if (!is_array($ids)) {
            $ids = [];
        }

        $ids = array_values(array_filter($ids));

        if (empty($ids)) {
            return back()->with('error', 'Sila pilih sekurang-kurangnya satu rekod temu janji.');
        }

        if (!$this->hasColumn('appointments', 'hidden_from_appointment_record')) {
            return back()->with('error', 'Column hidden_from_appointment_record belum wujud. Sila run SQL yang diberikan dahulu.');
        }

        $count = DB::table('appointments')
            ->whereIn('id', $ids)
            ->whereIn(DB::raw("lower(coalesce(status, ''))"), ['completed', 'cancelled'])
            ->update([
                'hidden_from_appointment_record' => true,
                'updated_at' => now(),
            ]);

        return back()->with('success', $count . ' rekod temu janji telah dipadam daripada paparan Rekod Temu Janji sahaja.');
    }

    public function deleteByYear(Request $request)
    {
        $year = $request->delete_year ?? null;

        if (empty($year)) {
            return back()->with('error', 'Sila pilih tahun rekod temu janji yang ingin dipadam.');
        }

        if (!$this->hasColumn('appointments', 'hidden_from_appointment_record')) {
            return back()->with('error', 'Column hidden_from_appointment_record belum wujud. Sila run SQL yang diberikan dahulu.');
        }

        $records = $this->getRawAppointmentRecords();

        $ids = $records->filter(function ($record) use ($year) {
            $dateValue = $record->pickup_date
                ?? $record->appointment_confirmed_on
                ?? $record->completed_on
                ?? $record->cancelled_on
                ?? $record->created_at
                ?? null;

            if (empty($dateValue)) {
                return false;
            }

            try {
                return Carbon::parse($dateValue)->format('Y') == (string) $year;
            } catch (\Exception $e) {
                return false;
            }
        })->pluck('id')->toArray();

        if (empty($ids)) {
            return back()->with('error', 'Tiada rekod temu janji untuk tahun ' . $year . '.');
        }

        $count = DB::table('appointments')
            ->whereIn('id', $ids)
            ->update([
                'hidden_from_appointment_record' => true,
                'updated_at' => now(),
            ]);

        return back()->with('success', $count . ' rekod temu janji tahun ' . $year . ' telah dipadam daripada paparan Rekod Temu Janji sahaja.');
    }

}