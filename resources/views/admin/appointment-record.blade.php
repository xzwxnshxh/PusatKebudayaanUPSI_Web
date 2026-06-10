<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kemaskini Rekod Sewaan</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #eef3fb;
            color: #111827;
            padding: 20px;
        }

        .container {
            max-width: 1080px;
            margin: 0 auto;
        }

        .topbar {
            background: white;
            border-radius: 20px;
            padding: 20px 26px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.07);
            margin-bottom: 22px;
        }

        .topbar h1 {
            margin: 0;
            color: #123f84;
            font-size: 30px;
            line-height: 1.2;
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
            border-radius: 13px;
            margin-bottom: 18px;
            font-weight: bold;
            line-height: 1.5;
        }

        .card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.07);
            border: 1px solid #e5e7eb;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .card-header {
            background: #f8fafc;
            padding: 16px 22px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .card-header h2 {
            margin: 0;
            color: #123f84;
            font-size: 23px;
        }

        .card-header span {
            color: #64748b;
            font-weight: bold;
            font-size: 13px;
        }

        .card-body {
            padding: 22px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px 32px;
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
            line-height: 1.45;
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

        .notice-box {
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            color: #334155;
            padding: 14px 16px;
            border-radius: 13px;
            font-weight: bold;
            line-height: 1.55;
            margin-bottom: 22px;
            font-size: 14px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px 24px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            font-weight: bold;
            color: #0f172a;
            font-size: 14px;
        }

        input,
        select,
        textarea {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 13px;
            padding: 13px 14px;
            font-size: 14px;
            outline: none;
            background: white;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
            line-height: 1.5;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #123f84;
            box-shadow: 0 0 0 3px rgba(18, 63, 132, 0.12);
        }

        .price-input {
            display: flex;
            align-items: center;
            border: 1px solid #cbd5e1;
            border-radius: 13px;
            overflow: hidden;
            background: white;
        }

        .price-input span {
            padding: 0 14px;
            font-weight: bold;
            color: #64748b;
            background: #f8fafc;
            height: 46px;
            display: flex;
            align-items: center;
            border-right: 1px solid #e5e7eb;
        }

        .price-input input {
            border: none;
            border-radius: 0;
            box-shadow: none;
        }

        .help-text {
            color: #64748b;
            font-size: 12px;
            line-height: 1.45;
        }

        .file-row {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .file-row input {
            flex: 1;
        }

        .upload-label {
            background: #123f84;
            color: white;
            padding: 13px 18px;
            border-radius: 13px;
            font-weight: bold;
            cursor: pointer;
            white-space: nowrap;
            font-size: 14px;
        }

        .file-preview-box {
            margin-top: 12px;
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 14px;
            padding: 14px;
            display: none;
        }

        .file-preview-box.active {
            display: block;
        }

        .file-preview-title {
            font-weight: bold;
            color: #123f84;
            margin-bottom: 8px;
        }

        .file-preview-name {
            font-weight: bold;
            color: #0f172a;
            margin-bottom: 10px;
        }

        .file-preview-box img {
            max-width: 230px;
            max-height: 160px;
            border-radius: 12px;
            display: block;
            border: 1px solid #e5e7eb;
            object-fit: cover;
            margin-bottom: 12px;
        }

        .file-link {
            display: inline-block;
            background: #475569;
            color: white;
            text-decoration: none;
            font-weight: bold;
            padding: 9px 12px;
            border-radius: 10px;
            margin-top: 8px;
        }

        .delete-file-btn {
            border: none;
            background: #dc2626;
            color: white;
            padding: 9px 12px;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            font-size: 13px;
        }

        .button-row {
            display: flex;
            justify-content: flex-end;
            gap: 14px;
            margin-top: 26px;
            flex-wrap: wrap;
        }

        .save-btn {
            background: #f59e0b;
            color: white;
            border: none;
            padding: 15px 28px;
            border-radius: 14px;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
        }

        .save-btn:hover {
            background: #d97706;
        }

        .back-btn {
            background: #e5e7eb;
            color: #111827;
            text-decoration: none;
            padding: 15px 28px;
            border-radius: 14px;
            font-weight: bold;
            font-size: 15px;
        }

        .back-btn:hover {
            background: #d1d5db;
        }

        @media(max-width: 800px) {
            body {
                padding: 14px;
            }

            .topbar,
            .card-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .info-grid,
            .form-grid {
                grid-template-columns: 1fr;
            }

            .file-row {
                flex-direction: column;
                align-items: stretch;
            }

            .button-row {
                flex-direction: column;
            }

            .save-btn,
            .back-btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

@php
    $phone = $appointment->phone_number ?? $appointment->phone ?? '-';

    $appointmentDate = $appointment->pickup_date
        ? \Carbon\Carbon::parse($appointment->pickup_date)->format('d/m/Y')
        : '-';

    $returnDateValue = old('return_date', $rentalRecord->return_date ?? $appointment->return_date ?? '');

    $invoiceFile = $rentalRecord->invoice_file ?? null;
    $invoiceExtension = $invoiceFile ? strtolower(pathinfo(parse_url($invoiceFile, PHP_URL_PATH), PATHINFO_EXTENSION)) : '';
    $isInvoiceImage = in_array($invoiceExtension, ['jpg', 'jpeg', 'png', 'webp']);

    $adminNotesValue = old('admin_notes', $rentalRecord->admin_notes ?? '');

    $isStudent = strtolower($appointment->client_type ?? '') === 'pelajar';
    $matricNo = $appointment->matric_no ?? $appointment->no_matrik ?? '-';
    $programme = $appointment->programme ?? $appointment->jurusan ?? '-';
@endphp

<div class="container">

    <div class="topbar">
        <div>
            <h1>Kemaskini Rekod Sewaan</h1>
            <p>Isi maklumat harga, bayaran, tarikh pemulangan, file invois/bukti dan catatan admin.</p>
        </div>

        <div class="admin-box">
            <span>{{ strtoupper($adminName ?? 'Admin') }}</span>
            <div class="admin-icon">👨‍💼</div>
        </div>
    </div>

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
                    <label>Tarikh Temu Janji</label>
                    <div>{{ $appointmentDate }}</div>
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
            </div>
        </div>
    </div>

    <div class="card">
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
                            <th style="width:140px;">Kuantiti</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($appointmentItems as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <strong style="color:#123f84;">
                                        {{ $item->item_name ?? '-' }}
                                    </strong>
                                </td>

                                <td>{{ $item->category_name ?? '-' }}</td>

                                <td>{{ $item->quantity ?? 0 }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align:center; color:#64748b; padding:22px;">
                                    Tiada barang ditemui.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <form action="/admin/appointments/{{ $appointment->id }}/record" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="card">
            <div class="card-header">
                <h2>Rekod Sewaan dan Catatan Admin</h2>
                <span>Rental Record</span>
            </div>

            <div class="card-body">
                <div class="notice-box">
                    Bahagian ini digunakan untuk menyimpan jumlah harga, status bayaran, tarikh pemulangan, file invois/bukti dan catatan admin sebagai rekod sewaan pelanggan.
                </div>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Jumlah Harga</label>

                        <div class="price-input">
                            <span>RM</span>
                            <input 
                                type="number" 
                                name="total_price" 
                                step="0.01" 
                                min="0"
                                placeholder="Contoh: 150.00"
                                value="{{ old('total_price', $rentalRecord->total_price ?? '') }}"
                                required
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Status Bayaran</label>

                        <select name="payment_status" required>
                            <option value="PAID" {{ old('payment_status', $rentalRecord->payment_status ?? 'PAID') == 'PAID' ? 'selected' : '' }}>PAID</option>
                            <option value="UNPAID" {{ old('payment_status', $rentalRecord->payment_status ?? '') == 'UNPAID' ? 'selected' : '' }}>UNPAID</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Tarikh Pemulangan Barang</label>

                        <input 
                            type="date" 
                            name="return_date" 
                            value="{{ $returnDateValue }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>File Invois / Bukti</label>

                        <div class="file-row">
                            <input 
                                id="invoiceFileInput"
                                type="file" 
                                name="invoice_file" 
                                accept=".jpg,.jpeg,.png,.pdf,.webp"
                            >
                        </div>

                        <div class="help-text">
                            Format dibenarkan: JPG, PNG, WEBP atau PDF. Maksimum 5MB.
                        </div>

                        <div id="selectedFilePreview" class="file-preview-box">
                            <div class="file-preview-title">File Invois Dipilih:</div>
                            <div id="selectedFileName" class="file-preview-name"></div>
                            <img id="selectedImagePreview" src="" alt="Preview Invois" style="display:none;">
                            <button type="button" class="delete-file-btn" onclick="deleteSelectedFile()">Delete File</button>
                        </div>

                        @if($invoiceFile)
                            <div class="file-preview-box active" id="currentFilePreview">
                                <div class="file-preview-title">File semasa:</div>

                                <a href="{{ $invoiceFile }}" target="_blank" class="file-link">
                                    Buka File Invois/Bukti
                                </a>

                                @if($isInvoiceImage)
                                    <img src="{{ $invoiceFile }}" alt="Preview Invois">
                                @endif
                            </div>
                        @endif
                    </div>


                </div>

                <div class="button-row">
                    <a href="/admin/appointments/{{ $appointment->id }}" class="back-btn">
                        Back
                    </a>

                    <button 
                        type="submit" 
                        class="save-btn"
                        onclick="return confirm('Adakah anda pasti mahu kemaskini rekod sewaan ini?');"
                    >
                        KEMASKINI REKOD
                    </button>
                </div>
            </div>
        </div>
    </form>

</div>

<script>
    const fileInput = document.getElementById('invoiceFileInput');
    const selectedFilePreview = document.getElementById('selectedFilePreview');
    const selectedFileName = document.getElementById('selectedFileName');
    const selectedImagePreview = document.getElementById('selectedImagePreview');

    fileInput.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) {
            selectedFilePreview.classList.remove('active');
            selectedFileName.textContent = '';
            selectedImagePreview.style.display = 'none';
            selectedImagePreview.src = '';
            return;
        }

        selectedFilePreview.classList.add('active');
        selectedFileName.textContent = file.name;

        if (file.type.startsWith('image/')) {
            const reader = new FileReader();

            reader.onload = function (e) {
                selectedImagePreview.src = e.target.result;
                selectedImagePreview.style.display = 'block';
            };

            reader.readAsDataURL(file);
        } else {
            selectedImagePreview.style.display = 'none';
            selectedImagePreview.src = '';
        }
    });

    function deleteSelectedFile() {
        fileInput.value = '';
        selectedFilePreview.classList.remove('active');
        selectedFileName.textContent = '';
        selectedImagePreview.style.display = 'none';
        selectedImagePreview.src = '';
    }
</script>

</body>
</html>