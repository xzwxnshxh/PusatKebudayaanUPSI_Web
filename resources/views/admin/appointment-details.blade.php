<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Butiran Temu Janji</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #eef3fb;
            color: #111827;
            padding: 18px;
        }

        .container {
            max-width: 1080px;
            margin: 0 auto;
        }

        .topbar {
            background: white;
            border-radius: 18px;
            padding: 18px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.07);
            margin-bottom: 18px;
        }

        .topbar h1 {
            margin: 0;
            color: #123f84;
            font-size: 28px;
            line-height: 1.2;
        }

        .topbar p {
            margin: 6px 0 0;
            color: #64748b;
            font-size: 14px;
        }

        .admin-box {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: bold;
            color: #111827;
            text-decoration: none;
        }

        .admin-icon {
            width: 40px;
            height: 40px;
            background: #f1f5f9;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 13px 15px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-weight: bold;
            font-size: 14px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 13px 15px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-weight: bold;
            font-size: 14px;
        }

        .card {
            background: white;
            border-radius: 18px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.07);
            border: 1px solid #e5e7eb;
            overflow: hidden;
            margin-bottom: 18px;
        }

        .card-header {
            background: #f8fafc;
            padding: 14px 20px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .card-header h2 {
            margin: 0;
            color: #123f84;
            font-size: 22px;
        }

        .card-header span {
            color: #64748b;
            font-weight: bold;
            font-size: 12px;
        }

        .card-body {
            padding: 18px 20px;
        }

        /* Bahagian ini khas untuk besarkan table barang sahaja */
        .item-card .card-body {
            padding-bottom: 20px;
        }

        .item-card .table-wrapper {
            min-height: 155px;
            margin-bottom: 14px;
        }

        .item-card table th {
            padding: 16px 13px;
        }

        .item-card table td {
            padding: 24px 13px;
            height: 76px;
        }

        .item-card .purpose-box,
        .item-card .admin-note-box {
            min-height: auto;
            padding: 14px 16px;
            margin-top: 14px;
        }

        .status-section {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .status-label {
            font-size: 18px;
            font-weight: 900;
            color: #0f172a;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 120px;
            height: 42px;
            padding: 0 20px;
            border-radius: 999px;
            font-size: 15px;
            font-weight: 900;
            letter-spacing: 0.4px;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-confirmed {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-completed {
            background: #dcfce7;
            color: #166534;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px 28px;
        }

        .info-box label {
            display: block;
            color: #64748b;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 6px;
        }

        .info-box div {
            color: #0f172a;
            font-size: 15px;
            font-weight: 800;
            line-height: 1.4;
        }

        .purpose-box,
        .admin-note-box {
            margin-top: 16px;
            background: #f8fafc;
            border: 1px solid #dbe3ef;
            border-radius: 14px;
            padding: 14px 16px;
        }

        .purpose-box label,
        .admin-note-box label {
            display: block;
            color: #64748b;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 7px;
        }

        .purpose-box div,
        .admin-note-box div {
            color: #334155;
            font-size: 13px;
            font-weight: normal;
            line-height: 1.5;
            white-space: pre-line;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: 14px;
        }

        table {
            width: 100%;
            min-width: 760px;
            border-collapse: collapse;
        }

        th {
            background: #123f84;
            color: white;
            padding: 12px 13px;
            text-align: left;
            font-size: 13px;
            white-space: nowrap;
        }

        td {
            padding: 11px 13px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 13px;
            color: #334155;
            vertical-align: middle;
            line-height: 1.35;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 230px 1fr;
            gap: 18px 24px;
            align-items: center;
        }

        .form-label {
            font-weight: 800;
            font-size: 15px;
            color: #0f172a;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 13px;
            font-size: 14px;
            background: white;
            outline: none;
        }

        input:focus {
            border-color: #123f84;
            box-shadow: 0 0 0 3px rgba(18, 63, 132, 0.12);
        }

        .time-row {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .help-text {
            color: #64748b;
            font-size: 13px;
            margin-top: 8px;
            line-height: 1.45;
        }

        .button-row {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 22px;
        }

        .btn {
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 13px 20px;
            border-radius: 13px;
            font-weight: 800;
            font-size: 14px;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .confirm-btn {
            background: #16a34a;
            color: white;
        }

        .cancel-btn {
            background: #dc2626;
            color: white;
        }

        .record-btn {
            background: #f59e0b;
            color: white;
        }

        .back-btn {
            background: #e5e7eb;
            color: #111827;
            padding: 15px 34px;
            border-radius: 15px;
            font-size: 15px;
        }

        .bottom-action {
            display: flex;
            justify-content: flex-end;
            margin: 22px 0 10px;
        }

        .note-box {
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            color: #475569;
            padding: 14px 16px;
            border-radius: 13px;
            line-height: 1.5;
            font-weight: 700;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .record-success-box {
            background: #dcfce7;
            border: 1px solid #86efac;
            color: #166534;
            padding: 14px 16px;
            border-radius: 13px;
            font-weight: bold;
            line-height: 1.5;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .record-warning-box {
            background: #fef3c7;
            border: 1px solid #fcd34d;
            color: #92400e;
            padding: 14px 16px;
            border-radius: 13px;
            font-weight: bold;
            line-height: 1.5;
            font-size: 14px;
        }

        .record-info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .record-info-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 15px;
            border-radius: 14px;
        }

        .record-info-box label {
            display: block;
            color: #64748b;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .record-info-box div {
            font-size: 14px;
            font-weight: bold;
            color: #0f172a;
            line-height: 1.4;
        }

        .paid-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 70px;
            height: 30px;
            background: #dcfce7;
            color: #166534;
            padding: 0 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
        }

        .unpaid-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 70px;
            height: 30px;
            background: #fee2e2;
            color: #991b1b;
            padding: 0 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
        }

        .invoice-proof-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #475569;
            color: white;
            text-decoration: none;
            padding: 9px 12px;
            border-radius: 10px;
            font-weight: bold;
            font-size: 13px;
        }

        .disabled-message {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #475569;
            padding: 14px 16px;
            border-radius: 13px;
            line-height: 1.5;
            font-weight: 700;
            font-size: 14px;
        }

        @media(max-width: 900px) {
            body {
                padding: 14px;
            }

            .topbar,
            .card-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .info-grid,
            .record-info-grid,
            .form-grid {
                grid-template-columns: 1fr;
            }

            .time-row {
                grid-template-columns: 1fr;
            }

            .button-row,
            .bottom-action {
                flex-direction: column;
                align-items: stretch;
            }

            .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

@php
    $status = $appointment->status ?? 'Pending';

    $statusClass = 'status-pending';
    $statusText = 'PENDING';

    if ($status === 'Confirmed') {
        $statusClass = 'status-confirmed';
        $statusText = 'CONFIRMED';
    } elseif ($status === 'Cancelled') {
        $statusClass = 'status-cancelled';
        $statusText = 'CANCELLED';
    } elseif ($status === 'Completed') {
        $statusClass = 'status-completed';
        $statusText = 'COMPLETED';
    }

    $phone = $appointment->phone_number ?? $appointment->phone ?? '-';

    $appointmentDate = $appointment->pickup_date
        ? \Carbon\Carbon::parse($appointment->pickup_date)->format('d/m/Y')
        : '-';

    $createdDate = $appointment->created_at
        ? \Carbon\Carbon::parse($appointment->created_at)->format('d/m/Y')
        : '-';

    $confirmedRaw = $appointment->appointment_date_confirmed_on
        ?? $appointment->appointment_confirmed_on
        ?? null;

    $confirmedDate = $confirmedRaw
        ? \Carbon\Carbon::parse($confirmedRaw)->format('d/m/Y')
        : '-';

    $pickupDateInput = $appointment->pickup_date
        ? \Carbon\Carbon::parse($appointment->pickup_date)->format('Y-m-d')
        : now()->format('Y-m-d');

    $expectedReturnDateInput = $appointment->return_date
        ? \Carbon\Carbon::parse($appointment->return_date)->format('Y-m-d')
        : '';

    $startTimeInput = $appointment->appointment_start_time
        ? \Carbon\Carbon::parse($appointment->appointment_start_time)->format('H:i')
        : '';

    $endTimeInput = $appointment->appointment_end_time
        ? \Carbon\Carbon::parse($appointment->appointment_end_time)->format('H:i')
        : '';

    $startTimeDisplay = $appointment->appointment_start_time
        ? \Carbon\Carbon::parse($appointment->appointment_start_time)->format('h:i A')
        : '-';

    $endTimeDisplay = $appointment->appointment_end_time
        ? \Carbon\Carbon::parse($appointment->appointment_end_time)->format('h:i A')
        : '-';

    $timeDisplay = ($startTimeDisplay === '-' && $endTimeDisplay === '-')
        ? '- - -'
        : $startTimeDisplay . ' - ' . $endTimeDisplay;

    $purpose = $appointment->purpose ?? $appointment->notes ?? '-';

    /*
        Fix No. Pekerja dan PTJ sahaja:
        - Data jadual sudah muncul, jadi data memang ada dalam appointments.
        - Detail sebelum ini tidak muncul kerana "Staf" tidak dikesan oleh syarat lama yang hanya baca "staff".
        - Empty string juga tidak akan block fallback kepada alias lain.
    */
    $firstFilledDetail = function (...$values) {
        foreach ($values as $value) {
            $value = trim((string) ($value ?? ''));

            if ($value !== '' && strtolower($value) !== 'null' && $value !== '-') {
                return $value;
            }
        }

        return '-';
    };

    $clientTypeLower = strtolower(trim((string) ($appointment->client_type ?? $appointment->user_status ?? $appointment->user_type ?? '')));
    $isStudent = in_array($clientTypeLower, ['pelajar', 'student'], true);
    $isStaff = in_array($clientTypeLower, ['staf', 'staff'], true);

    $matricNo = $firstFilledDetail(
        $appointment->matric_no ?? null,
        $appointment->matrik_no ?? null,
        $appointment->no_matrik ?? null
    );

    $programme = $firstFilledDetail(
        $appointment->programme ?? null,
        $appointment->program ?? null,
        $appointment->course ?? null,
        $appointment->jurusan ?? null
    );

    $staffNo = $firstFilledDetail(
        $appointment->staff_no ?? null,
        $appointment->no_pekerja ?? null,
        $appointment->nombor_pekerja ?? null,
        $appointment->staff_id ?? null,
        $appointment->staff_number ?? null,
        $appointment->employee_no ?? null,
        $appointment->employee_id ?? null,
        $appointment->employee_number ?? null,
        $appointment->no_staf ?? null,
        $appointment->nombor_staf ?? null
    );

    $ptj = $firstFilledDetail(
        $appointment->ptj ?? null,
        $appointment->ptj_name ?? null,
        $appointment->department ?? null,
        $appointment->department_name ?? null,
        $appointment->pusat_tanggungjawab ?? null,
        $appointment->pusat_tanggung_jawab ?? null,
        $appointment->pus_tanggung_jawab ?? null,
        $appointment->jabatan ?? null,
        $appointment->bahagian ?? null,
        $appointment->unit ?? null
    );

    $stockDeductedText = !empty($appointment->stock_deducted) ? 'Ya' : 'Tidak';

    $returnDate = $appointment->return_date
        ? \Carbon\Carbon::parse($appointment->return_date)->format('d/m/Y')
        : '-';

    $catatanAdmin = '-';

if (!empty($appointment->completion_notes)) {
    $catatanAdmin = $appointment->completion_notes;
} elseif (!empty($appointment->admin_note)) {
    $catatanAdmin = $appointment->admin_note;
} elseif (!empty($rentalRecord) && !empty($rentalRecord->completion_notes)) {
    $catatanAdmin = $rentalRecord->completion_notes;
} elseif (!empty($rentalRecord) && !empty($rentalRecord->admin_note)) {
    $catatanAdmin = $rentalRecord->admin_note;
} elseif (!empty($rentalRecord) && !empty($rentalRecord->admin_notes)) {
    $catatanAdmin = $rentalRecord->admin_notes;
}
@endphp

<div class="container">

    <div class="topbar">
        <div>
            <h1>Butiran Temu Janji</h1>
            <p>Semak maklumat penuh temu janji sebelum membuat pengesahan, pembatalan atau rekod sewaan.</p>
        </div>

        <a href="/admin/profile" class="admin-box">
            <span>{{ strtoupper($adminName ?? 'Admin') }}</span>
            <div class="admin-icon">👨‍💼</div>
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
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
            <h2>Status</h2>
            <span>Status Information</span>
        </div>

        <div class="card-body">
            <div class="status-section">
                <div class="status-label">Status Semasa:</div>
                <span class="status-badge {{ $statusClass }}">{{ $statusText }}</span>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Maklumat Pelanggan</h2>
            <span>Customer Information</span>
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
                    <label>Jenis Pelanggan</label>
                    <div>{{ $appointment->client_type ?? '-' }}</div>
                </div>

                <div class="info-box">
                    <label>Tarikh Permohonan Dibuat</label>
                    <div>{{ $createdDate }}</div>
                </div>

                @if($isStudent)
                    <div class="info-box">
                        <label>No. Matrik</label>
                        <div>{{ $matricNo }}</div>
                    </div>

                    <div class="info-box">
                        <label>Jurusan</label>
                        <div>{{ $programme }}</div>
                    </div>
                @endif

                @if($isStaff)
                    <div class="info-box">
                        <label>Nombor Pekerja</label>
                        <div>{{ $staffNo }}</div>
                    </div>

                    <div class="info-box">
                        <label>Pusat Tanggungjawab (PTJ)</label>
                        <div>{{ $ptj }}</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="card item-card">
        <div class="card-header">
            <h2>Maklumat Barang Disewa</h2>
            <span>Item Information</span>
        </div>

        <div class="card-body">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th style="width:80px;">No.</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th style="width:130px;">Kuantiti</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($appointmentItems as $appointmentItem)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <strong style="color:#123f84;">
                                        {{ $appointmentItem->item_name ?? '-' }}
                                    </strong>
                                </td>

                                <td>{{ $appointmentItem->category_name ?? '-' }}</td>

                                <td>{{ $appointmentItem->quantity ?? 0 }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align:center; color:#64748b; padding:32px;">
                                    Tiada barang ditemui untuk temu janji ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="purpose-box">
                <label>Tujuan Sewaan</label>
                <div>{{ $purpose }}</div>
            </div>

            <div class="admin-note-box">
                <label>Catatan Admin</label>
                <div>{{ $catatanAdmin }}</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Maklumat Temu Janji</h2>
            <span>Appointment Information</span>
        </div>

        <div class="card-body">
            <div class="info-grid">
                <div class="info-box">
                    <label>Tarikh Temu Janji / Ambil Barang</label>
                    <div>{{ $appointmentDate }}</div>
                </div>

                <div class="info-box">
                    <label>Tarikh Disahkan Admin</label>
                    <div>{{ $confirmedDate }}</div>
                </div>

                <div class="info-box">
                    <label>Masa Temu Janji</label>
                    <div>{{ $timeDisplay }}</div>
                </div>

                <div class="info-box">
                    <label>Status Tolakan Stok</label>
                    <div>{{ $stockDeductedText }}</div>
                </div>

                <div class="info-box">
                    <label>Jangkaan Tarikh Pemulangan Barang</label>
                    <div>{{ $returnDate }}</div>
                </div>

                @if($appointment->status === 'Completed')
                    <div class="info-box">
                        <label>Tarikh Pemulangan Barang Sebenar</label>
                        <div>{{ $appointment->completed_on ? \Carbon\Carbon::parse($appointment->completed_on)->format('d/m/Y') : '-' }}</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if($appointment->status !== 'Cancelled' && $appointment->status !== 'Completed')
        <div class="card">
            <div class="card-header">
                <h2>Pengesahan Admin</h2>
                <span>Admin Action</span>
            </div>

            <div class="card-body">

                @if($appointment->status === 'Pending')
                    <form action="/admin/appointments/{{ $appointment->id }}/confirm" method="POST">
                        @csrf

                        <div class="form-grid">
                            <div class="form-label">Tarikh Temu Janji / Ambil Barang</div>

                            <div>
                                <input 
                                    type="date" 
                                    name="pickup_date" 
                                    value="{{ old('pickup_date', $pickupDateInput) }}"
                                    required
                                >

                                <div class="help-text">
                                    Tarikh asal pelanggan akan dipaparkan di sini. Admin boleh ubah tarikh ini jika perlu.
                                </div>
                            </div>

                            <div class="form-label">Masa Temu Janji</div>

                            <div>
                                <div class="time-row">
                                    <input 
                                        type="time" 
                                        name="appointment_start_time" 
                                        value="{{ old('appointment_start_time', $startTimeInput) }}"
                                        required
                                    >

                                    <input 
                                        type="time" 
                                        name="appointment_end_time" 
                                        value="{{ old('appointment_end_time', $endTimeInput) }}"
                                        required
                                    >
                                </div>

                                <div class="help-text">
                                    Isi masa mula dan masa tamat temu janji, contohnya 10:00 AM hingga 12:00 PM.
                                </div>
                            </div>

                            <div class="form-label">Jangkaan Tarikh Pemulangan Barang</div>

                            <div>
                                <input 
                                    type="date" 
                                    name="return_date" 
                                    value="{{ old('return_date', $expectedReturnDateInput) }}"
                                >

                                <div class="help-text">
                                    Jika dikosongkan, sistem akan kira automatik minimum 3 hari bekerja daripada tarikh ambil barang.
                                </div>
                            </div>

                            <div class="form-label">Tarikh Disahkan Admin</div>

                            <div>
                                <input 
                                    type="text" 
                                    value="Akan disimpan automatik pada tarikh admin tekan Sahkan Temu Janji"
                                    disabled
                                >

                                <div class="help-text">
                                    Tarikh ini akan dipaparkan sebagai Tarikh Disahkan Admin di maklumat temu janji.
                                </div>
                            </div>
                        </div>

                        <div class="button-row">
                            <button 
                                type="submit" 
                                class="btn confirm-btn"
                                onclick="return confirm('Adakah anda pasti mahu sahkan temu janji ini?');"
                            >
                                Sahkan Temu Janji
                            </button>
                        </div>
                    </form>

                    <form 
                        action="/admin/appointments/{{ $appointment->id }}/cancel" 
                        method="POST"
                        style="margin-top:12px;"
                    >
                        @csrf

                        <button 
                            type="submit" 
                            class="btn cancel-btn"
                            onclick="return confirm('Adakah anda pasti mahu BATALKAN TEMU JANJI ini? Kuantiti barang akan dipulangkan semula jika stok pernah ditolak.');"
                        >
                            Batalkan Temu Janji
                        </button>
                    </form>
                @endif

                @if($appointment->status === 'Confirmed')
                    <div class="note-box">
                        Temu janji ini telah disahkan. Admin boleh membatalkan temu janji jika pelanggan tidak dapat hadir, atau meneruskan proses rekod sewaan setelah temu janji dilaksanakan.
                    </div>

                    <div class="button-row">
                        
                        @if(empty($rentalRecord))
    <form action="/admin/appointments/{{ $appointment->id }}/cancel" method="POST">
        @csrf

        <button 
            type="submit" 
            class="btn cancel-btn"
            onclick="return confirm('Adakah anda pasti mahu BATALKAN TEMU JANJI ini? Kuantiti barang akan dipulangkan semula jika stok pernah ditolak.');"
        >
            Batalkan Temu Janji
        </button>
    </form>
@endif
                    </div>
                @endif

            </div>
        </div>
    @endif

    @if($appointment->status !== 'Cancelled')
        <div class="card">
            <div class="card-header">
                <h2>Rekod Sewaan dan Resit</h2>
                <span>Rental Record & Receipt</span>
            </div>

            <div class="card-body">

                @if($appointment->status === 'Completed')
                    <div class="record-success-box">
                        Temu janji ini telah berjaya dan selesai dilaksanakan. Maklumat rekod sewaan dan resit disimpan sebagai bukti sewaan pelanggan.
                    </div>

                    @if(!empty($rentalRecord))
                        @php
                            $paymentText = ($rentalRecord->payment_status ?? '') == 'PAID' ? 'PAID' : 'UNPAID';
                            $paymentClass = ($rentalRecord->payment_status ?? '') == 'PAID' ? 'paid-badge' : 'unpaid-badge';
                        @endphp

                        <div class="record-info-grid">
                            <div class="record-info-box">
                                <label>Jumlah Harga</label>
                                <div>RM {{ number_format((float) ($rentalRecord->total_price ?? 0), 2) }}</div>
                            </div>

                            <div class="record-info-box">
                                <label>Status Bayaran</label>
                                <div>
                                    <span class="{{ $paymentClass }}">{{ $paymentText }}</span>
                                </div>
                            </div>

                            <div class="record-info-box">
                                <label>File Invois / Bukti</label>
                                <div>
                                    @php
                                        $invoiceFile = $rentalRecord->invoice_file
                                            ?? $rentalRecord->invoice_url
                                            ?? $rentalRecord->file_url
                                            ?? $rentalRecord->receipt_url
                                            ?? '';
                                    @endphp

                                    @if(!empty($invoiceFile))
                                        @php
                                            $invoiceUrl = $invoiceFile;

                                            if (!str_starts_with((string) $invoiceFile, 'http://') && !str_starts_with((string) $invoiceFile, 'https://')) {
                                                $invoicePath = ltrim(str_replace('\\', '/', parse_url($invoiceFile, PHP_URL_PATH) ?: $invoiceFile), '/');

                                                foreach (['storage/app/public/invoices/', 'storage/invoices/', 'public/invoices/', 'invoices/', 'uploads/invoices/'] as $prefix) {
                                                    if (str_starts_with($invoicePath, $prefix)) {
                                                        $invoicePath = substr($invoicePath, strlen($prefix));
                                                        break;
                                                    }
                                                }

                                                $invoiceUrl = route('invoices.public', basename($invoicePath));
                                            }
                                        @endphp
                                        <a 
                                            href="{{ $invoiceUrl }}" 
                                            target="_blank" 
                                            class="invoice-proof-btn"
                                        >
                                            Lihat Invois/Bukti
                                        </a>
                                    @else
                                        Tiada file dimuat naik.
                                    @endif
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="record-warning-box">
                            Rekod sewaan belum dijumpai untuk temu janji ini.
                        </div>
                    @endif

                @elseif($appointment->status === 'Confirmed')
                    @if(!empty($rentalRecord))
                        @php
                            $paymentText = ($rentalRecord->payment_status ?? '') == 'PAID' ? 'PAID' : 'UNPAID';
                            $paymentClass = ($rentalRecord->payment_status ?? '') == 'PAID' ? 'paid-badge' : 'unpaid-badge';
                        @endphp

                        <div class="note-box">
                            Rekod sewaan telah dikemaskini. Admin boleh meneruskan proses menanda temu janji sebagai selesai di halaman Pengurusan Temu Janji.
                        </div>

                        <div class="record-info-grid">
                            <div class="record-info-box">
                                <label>Jumlah Harga</label>
                                <div>RM {{ number_format((float) ($rentalRecord->total_price ?? 0), 2) }}</div>
                            </div>

                            <div class="record-info-box">
                                <label>Status Bayaran</label>
                                <div>
                                    <span class="{{ $paymentClass }}">{{ $paymentText }}</span>
                                </div>
                            </div>

                            <div class="record-info-box">
                                <label>File Invois / Bukti</label>
                                <div>
                                    @php
                                        $invoiceFile = $rentalRecord->invoice_file
                                            ?? $rentalRecord->invoice_url
                                            ?? $rentalRecord->file_url
                                            ?? $rentalRecord->receipt_url
                                            ?? '';
                                    @endphp

                                    @if(!empty($invoiceFile))
                                        @php
                                            $invoiceUrl = $invoiceFile;

                                            if (!str_starts_with((string) $invoiceFile, 'http://') && !str_starts_with((string) $invoiceFile, 'https://')) {
                                                $invoicePath = ltrim(str_replace('\\', '/', parse_url($invoiceFile, PHP_URL_PATH) ?: $invoiceFile), '/');

                                                foreach (['storage/app/public/invoices/', 'storage/invoices/', 'public/invoices/', 'invoices/', 'uploads/invoices/'] as $prefix) {
                                                    if (str_starts_with($invoicePath, $prefix)) {
                                                        $invoicePath = substr($invoicePath, strlen($prefix));
                                                        break;
                                                    }
                                                }

                                                $invoiceUrl = route('invoices.public', basename($invoicePath));
                                            }
                                        @endphp
                                        <a 
                                            href="{{ $invoiceUrl }}" 
                                            target="_blank" 
                                            class="invoice-proof-btn"
                                        >
                                            Lihat Invois/Bukti
                                        </a>
                                    @else
                                        Tiada file dimuat naik.
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="button-row">
                            <a 
                                href="/admin/appointments/{{ $appointment->id }}/record" 
                                class="btn record-btn"
                                onclick="return confirm('Adakah anda mahu kemaskini semula rekod sewaan ini?');"
                            >
                                Kemaskini Rekod
                            </a>
                        </div>
                    @else
                        <div class="note-box">
                            Bahagian ini boleh dikemaskini setelah temu janji selesai dilaksanakan untuk tujuan pemberian resit/bukti.
                        </div>

                        <a 
                            href="/admin/appointments/{{ $appointment->id }}/record" 
                            class="btn record-btn"
                            onclick="return confirm('Page Rekod Sewaan dan Resit akan dibuka selepas ini.');"
                        >
                            Update Details
                        </a>
                    @endif

                @else
                    <div class="disabled-message">
                        Rekod sewaan dan resit hanya boleh dikemaskini selepas temu janji disahkan oleh admin.
                    </div>
                @endif

            </div>
        </div>
    @endif

    @if($appointment->status === 'Cancelled')
        <div class="card">
            <div class="card-header">
                <h2>Maklumat Pembatalan</h2>
                <span>Cancellation Information</span>
            </div>

            <div class="card-body">
                <div class="disabled-message">
                    Temu janji ini telah dibatalkan. Rekod sewaan dan resit tidak perlu dikemaskini untuk temu janji yang dibatalkan.
                </div>
            </div>
        </div>
    @endif

    <div class="bottom-action">
        <a href="/admin/appointments" class="btn back-btn">Back</a>
    </div>

</div>

</body>
</html>
