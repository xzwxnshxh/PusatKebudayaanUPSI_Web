<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AdminAppointmentController extends Controller
{
    private function adminName()
    {
        return session('admin_name', env('ADMIN_NAME', 'Admin'));
    }

    private function findAppointment($id)
    {
        $appointment = DB::table('appointments')
            ->where('id', $id)
            ->first();

        if (!$appointment) {
            abort(404, 'Temu janji tidak dijumpai.');
        }

        return $appointment;
    }

    private function getAppointmentItems($appointmentId)
    {
        if (!Schema::hasTable('appointment_items')) {
            return collect();
        }

        $query = DB::table('appointment_items')
            ->where('appointment_items.appointment_id', $appointmentId);

        if (Schema::hasTable('items')) {
            $query->leftJoin('items', 'items.id', '=', 'appointment_items.item_id');
        }

        if (Schema::hasTable('categories')) {
            $query->leftJoin('categories', 'categories.id', '=', 'items.category_id');
        }

        $selects = [
            'appointment_items.id',
            'appointment_items.appointment_id',
            'appointment_items.item_id',
            'appointment_items.quantity',
        ];

        if (Schema::hasColumn('appointment_items', 'returned_quantity')) {
            $selects[] = 'appointment_items.returned_quantity';
        }

        if (Schema::hasColumn('appointment_items', 'created_at')) {
            $selects[] = 'appointment_items.created_at';
        }

        if (Schema::hasTable('items')) {
            $selects[] = 'items.name as item_name';
            $selects[] = 'items.item_code';
            $selects[] = 'items.quantity as item_stock';
            $selects[] = 'items.status as item_status';
        }

        if (Schema::hasTable('categories')) {
            $selects[] = 'categories.name as category_name';
        }

        return $query
            ->select($selects)
            ->orderBy('appointment_items.id', 'asc')
            ->get();
    }

    private function getRentalRecord($appointmentId)
    {
        if (Schema::hasTable('rental_records')) {
            $record = DB::table('rental_records')
                ->where('appointment_id', $appointmentId)
                ->orderByDesc('id')
                ->first();

            if ($record) {
                return $record;
            }
        }

        $appointment = DB::table('appointments')
            ->where('id', $appointmentId)
            ->first();

        if (!$appointment) {
            return null;
        }

        return (object) [
            'id' => null,
            'appointment_id' => $appointment->id,
            'price' => $appointment->price ?? $appointment->total_price ?? null,
            'total_price' => $appointment->total_price ?? $appointment->price ?? null,
            'payment_status' => $appointment->payment_status ?? null,
            'invoice_url' => $appointment->invoice_url ?? null,
            'invoice_file' => $appointment->invoice_file ?? null,
            'file_url' => $appointment->file_url ?? null,
            'receipt_url' => $appointment->receipt_url ?? null,
            'return_date' => $appointment->return_date ?? null,
            'actual_return_date' => $appointment->actual_return_date ?? null,
            'admin_note' => $appointment->admin_note ?? null,
            'completion_notes' => $appointment->completion_notes ?? null,
            'completed_on' => $appointment->completed_on ?? null,
            'created_at' => $appointment->created_at ?? null,
            'updated_at' => $appointment->updated_at ?? null,
        ];
    }


    private function hasColumn($table, $column)
    {
        return Schema::hasColumn($table, $column);
    }

    private function getCurrentInvoiceFile($appointment, $rentalRecord = null)
    {
        if ($rentalRecord) {
            foreach (['invoice_file', 'invoice_url', 'file_url', 'receipt_url'] as $column) {
                if (isset($rentalRecord->{$column}) && !empty($rentalRecord->{$column})) {
                    return $rentalRecord->{$column};
                }
            }
        }

        foreach (['invoice_file', 'invoice_url', 'file_url', 'receipt_url'] as $column) {
            if (isset($appointment->{$column}) && !empty($appointment->{$column})) {
                return $appointment->{$column};
            }
        }

        return null;
    }

    private function deleteInvoiceFile($invoicePath)
    {
        if (!$invoicePath) {
            return;
        }

        $path = parse_url($invoicePath, PHP_URL_PATH) ?: $invoicePath;
        $path = ltrim($path, '/');

        if (str_starts_with($path, 'storage/')) {
            $path = substr($path, strlen('storage/'));
        }

        if (str_starts_with($path, 'invoices/')) {
            Storage::disk('public')->delete($path);
        }
    }

    private function storeInvoiceFile(Request $request, $oldInvoiceFile = null)
    {
        $invoiceFile = $oldInvoiceFile;

        if ($request->boolean('remove_invoice_file')) {
            $this->deleteInvoiceFile($invoiceFile);
            $invoiceFile = null;
        }

        if ($request->hasFile('invoice_file')) {
            $this->deleteInvoiceFile($invoiceFile);

            $file = $request->file('invoice_file');
            $storedPath = $file->store('invoices', 'public');
            $invoiceFile = Storage::url($storedPath);
        }

        return $invoiceFile;
    }


    private function calculateExpectedReturnDate($pickupDate)
    {
        $date = Carbon::parse($pickupDate)->startOfDay();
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
    }

    private function normalizeAppointmentItemsFromRequest(Request $request)
    {
        $itemIds = $request->input('item_ids', []);
        $quantities = $request->input('quantities', $request->input('item_quantities', []));

        if (!is_array($itemIds)) {
            $itemIds = [];
        }

        if (!is_array($quantities)) {
            $quantities = [];
        }

        $items = [];

        foreach ($itemIds as $index => $itemId) {
            if (empty($itemId)) {
                continue;
            }

            $quantity = (int) ($quantities[$index] ?? 0);

            if ($quantity <= 0) {
                continue;
            }

            if (!isset($items[$itemId])) {
                $items[$itemId] = 0;
            }

            $items[$itemId] += $quantity;
        }

        return $items;
    }


    private function normalizeRemovedItemIdsFromRequest(Request $request)
    {
        $removedItemIds = $request->input('removed_item_ids', []);

        if (!is_array($removedItemIds)) {
            $removedItemIds = [];
        }

        return array_values(array_unique(array_filter(array_map('intval', $removedItemIds))));
    }

    private function setAppointmentUpdateColumn(&$update, $column, $value)
    {
        if (Schema::hasColumn('appointments', $column)) {
            $update[$column] = $value;
        }
    }

    private function getOriginalQuantityForItem($item)
    {
        if (isset($item->original_quantity) && $item->original_quantity !== null) {
            return (int) $item->original_quantity;
        }

        return (int) ($item->quantity ?? 0);
    }

    private function activeAppointmentStatusFilter($query)
    {
        if (Schema::hasColumn('appointments', 'status')) {
            $query->whereNotIn(DB::raw("lower(coalesce(appointments.status, ''))"), [
                'completed',
                'cancelled',
            ]);
        }

        return $query;
    }

    private function getReservedQuantityByOthers($itemId, $appointmentId)
    {
        if (!Schema::hasTable('appointment_items')) {
            return 0;
        }

        $query = DB::table('appointment_items')
            ->join('appointments', 'appointments.id', '=', 'appointment_items.appointment_id')
            ->where('appointment_items.item_id', $itemId)
            ->where('appointment_items.appointment_id', '!=', $appointmentId);

        $query = $this->activeAppointmentStatusFilter($query);

        return (int) $query->sum('appointment_items.quantity');
    }

    private function recalculateItemStock($itemId)
    {
        if (!Schema::hasTable('items') || !Schema::hasTable('appointment_items')) {
            return;
        }

        $item = DB::table('items')
            ->where('id', $itemId)
            ->lockForUpdate()
            ->first();

        if (!$item) {
            return;
        }

        if (($item->status ?? '') === 'Under Maintenance') {
            return;
        }

        $originalQuantity = $this->getOriginalQuantityForItem($item);

        $reservedQuery = DB::table('appointment_items')
            ->join('appointments', 'appointments.id', '=', 'appointment_items.appointment_id')
            ->where('appointment_items.item_id', $itemId);

        $reservedQuery = $this->activeAppointmentStatusFilter($reservedQuery);

        $reservedQuantity = (int) $reservedQuery->sum('appointment_items.quantity');
        $newQuantity = max($originalQuantity - $reservedQuantity, 0);

        $updateData = [
            'quantity' => $newQuantity,
        ];

        if (Schema::hasColumn('items', 'status')) {
            $updateData['status'] = $newQuantity > 0 ? 'Available' : 'Not Available';
        }

        if (Schema::hasColumn('items', 'updated_at')) {
            $updateData['updated_at'] = now();
        }

        DB::table('items')
            ->where('id', $itemId)
            ->update($updateData);
    }

    private function recalculateStocksForAppointment($appointmentId)
    {
        if (!Schema::hasTable('appointment_items')) {
            return;
        }

        $itemIds = DB::table('appointment_items')
            ->where('appointment_id', $appointmentId)
            ->pluck('item_id')
            ->filter()
            ->unique()
            ->values();

        foreach ($itemIds as $itemId) {
            $this->recalculateItemStock($itemId);
        }
    }

    private function updateAppointmentItemsAndStock($appointment, array $newItems, array $removedItemIds = [])
    {
        if (!Schema::hasTable('appointment_items')) {
            return null;
        }

        $oldItemIds = DB::table('appointment_items')
            ->where('appointment_id', $appointment->id)
            ->pluck('item_id')
            ->filter()
            ->map(function ($value) {
                return (int) $value;
            })
            ->toArray();

        $newItems = array_filter($newItems, function ($quantity, $itemId) {
            return (int) $itemId > 0 && (int) $quantity > 0;
        }, ARRAY_FILTER_USE_BOTH);

        if (count($newItems) === 0) {
            return 'Senarai barang tidak boleh kosong. Sila pilih sekurang-kurangnya satu barang.';
        }

        $newItemIds = array_map('intval', array_keys($newItems));
        $removedItemIds = array_map('intval', $removedItemIds);

        $affectedItemIds = array_values(array_unique(array_merge(
            $oldItemIds,
            $newItemIds,
            $removedItemIds
        )));

        foreach ($newItems as $itemId => $quantity) {
            $itemId = (int) $itemId;
            $quantity = (int) $quantity;

            $item = DB::table('items')
                ->where('id', $itemId)
                ->lockForUpdate()
                ->first();

            if (!$item) {
                return 'Barang tidak dijumpai.';
            }

            if (($item->status ?? '') === 'Under Maintenance') {
                return 'Barang "' . ($item->name ?? 'Barang') . '" sedang dalam penyelenggaraan.';
            }

            $originalQuantity = $this->getOriginalQuantityForItem($item);
            $reservedByOtherAppointments = $this->getReservedQuantityByOthers($itemId, $appointment->id);
            $availableForThisAppointment = max($originalQuantity - $reservedByOtherAppointments, 0);

            if ($quantity > $availableForThisAppointment) {
                return 'Stok barang "' . ($item->name ?? 'Barang') . '" tidak mencukupi. Stok boleh digunakan: ' . $availableForThisAppointment . '.';
            }
        }

        DB::table('appointment_items')
            ->where('appointment_id', $appointment->id)
            ->delete();

        foreach ($newItems as $itemId => $quantity) {
            $insertData = [
                'appointment_id' => $appointment->id,
                'item_id' => (int) $itemId,
                'quantity' => (int) $quantity,
            ];

            if (Schema::hasColumn('appointment_items', 'returned_quantity')) {
                $insertData['returned_quantity'] = 0;
            }

            if (Schema::hasColumn('appointment_items', 'created_at')) {
                $insertData['created_at'] = now();
            }

            if (Schema::hasColumn('appointment_items', 'updated_at')) {
                $insertData['updated_at'] = now();
            }

            DB::table('appointment_items')->insert($insertData);
        }

        foreach ($affectedItemIds as $itemId) {
            $this->recalculateItemStock($itemId);
        }

        $appointmentUpdate = [];

        if (Schema::hasColumn('appointments', 'stock_deducted')) {
            $appointmentUpdate['stock_deducted'] = true;
        }

        if (Schema::hasColumn('appointments', 'updated_at')) {
            $appointmentUpdate['updated_at'] = now();
        }

        if (!empty($appointmentUpdate)) {
            DB::table('appointments')
                ->where('id', $appointment->id)
                ->update($appointmentUpdate);
        }

        return null;
    }

    private function updateItemStatus($itemId)
    {
        if (!Schema::hasColumn('items', 'status')) {
            return;
        }

        $item = DB::table('items')
            ->where('id', $itemId)
            ->first();

        if (!$item) {
            return;
        }

        if (($item->status ?? '') === 'Under Maintenance') {
            return;
        }

        $newStatus = ((int) ($item->quantity ?? 0) > 0) ? 'Available' : 'Not Available';

        $updateData = [
            'status' => $newStatus,
        ];

        if (Schema::hasColumn('items', 'updated_at')) {
            $updateData['updated_at'] = now();
        }

        DB::table('items')
            ->where('id', $itemId)
            ->update($updateData);
    }

    private function restoreStockIfNeeded($appointment)
    {
        if (!Schema::hasTable('appointment_items')) {
            return;
        }

        $itemIds = DB::table('appointment_items')
            ->where('appointment_id', $appointment->id)
            ->pluck('item_id')
            ->filter()
            ->unique()
            ->values();

        foreach ($itemIds as $itemId) {
            $this->recalculateItemStock($itemId);
        }

        if (Schema::hasColumn('appointments', 'stock_deducted')) {
            $appointmentUpdate = [
                'stock_deducted' => false,
            ];

            if (Schema::hasColumn('appointments', 'updated_at')) {
                $appointmentUpdate['updated_at'] = now();
            }

            DB::table('appointments')
                ->where('id', $appointment->id)
                ->update($appointmentUpdate);
        }
    }


    public function index(Request $request)
    {
        $search = $request->search ?? '';
        $selectedStatus = $request->status ?? 'all';

        $query = DB::table('appointments');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $driver = DB::connection()->getDriverName();
                $operator = $driver === 'pgsql' ? 'ilike' : 'like';

                if (Schema::hasColumn('appointments', 'client_name')) {
                    $q->orWhere('client_name', $operator, '%' . $search . '%');
                }

                if (Schema::hasColumn('appointments', 'phone_number')) {
                    $q->orWhere('phone_number', $operator, '%' . $search . '%');
                }

                if (Schema::hasColumn('appointments', 'phone')) {
                    $q->orWhere('phone', $operator, '%' . $search . '%');
                }

                if (Schema::hasColumn('appointments', 'matric_no')) {
                    $q->orWhere('matric_no', $operator, '%' . $search . '%');
                }

                if (Schema::hasColumn('appointments', 'no_matrik')) {
                    $q->orWhere('no_matrik', $operator, '%' . $search . '%');
                }

                if (Schema::hasColumn('appointments', 'programme')) {
                    $q->orWhere('programme', $operator, '%' . $search . '%');
                }

                if (Schema::hasColumn('appointments', 'jurusan')) {
                    $q->orWhere('jurusan', $operator, '%' . $search . '%');
                }

                if (Schema::hasColumn('appointments', 'staff_no')) {
                    $q->orWhere('staff_no', $operator, '%' . $search . '%');
                }

                if (Schema::hasColumn('appointments', 'ptj')) {
                    $q->orWhere('ptj', $operator, '%' . $search . '%');
                }
            });
        }

        if ($selectedStatus !== 'all' && Schema::hasColumn('appointments', 'status')) {
            $query->where('status', $selectedStatus);
        }

        if (Schema::hasColumn('appointments', 'pickup_date')) {
            $query->orderBy('pickup_date', 'desc');
        } else {
            $query->orderBy('id', 'desc');
        }

        $appointments = $query->get();

        $appointmentIds = $appointments->pluck('id')->toArray();

        $rentalRecordAppointmentIds = [];

        if (!empty($appointmentIds) && Schema::hasTable('rental_records')) {
            $rentalRecordAppointmentIds = DB::table('rental_records')
                ->whereIn('appointment_id', $appointmentIds)
                ->pluck('appointment_id')
                ->toArray();
        }

        $rentalRecordLookup = array_flip($rentalRecordAppointmentIds);

        foreach ($appointments as $appointment) {
            $appointment->has_rental_record = isset($rentalRecordLookup[$appointment->id]);
        }

        $pendingCount = Schema::hasColumn('appointments', 'status')
            ? DB::table('appointments')->where('status', 'Pending')->count()
            : 0;

        $confirmedCount = Schema::hasColumn('appointments', 'status')
            ? DB::table('appointments')->where('status', 'Confirmed')->count()
            : 0;

        $cancelledCount = Schema::hasColumn('appointments', 'status')
            ? DB::table('appointments')->where('status', 'Cancelled')->count()
            : 0;

        $completedCount = Schema::hasColumn('appointments', 'status')
            ? DB::table('appointments')->where('status', 'Completed')->count()
            : 0;

        $adminName = $this->adminName();

        return view('admin.appointments', compact(
            'appointments',
            'pendingCount',
            'confirmedCount',
            'cancelledCount',
            'completedCount',
            'selectedStatus',
            'search',
            'adminName'
        ));
    }

    public function show($id)
    {
        $appointment = $this->findAppointment($id);
        $appointmentItems = $this->getAppointmentItems($id);
        $rentalRecord = $this->getRentalRecord($id);
        $adminName = $this->adminName();

        return view('admin.appointment-details', compact(
            'appointment',
            'appointmentItems',
            'rentalRecord',
            'adminName'
        ));
    }

    public function confirm(Request $request, $id)
    {
        $appointment = $this->findAppointment($id);

        if (Schema::hasColumn('appointments', 'status')) {
            if (($appointment->status ?? '') === 'Completed') {
                return back()->with('error', 'Temu janji ini telah selesai dan tidak boleh disahkan semula.');
            }

            if (($appointment->status ?? '') === 'Cancelled') {
                return back()->with('error', 'Temu janji yang telah dibatalkan tidak boleh disahkan semula.');
            }
        }

        $request->validate([
            'pickup_date' => 'required|date',
            'appointment_start_time' => 'required',
            'appointment_end_time' => 'required',
            'return_date' => 'nullable|date',
        ]);

        DB::beginTransaction();

        try {
            $appointmentItems = DB::table('appointment_items')
                ->where('appointment_id', $appointment->id)
                ->get();

            foreach ($appointmentItems as $appointmentItem) {
                $item = DB::table('items')
                    ->where('id', $appointmentItem->item_id)
                    ->lockForUpdate()
                    ->first();

                if (!$item) {
                    DB::rollBack();
                    return back()->with('error', 'Barang tidak dijumpai.');
                }

                if (($item->status ?? '') === 'Under Maintenance') {
                    DB::rollBack();
                    return back()->with('error', 'Barang "' . ($item->name ?? 'Barang') . '" sedang dalam penyelenggaraan.');
                }

                $originalQuantity = $this->getOriginalQuantityForItem($item);
                $reservedByOtherAppointments = $this->getReservedQuantityByOthers($appointmentItem->item_id, $appointment->id);
                $availableForThisAppointment = max($originalQuantity - $reservedByOtherAppointments, 0);
                $bookedQuantity = (int) ($appointmentItem->quantity ?? 0);

                if ($bookedQuantity > $availableForThisAppointment) {
                    DB::rollBack();
                    return back()->with('error', 'Stok barang "' . ($item->name ?? 'Barang') . '" tidak mencukupi. Stok boleh digunakan: ' . $availableForThisAppointment . '.');
                }
            }

            $returnDate = $request->return_date ?: $this->calculateExpectedReturnDate($request->pickup_date);

            $appointmentUpdate = [];

            $this->setAppointmentUpdateColumn($appointmentUpdate, 'status', 'Confirmed');
            $this->setAppointmentUpdateColumn($appointmentUpdate, 'pickup_date', $request->pickup_date);
            $this->setAppointmentUpdateColumn($appointmentUpdate, 'appointment_start_time', $request->appointment_start_time);
            $this->setAppointmentUpdateColumn($appointmentUpdate, 'appointment_end_time', $request->appointment_end_time);
            $this->setAppointmentUpdateColumn($appointmentUpdate, 'return_date', $returnDate);
            $this->setAppointmentUpdateColumn($appointmentUpdate, 'appointment_date_confirmed_on', now()->toDateString());
            $this->setAppointmentUpdateColumn($appointmentUpdate, 'appointment_confirmed_on', now());
            $this->setAppointmentUpdateColumn($appointmentUpdate, 'stock_deducted', true);
            $this->setAppointmentUpdateColumn($appointmentUpdate, 'updated_at', now());

            if (!empty($appointmentUpdate)) {
                DB::table('appointments')
                    ->where('id', $appointment->id)
                    ->update($appointmentUpdate);
            }

            foreach ($appointmentItems as $appointmentItem) {
                $this->recalculateItemStock($appointmentItem->item_id);
            }

            DB::commit();

            return redirect('/admin/appointments/' . $appointment->id)->with('success', 'Temu janji berjaya disahkan. Stok telah dikemaskini.');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Ralat berlaku semasa mengesahkan temu janji: ' . $e->getMessage());
        }
    }

    public function cancel($id)
    {
        $appointment = $this->findAppointment($id);

        $rentalRecord = $this->getRentalRecord($id);

        if ($rentalRecord) {
            return back()->with('error', 'Temu janji ini tidak boleh dibatalkan kerana rekod sewaan telah dikemaskini.');
        }

        if (($appointment->status ?? '') === 'Completed') {
            return back()->with('error', 'Temu janji yang telah selesai tidak boleh dibatalkan.');
        }

        DB::beginTransaction();

        try {
            $itemIds = DB::table('appointment_items')
                ->where('appointment_id', $appointment->id)
                ->pluck('item_id')
                ->filter()
                ->unique()
                ->values();

            $appointmentUpdate = [];

            if (Schema::hasColumn('appointments', 'status')) {
                $appointmentUpdate['status'] = 'Cancelled';
            }

            if (Schema::hasColumn('appointments', 'cancelled_at')) {
                $appointmentUpdate['cancelled_at'] = now();
            }

            if (Schema::hasColumn('appointments', 'cancelled_on')) {
                $appointmentUpdate['cancelled_on'] = now();
            }

            if (Schema::hasColumn('appointments', 'cancelled_by')) {
                $appointmentUpdate['cancelled_by'] = 'Admin';
            }

            if (Schema::hasColumn('appointments', 'cancellation_reason')) {
                $appointmentUpdate['cancellation_reason'] = request('cancellation_reason') ?? 'Dibatalkan oleh admin.';
            }

            if (Schema::hasColumn('appointments', 'stock_deducted')) {
                $appointmentUpdate['stock_deducted'] = false;
            }

            if (Schema::hasColumn('appointments', 'updated_at')) {
                $appointmentUpdate['updated_at'] = now();
            }

            if (!empty($appointmentUpdate)) {
                DB::table('appointments')
                    ->where('id', $appointment->id)
                    ->update($appointmentUpdate);
            }

            foreach ($itemIds as $itemId) {
                $this->recalculateItemStock($itemId);
            }

            DB::commit();

            return redirect('/admin/appointments')->with('success', 'Temu janji berjaya dibatalkan dan stok barang telah dikembalikan.');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Ralat berlaku semasa membatalkan temu janji.');
        }
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->appointment_ids ?? [];

        if (empty($ids)) {
            return back()->with('error', 'Sila pilih temu janji yang ingin dipadam.');
        }

        DB::beginTransaction();

        try {
            $affectedItemIds = [];

            foreach ($ids as $id) {
                $appointment = DB::table('appointments')->where('id', $id)->first();

                if (!$appointment) {
                    continue;
                }

                $appointmentItemIds = [];

                if (Schema::hasTable('appointment_items')) {
                    $appointmentItemIds = DB::table('appointment_items')
                        ->where('appointment_id', $id)
                        ->pluck('item_id')
                        ->filter()
                        ->toArray();

                    $affectedItemIds = array_merge($affectedItemIds, $appointmentItemIds);

                    DB::table('appointment_items')
                        ->where('appointment_id', $id)
                        ->delete();
                }

                if (Schema::hasTable('rental_records')) {
                    DB::table('rental_records')
                        ->where('appointment_id', $id)
                        ->delete();
                }

                DB::table('appointments')
                    ->where('id', $id)
                    ->delete();
            }

            foreach (array_unique($affectedItemIds) as $itemId) {
                $this->recalculateItemStock($itemId);
            }

            DB::commit();

            return back()->with('success', 'Temu janji yang dipilih berjaya dipadam. Stok barang telah dikira semula.');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Ralat berlaku semasa memadam temu janji.');
        }
    }

    public function record($id)
    {
        $appointment = $this->findAppointment($id);
        $appointmentItems = $this->getAppointmentItems($id);
        $rentalRecord = $this->getRentalRecord($id);
        $adminName = $this->adminName();

        $allItems = collect();

        if (Schema::hasTable('items')) {
            $currentAppointmentQuantities = DB::table('appointment_items')
                ->where('appointment_id', $appointment->id)
                ->select('item_id', DB::raw('sum(quantity) as total_quantity'))
                ->groupBy('item_id')
                ->pluck('total_quantity', 'item_id');

            $allItems = DB::table('items')
                ->leftJoin('categories', 'categories.id', '=', 'items.category_id')
                ->select(
                    'items.id',
                    'items.name',
                    'items.quantity',
                    'items.status',
                    'items.item_code',
                    'categories.name as category_name'
                )
                ->orderBy('items.name', 'asc')
                ->get()
                ->map(function ($item) use ($currentAppointmentQuantities) {
                    $currentQtyInThisAppointment = (int) ($currentAppointmentQuantities[$item->id] ?? 0);
                    $item->available_for_this_appointment = (int) ($item->quantity ?? 0) + $currentQtyInThisAppointment;
                    return $item;
                });
        }

        return view('admin.appointment-record', compact(
            'appointment',
            'appointmentItems',
            'rentalRecord',
            'allItems',
            'adminName'
        ));
    }

    public function storeRecord(Request $request, $id)
    {
        $appointment = $this->findAppointment($id);
        $submitAction = $request->input('submit_action', 'update_record');

        if ($submitAction === 'upload_invoice') {
            if (!$request->hasFile('invoice_file')) {
                return back()
                    ->withInput()
                    ->with('error', 'Sila pilih fail invois / bukti bayaran terlebih dahulu.');
            }

            $request->validate([
                'invoice_file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            ]);

            DB::beginTransaction();

            try {
                $existingRecord = $this->getRentalRecord($appointment->id);
                $currentInvoiceFile = $this->getCurrentInvoiceFile($appointment, $existingRecord);
                $invoicePath = $this->storeInvoiceFile($request, $currentInvoiceFile);

                if (Schema::hasTable('rental_records') && $existingRecord) {
                    $recordData = [];

                    foreach (['invoice_file', 'invoice_url', 'file_url', 'receipt_url'] as $column) {
                        if (Schema::hasColumn('rental_records', $column)) {
                            $recordData[$column] = $invoicePath;
                        }
                    }

                    if (Schema::hasColumn('rental_records', 'updated_at')) {
                        $recordData['updated_at'] = now();
                    }

                    if (!empty($recordData)) {
                        DB::table('rental_records')
                            ->where('appointment_id', $appointment->id)
                            ->update($recordData);
                    }
                }

                $appointmentUpdate = [];

                foreach (['invoice_file', 'invoice_url', 'file_url', 'receipt_url'] as $column) {
                    if (Schema::hasColumn('appointments', $column)) {
                        $appointmentUpdate[$column] = $invoicePath;
                    }
                }

                if (Schema::hasColumn('appointments', 'updated_at')) {
                    $appointmentUpdate['updated_at'] = now();
                }

                if (!empty($appointmentUpdate)) {
                    DB::table('appointments')
                        ->where('id', $appointment->id)
                        ->update($appointmentUpdate);
                }

                DB::commit();

                return back()->with('success', 'Fail invois / bukti bayaran berjaya dimuat naik.');
            } catch (\Exception $e) {
                DB::rollBack();

                return back()->with('error', 'Ralat berlaku semasa memuat naik fail invois / bukti bayaran: ' . $e->getMessage());
            }
        }

        if ($submitAction === 'delete_invoice') {
            DB::beginTransaction();

            try {
                $existingRecord = $this->getRentalRecord($appointment->id);
                $currentInvoiceFile = $this->getCurrentInvoiceFile($appointment, $existingRecord);

                if (empty($currentInvoiceFile)) {
                    DB::rollBack();
                    return back()->with('error', 'Tiada fail invois / bukti bayaran untuk dipadam.');
                }

                $this->deleteInvoiceFile($currentInvoiceFile);

                if (Schema::hasTable('rental_records') && $existingRecord) {
                    $recordData = [];

                    foreach (['invoice_file', 'invoice_url', 'file_url', 'receipt_url'] as $column) {
                        if (Schema::hasColumn('rental_records', $column)) {
                            $recordData[$column] = null;
                        }
                    }

                    if (Schema::hasColumn('rental_records', 'updated_at')) {
                        $recordData['updated_at'] = now();
                    }

                    if (!empty($recordData)) {
                        DB::table('rental_records')
                            ->where('appointment_id', $appointment->id)
                            ->update($recordData);
                    }
                }

                $appointmentUpdate = [];

                foreach (['invoice_file', 'invoice_url', 'file_url', 'receipt_url'] as $column) {
                    if (Schema::hasColumn('appointments', $column)) {
                        $appointmentUpdate[$column] = null;
                    }
                }

                if (Schema::hasColumn('appointments', 'updated_at')) {
                    $appointmentUpdate['updated_at'] = now();
                }

                if (!empty($appointmentUpdate)) {
                    DB::table('appointments')
                        ->where('id', $appointment->id)
                        ->update($appointmentUpdate);
                }

                DB::commit();

                return back()->with('success', 'Fail invois / bukti bayaran lama berjaya dipadam.');
            } catch (\Exception $e) {
                DB::rollBack();

                return back()->with('error', 'Ralat berlaku semasa memadam fail invois / bukti bayaran: ' . $e->getMessage());
            }
        }

        $request->validate([
            'total_price' => 'required|numeric|min:0',
            'payment_status' => 'required',
            'return_date' => 'required|date',
            'invoice_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'remove_invoice_file' => 'nullable|boolean',
            'item_ids' => 'nullable|array',
            'item_ids.*' => 'nullable|integer',
            'quantities' => 'nullable|array',
            'quantities.*' => 'nullable|integer|min:1',
        ]);

        if (!Schema::hasTable('rental_records')) {
            return back()->with('error', 'Table rental_records tidak wujud.');
        }

        DB::beginTransaction();

        try {
            $existingRecord = $this->getRentalRecord($appointment->id);

            $newItems = $this->normalizeAppointmentItemsFromRequest($request);
            $removedItemIds = $this->normalizeRemovedItemIdsFromRequest($request);
            $hasItemUpdateRequest = $request->has('item_ids') || count($removedItemIds) > 0;

            if ($hasItemUpdateRequest) {
                $itemError = $this->updateAppointmentItemsAndStock($appointment, $newItems, $removedItemIds);

                if ($itemError) {
                    DB::rollBack();
                    return back()->with('error', $itemError)->withInput();
                }

                $appointment = $this->findAppointment($id);
            }

            $currentInvoiceFile = $this->getCurrentInvoiceFile($appointment, $existingRecord);
            $invoicePath = $this->storeInvoiceFile($request, $currentInvoiceFile);

            $recordData = [];

            if (Schema::hasColumn('rental_records', 'appointment_id')) {
                $recordData['appointment_id'] = $appointment->id;
            }

            if (Schema::hasColumn('rental_records', 'total_price')) {
                $recordData['total_price'] = $request->total_price;
            }

            if (Schema::hasColumn('rental_records', 'price')) {
                $recordData['price'] = $request->total_price;
            }

            if (Schema::hasColumn('rental_records', 'amount')) {
                $recordData['amount'] = $request->total_price;
            }

            if (Schema::hasColumn('rental_records', 'payment_status')) {
                $recordData['payment_status'] = $request->payment_status;
            }

            if (Schema::hasColumn('rental_records', 'return_date')) {
                $recordData['return_date'] = $request->return_date;
            }

            foreach (['invoice_file', 'invoice_url', 'file_url', 'receipt_url'] as $column) {
                if (Schema::hasColumn('rental_records', $column)) {
                    $recordData[$column] = $invoicePath;
                }
            }

            if (Schema::hasColumn('rental_records', 'updated_at')) {
                $recordData['updated_at'] = now();
            }

            if ($existingRecord) {
                DB::table('rental_records')
                    ->where('appointment_id', $appointment->id)
                    ->update($recordData);
            } else {
                if (Schema::hasColumn('rental_records', 'created_at')) {
                    $recordData['created_at'] = now();
                }

                DB::table('rental_records')
                    ->insert($recordData);
            }

            $appointmentUpdate = [];

            if (Schema::hasColumn('appointments', 'return_date')) {
                $appointmentUpdate['return_date'] = $request->return_date;
            }

            if (Schema::hasColumn('appointments', 'total_price')) {
                $appointmentUpdate['total_price'] = $request->total_price;
            }

            if (Schema::hasColumn('appointments', 'price')) {
                $appointmentUpdate['price'] = $request->total_price;
            }

            if (Schema::hasColumn('appointments', 'payment_status')) {
                $appointmentUpdate['payment_status'] = $request->payment_status;
            }

            // Ikut flow asal sistem:
            // Confirmed + Update Details/Kemaskini Rekod = masih Confirmed.
            // Status hanya akan jadi Completed selepas admin tekan Mark as Completed.
            $currentStatus = strtolower(trim($appointment->status ?? ''));
            if (Schema::hasColumn('appointments', 'status') && !in_array($currentStatus, ['completed', 'cancelled'])) {
                $appointmentUpdate['status'] = 'Confirmed';
            }

            foreach (['invoice_file', 'invoice_url', 'file_url', 'receipt_url'] as $column) {
                if (Schema::hasColumn('appointments', $column)) {
                    $appointmentUpdate[$column] = $invoicePath;
                }
            }

            if (Schema::hasColumn('appointments', 'has_rental_record')) {
                $appointmentUpdate['has_rental_record'] = true;
            }

            if (Schema::hasColumn('appointments', 'updated_at')) {
                $appointmentUpdate['updated_at'] = now();
            }

            if (!empty($appointmentUpdate)) {
                DB::table('appointments')
                    ->where('id', $appointment->id)
                    ->update($appointmentUpdate);
            }

            DB::commit();

            return redirect('/admin/appointments')
                ->with('success', 'Rekod sewaan berjaya dikemaskini. Stok barang telah dikira semula mengikut senarai terkini.');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Ralat berlaku semasa mengemaskini rekod sewaan: ' . $e->getMessage());
        }
    }

    public function completeForm($id)
    {
        $appointment = $this->findAppointment($id);

        if (($appointment->status ?? '') !== 'Confirmed' && ($appointment->status ?? '') !== 'Completed') {
            return redirect('/admin/appointments')->with('error', 'Hanya temu janji yang telah disahkan boleh dikemaskini sebagai completed.');
        }

        $rentalRecord = $this->getRentalRecord($id);

        if (!$rentalRecord) {
            return redirect('/admin/appointments')->with('error', 'Sila kemaskini rekod sewaan terlebih dahulu sebelum mark as completed.');
        }

        $appointmentItems = $this->getAppointmentItems($id);
        $adminName = $this->adminName();

        return view('admin.appointment-complete', compact(
            'appointment',
            'appointmentItems',
            'rentalRecord',
            'adminName'
        ));
    }

   public function completeUpdate(Request $request, $id)
{
    $appointment = $this->findAppointment($id);

    $request->validate([
        'completed_on' => 'required|date',
        'completion_notes' => 'nullable|string',
    ]);

    $returnedQuantities = $request->input(
        'returned_quantity',
        $request->input('returned_quantities', $request->input('final_quantities', []))
    );

    if (empty($returnedQuantities)) {
        return back()->with('error', 'Sila isi kuantiti pemulangan barang.');
    }

    DB::beginTransaction();

    try {
        $appointmentItems = DB::table('appointment_items')
            ->where('appointment_id', $appointment->id)
            ->get();

        $alreadyCompleted = strtolower($appointment->status ?? '') === 'completed';

        $stockAlreadyReturned = false;

        if (Schema::hasColumn('appointments', 'stock_returned')) {
            $stockAlreadyReturned = !empty($appointment->stock_returned);
        }

        $shouldReturnStock = !$alreadyCompleted && !$stockAlreadyReturned;

        foreach ($appointmentItems as $appointmentItem) {
            $bookedQuantity = (int) ($appointmentItem->quantity ?? 0);

            $inputValue = $returnedQuantities[$appointmentItem->id]
                ?? $returnedQuantities[$appointmentItem->item_id]
                ?? $bookedQuantity;

            $returnedQuantity = (int) $inputValue;

            if ($returnedQuantity < 0) {
                $returnedQuantity = 0;
            }

            if ($returnedQuantity > $bookedQuantity) {
                $returnedQuantity = $bookedQuantity;
            }

            if (Schema::hasColumn('appointment_items', 'returned_quantity')) {
                $appointmentItemUpdate = [
                    'returned_quantity' => $returnedQuantity,
                ];

                if (Schema::hasColumn('appointment_items', 'updated_at')) {
                    $appointmentItemUpdate['updated_at'] = now();
                }

                DB::table('appointment_items')
                    ->where('id', $appointmentItem->id)
                    ->update($appointmentItemUpdate);
            }

            if ($shouldReturnStock) {
                $item = DB::table('items')
                    ->where('id', $appointmentItem->item_id)
                    ->lockForUpdate()
                    ->first();

                if ($item) {
                    $newQuantity = (int) ($item->quantity ?? 0) + $returnedQuantity;

                    $itemUpdate = [
                        'quantity' => $newQuantity,
                    ];

                    if (Schema::hasColumn('items', 'updated_at')) {
                        $itemUpdate['updated_at'] = now();
                    }

                    DB::table('items')
                        ->where('id', $appointmentItem->item_id)
                        ->update($itemUpdate);

                    $this->updateItemStatus($appointmentItem->item_id);
                }
            }
        }

        $appointmentUpdate = [];

        if (Schema::hasColumn('appointments', 'status')) {
            $appointmentUpdate['status'] = 'Completed';
        }

        if (Schema::hasColumn('appointments', 'completed_on')) {
            $appointmentUpdate['completed_on'] = $request->completed_on;
        }

        if (Schema::hasColumn('appointments', 'actual_return_date')) {
            $appointmentUpdate['actual_return_date'] = $request->completed_on;
        }

        if (Schema::hasColumn('appointments', 'returned_on')) {
            $appointmentUpdate['returned_on'] = $request->completed_on;
        }

        if (Schema::hasColumn('appointments', 'completion_notes')) {
            $appointmentUpdate['completion_notes'] = $request->completion_notes;
        }

        if (Schema::hasColumn('appointments', 'admin_note')) {
            $appointmentUpdate['admin_note'] = $request->completion_notes;
        }

        if (Schema::hasColumn('appointments', 'stock_returned')) {
            $appointmentUpdate['stock_returned'] = true;
        }

        if (Schema::hasColumn('appointments', 'updated_at')) {
            $appointmentUpdate['updated_at'] = now();
        }

        if (!empty($appointmentUpdate)) {
            DB::table('appointments')
                ->where('id', $appointment->id)
                ->update($appointmentUpdate);
        }

        /*
            FIX REKOD SEWAAN SAHAJA:
            Selepas admin submit Mark as Completed, rental_records mesti update/insert.
            Ini supaya page Rekod Sewaan, trend, jumlah pendapatan dan table terus baca data Completed.
        */
        if (Schema::hasTable('rental_records') && Schema::hasColumn('rental_records', 'appointment_id')) {
            $latestAppointment = DB::table('appointments')
                ->where('id', $appointment->id)
                ->first();

            $rentalData = [];

            $setRentalColumn = function ($column, $value) use (&$rentalData) {
                if (Schema::hasColumn('rental_records', $column)) {
                    $rentalData[$column] = $value;
                }
            };

            $setRentalColumn('appointment_id', $appointment->id);
            $setRentalColumn('client_name', $latestAppointment->client_name ?? $appointment->client_name ?? null);
            $setRentalColumn('phone', $latestAppointment->phone ?? $latestAppointment->phone_number ?? $appointment->phone ?? $appointment->phone_number ?? null);
            $setRentalColumn('phone_number', $latestAppointment->phone_number ?? $latestAppointment->phone ?? $appointment->phone_number ?? $appointment->phone ?? null);
            $setRentalColumn('client_type', $latestAppointment->client_type ?? $latestAppointment->user_status ?? $appointment->client_type ?? $appointment->user_status ?? null);
            $setRentalColumn('user_status', $latestAppointment->user_status ?? $latestAppointment->client_type ?? $appointment->user_status ?? $appointment->client_type ?? null);
            $setRentalColumn('matric_no', $latestAppointment->matric_no ?? $appointment->matric_no ?? null);
            $setRentalColumn('programme', $latestAppointment->programme ?? $appointment->programme ?? null);
            $setRentalColumn('staff_no', $latestAppointment->staff_no ?? $appointment->staff_no ?? null);
            $setRentalColumn('ptj', $latestAppointment->ptj ?? $appointment->ptj ?? null);
            $setRentalColumn('pickup_date', $latestAppointment->pickup_date ?? $appointment->pickup_date ?? null);
            $setRentalColumn('return_date', $latestAppointment->return_date ?? $appointment->return_date ?? null);
            $setRentalColumn('actual_return_date', $request->completed_on);
            $setRentalColumn('returned_on', $request->completed_on);
            $setRentalColumn('completed_on', $request->completed_on);

            $finalPrice = $latestAppointment->total_price
                ?? $latestAppointment->price
                ?? $appointment->total_price
                ?? $appointment->price
                ?? 0;

            $setRentalColumn('total_price', $finalPrice);
            $setRentalColumn('price', $finalPrice);
            $setRentalColumn('amount', $finalPrice);
            $setRentalColumn('payment_status', $latestAppointment->payment_status ?? $appointment->payment_status ?? null);
            $setRentalColumn('invoice_file', $latestAppointment->invoice_file ?? $appointment->invoice_file ?? null);
            $setRentalColumn('invoice_url', $latestAppointment->invoice_url ?? $appointment->invoice_url ?? null);
            $setRentalColumn('file_url', $latestAppointment->file_url ?? $appointment->file_url ?? null);
            $setRentalColumn('receipt_url', $latestAppointment->receipt_url ?? $appointment->receipt_url ?? null);
            $setRentalColumn('admin_note', $request->completion_notes);
            $setRentalColumn('completion_notes', $request->completion_notes);
            $setRentalColumn('updated_at', now());

            $existingRentalRecord = DB::table('rental_records')
                ->where('appointment_id', $appointment->id)
                ->first();

            if ($existingRentalRecord) {
                DB::table('rental_records')
                    ->where('appointment_id', $appointment->id)
                    ->update($rentalData);
            } else {
                if (Schema::hasColumn('rental_records', 'created_at')) {
                    $rentalData['created_at'] = now();
                }

                DB::table('rental_records')->insert($rentalData);
            }
        }

        DB::commit();

        return redirect('/admin/rental-records')
            ->with('success', 'Temu janji berjaya ditandakan sebagai Completed dan rekod sewaan telah dikemaskini.');
    } catch (\Exception $e) {
        DB::rollBack();

        return back()->with('error', 'Ralat berlaku semasa mark as completed: ' . $e->getMessage());
    }
}

}