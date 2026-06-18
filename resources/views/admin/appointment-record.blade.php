
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kemaskini Rekod Sewaan</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #eef3fb;
            color: #111827;
            padding: 22px;
        }

        .container {
            max-width: 1120px;
            margin: 0 auto;
        }

        .topbar {
            background: white;
            border-radius: 22px;
            padding: 22px 26px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.08);
            margin-bottom: 22px;
        }

        .topbar h1 {
            margin: 0;
            color: #123f84;
            font-size: 31px;
        }

        .topbar p {
            margin: 7px 0 0;
            color: #64748b;
            font-size: 14px;
        }

        .admin-box {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: bold;
            color: #111827;
        }

        .admin-icon {
            width: 42px;
            height: 42px;
            background: #f1f5f9;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 14px 16px;
            border-radius: 14px;
            margin-bottom: 18px;
            font-weight: bold;
            line-height: 1.5;
            border: 1px solid #fecaca;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 14px 16px;
            border-radius: 14px;
            margin-bottom: 18px;
            font-weight: bold;
            line-height: 1.5;
            border: 1px solid #bbf7d0;
        }



        .alert-info {
            background: #eff6ff;
            color: #123f84;
            padding: 14px 16px;
            border-radius: 14px;
            margin-bottom: 18px;
            font-weight: bold;
            line-height: 1.5;
            border: 1px solid #bfdbfe;
        }

        .card {
            background: white;
            border-radius: 22px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.08);
            border: 1px solid #e5e7eb;
            overflow: hidden;
            margin-bottom: 22px;
        }

        .card-header {
            padding: 18px 24px;
            background: #f8fafc;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header h2 {
            margin: 0;
            color: #123f84;
            font-size: 22px;
        }

        .card-header span {
            color: #64748b;
            font-size: 13px;
            font-weight: bold;
        }

        .card-body {
            padding: 22px 24px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .info-box {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 14px 16px;
        }

        .info-box label {
            display: block;
            color: #64748b;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .info-box div {
            color: #111827;
            font-size: 15px;
            font-weight: bold;
            line-height: 1.35;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .form-row {
            margin-bottom: 16px;
        }

        .form-row label {
            display: block;
            color: #334155;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, select, textarea {
            width: 100%;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            border-radius: 14px;
            padding: 13px 14px;
            font-size: 14px;
            outline: none;
            color: #111827;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #d8aa2b;
            background: white;
        }

        .note-box {
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #cbd5e1;
            border-radius: 16px;
            padding: 13px 15px;
            line-height: 1.5;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 16px;
            text-align: justify;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        th {
            background: #123f84;
            color: white;
            text-align: left;
            padding: 13px 12px;
            font-size: 13px;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
            font-size: 14px;
        }

        .item-row select {
            min-width: 260px;
        }

        .qty-input {
            max-width: 120px;
        }

        .small-btn {
            border: none;
            border-radius: 999px;
            padding: 10px 14px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .add-btn {
            background: #123f84;
            color: white;
            margin-top: 14px;
        }

        .remove-btn {
            background: #fee2e2;
            color: #991b1b;
        }

        .action-row {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 22px;
            flex-wrap: wrap;
        }

        .btn {
            border: none;
            border-radius: 999px;
            padding: 14px 22px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .back-btn {
            background: #e5e7eb;
            color: #111827;
        }

        .save-btn {
            background: #d8aa2b;
            color: #071e3d;
        }

        .invoice-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 10px;
            align-items: center;
        }

        .invoice-current {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #123f84;
            border-radius: 14px;
            padding: 11px 13px;
            font-weight: bold;
            margin-top: 10px;
            line-height: 1.4;
        }

        .invoice-current a {
            color: #123f84;
            font-weight: bold;
        }

        .delete-file-btn {
            background: #fee2e2;
            color: #991b1b;
        }

        .upload-file-btn {
            background: #123f84;
            color: white;
        }

        .clear-file-btn {
            background: #e5e7eb;
            color: #111827;
        }

        .file-delete-notice {
            display: none;
            background: #fff7dd;
            color: #78350f;
            border: 1px solid #fde68a;
            border-radius: 14px;
            padding: 10px 12px;
            font-weight: bold;
            margin-top: 10px;
        }

        @media (max-width: 760px) {
            body { padding: 14px; }
            .topbar { flex-direction: column; align-items: flex-start; gap: 14px; }
            .info-grid, .form-grid { grid-template-columns: 1fr; }
            .action-row { flex-direction: column; }
            .btn { width: 100%; text-align: center; }
        }
    </style>
</head>

<body>
@php
    $phone = $appointment->phone_number ?? $appointment->phone ?? '-';

    $pickupDate = !empty($appointment->pickup_date)
        ? \Carbon\Carbon::parse($appointment->pickup_date)->format('d/m/Y')
        : '-';

    $pickupDateInput = !empty($appointment->pickup_date)
        ? \Carbon\Carbon::parse($appointment->pickup_date)->format('Y-m-d')
        : date('Y-m-d');

    $returnDateInput = old(
        'return_date',
        !empty($appointment->return_date)
            ? \Carbon\Carbon::parse($appointment->return_date)->format('Y-m-d')
            : date('Y-m-d')
    );

    $startTime = !empty($appointment->appointment_start_time)
        ? \Carbon\Carbon::parse($appointment->appointment_start_time)->format('h:i A')
        : '-';

    $endTime = !empty($appointment->appointment_end_time)
        ? \Carbon\Carbon::parse($appointment->appointment_end_time)->format('h:i A')
        : '-';

    $timeDisplay = ($startTime === '-' && $endTime === '-') ? '-' : $startTime . ' - ' . $endTime;

    $oldItemIds = old('item_ids');
    $oldQuantities = old('quantities');

    $currentInvoiceFile = $rentalRecord->invoice_file
        ?? $rentalRecord->invoice_url
        ?? $rentalRecord->file_url
        ?? $rentalRecord->receipt_url
        ?? $appointment->invoice_file
        ?? $appointment->invoice_url
        ?? $appointment->file_url
        ?? $appointment->receipt_url
        ?? null;

    $currentInvoiceUrl = '';

    if (!empty($currentInvoiceFile)) {
        if (str_starts_with((string) $currentInvoiceFile, 'http://') || str_starts_with((string) $currentInvoiceFile, 'https://')) {
            $currentInvoiceUrl = $currentInvoiceFile;
        } else {
            $currentInvoicePath = ltrim(str_replace('\\', '/', parse_url($currentInvoiceFile, PHP_URL_PATH) ?: $currentInvoiceFile), '/');

            foreach (['storage/app/public/invoices/', 'storage/invoices/', 'public/invoices/', 'invoices/', 'uploads/invoices/'] as $prefix) {
                if (str_starts_with($currentInvoicePath, $prefix)) {
                    $currentInvoicePath = substr($currentInvoicePath, strlen($prefix));
                    break;
                }
            }

            $currentInvoiceUrl = route('invoices.public', basename($currentInvoicePath));
        }
    }
@endphp

<div class="container">

    <div class="topbar">
        <div>
            <h1>Kemaskini Rekod Sewaan</h1>
            <p>Kemaskini bayaran, invois, jangkaan tarikh pemulangan serta barang yang disewa.</p>
        </div>

        <div class="admin-box">
            <span>{{ strtoupper($adminName ?? 'Admin') }}</span>
            <div class="admin-icon">👨‍💼</div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            Sila semak maklumat berikut:
            <ul style="margin-bottom:0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h2>Maklumat Temu Janji</h2>
            <span>Appointment Information</span>
        </div>

        <div class="card-body">
            <div class="info-grid">
                <div class="info-box">
                    <label>Nama Pelanggan</label>
                    <div>{{ $appointment->client_name ?? '-' }}</div>
                </div>

                <div class="info-box">
                    <label>Nombor Telefon</label>
                    <div>{{ $phone }}</div>
                </div>

                <div class="info-box">
                    <label>Tarikh Temu Janji / Ambil Barang</label>
                    <div>{{ $pickupDate }}</div>
                </div>

                <div class="info-box">
                    <label>Masa Temu Janji</label>
                    <div>{{ $timeDisplay }}</div>
                </div>
            </div>
        </div>
    </div>

    <form id="recordForm" action="/admin/appointments/{{ $appointment->id }}/record" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="submit_action" id="submitActionInput" value="update_record">

        <div class="card">
            <div class="card-header">
                <h2>Rekod Sewaan dan Bayaran</h2>
                <span>Rental Record & Payment</span>
            </div>

            <div class="card-body">
                <div class="form-grid">
                    <div class="form-row">
                        <label>Jumlah Bayaran (RM)</label>
                        <input
                            type="number"
                            name="total_price"
                            min="0"
                            step="0.01"
                            value="{{ old('total_price', $rentalRecord->total_price ?? $appointment->total_price ?? $appointment->price ?? 0) }}"
                            required
                        >
                    </div>

                    <div class="form-row">
                        <label>Status Bayaran</label>
                        <select name="payment_status" required>
                            @php
                                $paymentStatus = old('payment_status', $rentalRecord->payment_status ?? $appointment->payment_status ?? 'UNPAID');
                            @endphp
                            <option value="UNPAID" {{ $paymentStatus == 'UNPAID' ? 'selected' : '' }}>UNPAID</option>
                            <option value="PAID" {{ $paymentStatus == 'PAID' ? 'selected' : '' }}>PAID</option>
                        </select>
                    </div>

                    <div class="form-row">
                        <label>Jangkaan Tarikh Pemulangan Barang</label>
                        <input type="date" name="return_date" value="{{ $returnDateInput }}" required>
                    </div>

                    <div class="form-row">
                        <label>File Invois / Bukti Bayaran</label>

                        @if(!empty($currentInvoiceFile))
                            <div class="invoice-current" id="currentInvoiceBox">
                                Fail invois semasa telah dimuat naik.
                                <br>
                                <a href="{{ $currentInvoiceUrl }}" target="_blank">Lihat Invois / Bukti</a>
                            </div>
                        @else
                            <div class="invoice-current" id="currentInvoiceBox">
                                Tiada fail invois / bukti bayaran dimuat naik.
                            </div>
                        @endif

                        <input id="invoiceFileInput" type="file" name="invoice_file" accept=".jpg,.jpeg,.png,.pdf">
                        <input id="removeInvoiceFileInput" type="hidden" name="remove_invoice_file" value="0">

                        <div class="invoice-actions">
                            <button
                                type="button"
                                class="small-btn upload-file-btn"
                                onclick="submitInvoiceUpload()"
                            >
                                Muat Naik
                            </button>

                            <button
                                type="button"
                                class="small-btn clear-file-btn"
                                onclick="clearSelectedInvoiceFile()"
                            >
                                Buang Pilihan
                            </button>

                            @if(!empty($currentInvoiceFile))
                                <button
                                    type="button"
                                    class="small-btn delete-file-btn"
                                    onclick="submitInvoiceDelete()"
                                >
                                    Padam Fail
                                </button>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="note-box">
                    Nota: Tarikh ini ialah jangkaan tarikh pemulangan barang. Tarikh pemulangan sebenar hanya akan diisi apabila admin menekan Mark as Completed.
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2>Senarai Barang Disewa</h2>
                <span>Item & Quantity</span>
            </div>

            <div class="card-body">
                <div class="note-box">
                    Jika pelanggan menambah barang atau mengubah kuantiti, kemaskini di sini. Sistem akan memulangkan stok lama dahulu, kemudian menolak stok baharu mengikut senarai terkini.
                </div>

                <div id="deleteNotice" class="alert-info" style="display:none;">
                    Item telah dipadam daripada senarai. Tekan <b>KEMASKINI REKOD</b> untuk simpan perubahan dan sistem akan mengembalikan stok item yang dipadam.
                </div>

                <div id="removedItemInputs"></div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Kuantiti Disewa</th>
                                <th>Stok Sedia Ada</th>
                                <th>Status</th>
                                <th>Tindakan</th>
                            </tr>
                        </thead>

                        <tbody id="itemRows">
                            @if(is_array($oldItemIds))
                                @foreach($oldItemIds as $index => $oldItemId)
                                    <tr class="item-row" data-current-item-id="{{ $oldItemId }}">
                                        <td>
                                            <select name="item_ids[]" required onchange="updateItemInfo(this)">
                                                <option value="">Pilih item</option>
                                                @foreach($allItems as $item)
                                                    <option
                                                        value="{{ $item->id }}"
                                                        data-stock="{{ $item->available_for_this_appointment ?? $item->quantity ?? 0 }}"
                                                        data-status="{{ $item->status ?? '-' }}"
                                                        {{ (string) $oldItemId === (string) $item->id ? 'selected' : '' }}
                                                    >
                                                        {{ $item->item_code ? $item->item_code . ' - ' : '' }}{{ $item->name }}
                                                        ({{ $item->category_name ?? '-' }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <input class="qty-input" type="number" name="quantities[]" min="1" value="{{ $oldQuantities[$index] ?? 1 }}" required>
                                        </td>
                                        <td class="stock-cell">-</td>
                                        <td class="status-cell">-</td>
                                        <td><button type="button" class="small-btn remove-btn" onclick="removeItemRow(this)">Padam</button></td>
                                    </tr>
                                @endforeach
                            @elseif($appointmentItems->count() > 0)
                                @foreach($appointmentItems as $appointmentItem)
                                    <tr class="item-row" data-current-item-id="{{ $appointmentItem->item_id ?? '' }}">
                                        <td>
                                            <select name="item_ids[]" required onchange="updateItemInfo(this)">
                                                <option value="">Pilih item</option>
                                                @foreach($allItems as $item)
                                                    <option
                                                        value="{{ $item->id }}"
                                                        data-stock="{{ $item->available_for_this_appointment ?? $item->quantity ?? 0 }}"
                                                        data-status="{{ $item->status ?? '-' }}"
                                                        {{ (string) ($appointmentItem->item_id ?? '') === (string) $item->id ? 'selected' : '' }}
                                                    >
                                                        {{ $item->item_code ? $item->item_code . ' - ' : '' }}{{ $item->name }}
                                                        ({{ $item->category_name ?? '-' }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <input class="qty-input" type="number" name="quantities[]" min="1" value="{{ $appointmentItem->quantity ?? 1 }}" required>
                                        </td>
                                        <td class="stock-cell">-</td>
                                        <td class="status-cell">-</td>
                                        <td><button type="button" class="small-btn remove-btn" onclick="removeItemRow(this)">Padam</button></td>
                                    </tr>
                                @endforeach
                            @else
                                <tr class="item-row">
                                    <td>
                                        <select name="item_ids[]" required onchange="updateItemInfo(this)">
                                            <option value="">Pilih item</option>
                                            @foreach($allItems as $item)
                                                <option
                                                    value="{{ $item->id }}"
                                                    data-stock="{{ $item->available_for_this_appointment ?? $item->quantity ?? 0 }}"
                                                    data-status="{{ $item->status ?? '-' }}"
                                                >
                                                    {{ $item->item_code ? $item->item_code . ' - ' : '' }}{{ $item->name }}
                                                    ({{ $item->category_name ?? '-' }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input class="qty-input" type="number" name="quantities[]" min="1" value="1" required>
                                    </td>
                                    <td class="stock-cell">-</td>
                                    <td class="status-cell">-</td>
                                    <td><button type="button" class="small-btn remove-btn" onclick="removeItemRow(this)">Padam</button></td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <button type="button" class="small-btn add-btn" onclick="addItemRow()">+ Tambah Item</button>
            </div>
        </div>

        <div class="action-row">
            <a href="/admin/appointments/{{ $appointment->id }}?refresh={{ time() }}" class="btn back-btn">Back</a>

            <button type="button" class="btn save-btn" onclick="submitRecordUpdate()">
                KEMASKINI REKOD
            </button>
        </div>
    </form>
</div>

<template id="itemRowTemplate">
    <tr class="item-row">
        <td>
            <select name="item_ids[]" required onchange="updateItemInfo(this)">
                <option value="">Pilih item</option>
                @foreach($allItems as $item)
                    <option
                        value="{{ $item->id }}"
                        data-stock="{{ $item->available_for_this_appointment ?? $item->quantity ?? 0 }}"
                        data-status="{{ $item->status ?? '-' }}"
                    >
                        {{ $item->item_code ? $item->item_code . ' - ' : '' }}{{ $item->name }}
                        ({{ $item->category_name ?? '-' }})
                    </option>
                @endforeach
            </select>
        </td>
        <td>
            <input class="qty-input" type="number" name="quantities[]" min="1" value="1" required>
        </td>
        <td class="stock-cell">-</td>
        <td class="status-cell">-</td>
        <td><button type="button" class="small-btn remove-btn" onclick="removeItemRow(this)">Padam</button></td>
    </tr>
</template>

@if(session('success'))
<script>
    window.addEventListener('DOMContentLoaded', function () {
        alert(@json(session('success')));
    });
</script>
@endif

@if(session('error'))
<script>
    window.addEventListener('DOMContentLoaded', function () {
        alert(@json(session('error')));
    });
</script>
@endif

@if($errors->any())
<script>
    window.addEventListener('DOMContentLoaded', function () {
        alert(@json($errors->first()));
    });
</script>
@endif

<script>
    function updateItemInfo(select) {
        const selected = select.options[select.selectedIndex];
        const row = select.closest('tr');

        row.querySelector('.stock-cell').textContent = selected.dataset.stock || '-';
        row.querySelector('.status-cell').textContent = selected.dataset.status || '-';
    }

    function refreshAllRows() {
        document.querySelectorAll('select[name="item_ids[]"]').forEach((select) => {
            updateItemInfo(select);
        });
    }

    let hasDeletedItemRow = false;

    function addItemRow() {
        const template = document.getElementById('itemRowTemplate');
        const clone = template.content.cloneNode(true);

        document.getElementById('itemRows').appendChild(clone);
        refreshAllRows();
    }

    function removeItemRow(button) {
        const rows = document.querySelectorAll('#itemRows tr');

        if (rows.length <= 1) {
            alert('Sekurang-kurangnya satu item perlu ada.');
            return;
        }

        const row = button.closest('tr');
        const selectedItem = row.querySelector('select[name="item_ids[]"]');
        const itemName = selectedItem && selectedItem.options[selectedItem.selectedIndex]
            ? selectedItem.options[selectedItem.selectedIndex].text.trim()
            : 'item ini';

        const confirmDelete = confirm('Padam ' + itemName + ' daripada senarai?\n\nStok akan dikembalikan selepas anda tekan KEMASKINI REKOD.');

        if (!confirmDelete) {
            return;
        }

        const currentItemId = row.dataset.currentItemId || '';

        if (currentItemId) {
            const removedBox = document.getElementById('removedItemInputs');

            if (removedBox) {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'removed_item_ids[]';
                hiddenInput.value = currentItemId;
                removedBox.appendChild(hiddenInput);
            }
        }

        row.remove();
        hasDeletedItemRow = true;

        const notice = document.getElementById('deleteNotice');
        if (notice) {
            notice.style.display = 'block';
        }

        alert('Item telah dipadam daripada senarai. Tekan KEMASKINI REKOD untuk simpan perubahan dan kembalikan stok.');
    }


    function setSubmitAction(action) {
        const actionInput = document.getElementById('submitActionInput');

        if (actionInput) {
            actionInput.value = action;
        }
    }

    function submitRecordForm(action) {
        const form = document.getElementById('recordForm');

        if (!form) {
            return;
        }

        setSubmitAction(action);

        if (action === 'upload_invoice' || action === 'delete_invoice') {
            form.setAttribute('novalidate', 'novalidate');
            form.submit();
            return;
        }

        form.removeAttribute('novalidate');
        form.requestSubmit();
    }

    function submitInvoiceUpload() {
        const fileInput = document.getElementById('invoiceFileInput');

        if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
            alert('Sila pilih fail invois / bukti bayaran terlebih dahulu.');
            return;
        }

        submitRecordForm('upload_invoice');
    }

    function submitInvoiceDelete() {
        const confirmDelete = confirm('Padam fail invois / bukti bayaran lama?');

        if (!confirmDelete) {
            return;
        }

        submitRecordForm('delete_invoice');
    }

    function submitRecordUpdate() {
        submitRecordForm('update_record');
    }

    const recordForm = document.getElementById('recordForm');
    if (recordForm) {
        recordForm.addEventListener('submit', function (event) {
            const actionInput = document.getElementById('submitActionInput');
            const action = actionInput ? actionInput.value : 'update_record';

            if (action === 'upload_invoice' || action === 'delete_invoice') {
                return;
            }

            const rows = document.querySelectorAll('#itemRows tr');

            if (rows.length <= 0) {
                event.preventDefault();
                alert('Sekurang-kurangnya satu item perlu ada.');
                return;
            }

            if (hasDeletedItemRow) {
                const proceed = confirm('Anda telah memadam item daripada senarai. Sistem akan mengira semula stok selepas rekod dikemaskini. Teruskan?');

                if (!proceed) {
                    event.preventDefault();
                }
            }
        });
    }

    function clearSelectedInvoiceFile() {
        const fileInput = document.getElementById('invoiceFileInput');

        if (fileInput) {
            fileInput.value = '';
        }

        alert('Pilihan fail telah dibuang. Tiada fail dimuat naik.');
    }

    function markInvoiceFileForDelete() {
        const confirmDelete = confirm('Padam fail invois / bukti bayaran lama?');

        if (!confirmDelete) {
            return;
        }

        const removeInput = document.getElementById('removeInvoiceFileInput');
        const notice = document.getElementById('fileDeleteNotice');
        const currentBox = document.getElementById('currentInvoiceBox');

        if (removeInput) {
            removeInput.value = '1';
        }

        if (notice) {
            notice.style.display = 'block';
        }

        if (currentBox) {
            currentBox.innerHTML = 'Fail lama akan dipadam selepas rekod disimpan.';
        }
    }

    refreshAllRows();
</script>

</body>
</html>
