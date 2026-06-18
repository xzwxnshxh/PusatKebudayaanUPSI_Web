<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invois / Bukti Sewaan</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #eef3fb;
            color: #111827;
            padding: 24px;
        }

        .container {
            max-width: 1080px;
            margin: auto;
        }

        .topbar {
            background: white;
            border-radius: 20px;
            padding: 20px 26px;
            box-shadow: 0 12px 28px rgba(15,23,42,0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .topbar h1 {
            margin: 0;
            color: #123f84;
            font-size: 31px;
        }

        .topbar p {
            margin: 7px 0 0;
            color: #64748b;
        }

        .admin {
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 10px;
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

        .card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 12px 28px rgba(15,23,42,0.08);
            border: 1px solid #e5e7eb;
            overflow: hidden;
            margin-bottom: 22px;
        }

        .card-header {
            padding: 17px 24px;
            background: #f8fafc;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header h2 {
            margin: 0;
            color: #123f84;
            font-size: 23px;
        }

        .card-header span {
            color: #64748b;
            font-size: 13px;
            font-weight: bold;
        }

        .card-body {
            padding: 24px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px 34px;
        }

        .info-box label {
            display: block;
            color: #64748b;
            font-weight: bold;
            font-size: 13px;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .info-box div {
            font-weight: bold;
            font-size: 16px;
            color: #0f172a;
            line-height: 1.5;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 82px;
            height: 34px;
            padding: 0 14px;
            border-radius: 999px;
            font-weight: bold;
            font-size: 12px;
        }

        .paid {
            background: #dcfce7;
            color: #166534;
        }

        .unpaid {
            background: #fee2e2;
            color: #991b1b;
        }

        .completed {
            background: #dcfce7;
            color: #166534;
        }

        .file-box {
            border: 1px dashed #cbd5e1;
            background: #f8fafc;
            border-radius: 18px;
            padding: 18px;
        }

        .preview-img {
            max-width: 100%;
            max-height: 560px;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            background: white;
            display: block;
            margin-top: 15px;
        }

        .pdf-frame {
            width: 100%;
            height: 650px;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            background: white;
            margin-top: 15px;
        }

        .file-link {
            display: inline-block;
            background: #123f84;
            color: white;
            text-decoration: none;
            font-weight: bold;
            padding: 13px 18px;
            border-radius: 12px;
            margin-top: 14px;
        }

        .back-row {
            display: flex;
            justify-content: flex-end;
            margin-top: 24px;
        }

        .back-btn {
            background: #e5e7eb;
            color: #111827;
            text-decoration: none;
            font-weight: bold;
            padding: 16px 34px;
            border-radius: 16px;
        }

        .back-btn:hover {
            background: #d1d5db;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        th {
            background: #123f84;
            color: white;
            padding: 14px;
            text-align: left;
        }

        td {
            border-bottom: 1px solid #e5e7eb;
            padding: 14px;
        }

        @media(max-width: 800px) {
            body {
                padding: 15px;
            }

            .topbar,
            .card-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .back-row {
                justify-content: stretch;
            }

            .back-btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

@php
    $phone = $record->phone_number ?? $record->phone ?? '-';
    $appointmentDate = $record->pickup_date ? \Carbon\Carbon::parse($record->pickup_date)->format('d/m/Y') : '-';
    $returnDate = $record->return_date ? \Carbon\Carbon::parse($record->return_date)->format('d/m/Y') : '-';

    $paymentText = $record->payment_status == 'PAID' ? 'PAID' : 'UNPAID';
    $paymentClass = $record->payment_status == 'PAID' ? 'paid' : 'unpaid';

    $isStudent = strtolower($record->client_type ?? '') === 'pelajar';

    $invoiceUrl = $record->invoice_file
        ?? $record->invoice_url
        ?? $record->file_url
        ?? $record->receipt_url
        ?? '';

    if ($invoiceUrl) {
        if (!str_starts_with((string) $invoiceUrl, 'http://') && !str_starts_with((string) $invoiceUrl, 'https://')) {
            $invoicePath = ltrim(str_replace('\\', '/', parse_url($invoiceUrl, PHP_URL_PATH) ?: $invoiceUrl), '/');

            foreach (['storage/app/public/invoices/', 'storage/invoices/', 'public/invoices/', 'invoices/', 'uploads/invoices/'] as $prefix) {
                if (str_starts_with($invoicePath, $prefix)) {
                    $invoicePath = substr($invoicePath, strlen($prefix));
                    break;
                }
            }

            $invoiceUrl = route('invoices.public', basename($invoicePath));
        }
    }

    $path = parse_url($invoiceUrl, PHP_URL_PATH);
    $extension = strtolower(pathinfo($path ?? '', PATHINFO_EXTENSION));
    $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'webp']);
    $isPdf = $extension === 'pdf';
@endphp

<div class="container">

    <div class="topbar">
        <div>
            <h1>Invois / Bukti Sewaan</h1>
            <p>Maklumat invois atau bukti bayaran bagi rekod sewaan pelanggan.</p>
        </div>

        <div class="admin">
            <span>{{ strtoupper($adminName ?? 'Admin') }}</span>
            <div class="admin-icon">👨‍💼</div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Maklumat Rekod Sewaan</h2>
            <span>Maklumat bukti sewaan</span>
        </div>

        <div class="card-body">
            <div class="info-grid">
                <div class="info-box">
                    <label>Nama Pelanggan</label>
                    <div>{{ $record->client_name ?? '-' }}</div>
                </div>

                <div class="info-box">
                    <label>Nombor Telefon</label>
                    <div>{{ $phone }}</div>
                </div>

                <div class="info-box">
                    <label>Jenis Pelanggan</label>
                    <div>{{ $record->client_type ?? '-' }}</div>
                </div>

                <div class="info-box">
                    <label>Status Temu Janji</label>
                    <div><span class="status-badge completed">COMPLETED</span></div>
                </div>

                @if($isStudent)
                    <div class="info-box">
                        <label>No. Matrik</label>
                        <div>{{ $record->matric_no ?? '-' }}</div>
                    </div>

                    <div class="info-box">
                        <label>Jurusan</label>
                        <div>{{ $record->programme ?? '-' }}</div>
                    </div>
                @endif

                <div class="info-box">
                    <label>Tarikh Temu Janji</label>
                    <div>{{ $appointmentDate }}</div>
                </div>

                <div class="info-box">
                    <label>Jangkaan Tarikh Pemulangan Barang</label>
                    <div>{{ $returnDate }}</div>
                </div>

                <div class="info-box">
                    <label>Jumlah Harga</label>
                    <div>RM {{ number_format((float) $record->total_price, 2) }}</div>
                </div>

                <div class="info-box">
                    <label>Status Bayaran</label>
                    <div><span class="status-badge {{ $paymentClass }}">{{ $paymentText }}</span></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Maklumat Barang Disewa</h2>
            <span>Item Information</span>
        </div>

        <div class="card-body">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Kuantiti</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($appointmentItems as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->item_name }}</td>
                            <td>{{ $item->category_name ?? '-' }}</td>
                            <td>{{ $item->quantity }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center;">Tiada barang ditemui.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>File Invois / Bukti</h2>
            <span>File bukti bayaran</span>
        </div>

        <div class="card-body">
            <div class="file-box">
                @if($invoiceUrl)
                    <strong>File Invois/Bukti:</strong>
                    <br>

                    <a href="{{ $invoiceUrl }}" target="_blank" class="file-link">
                        Buka File Invois/Bukti
                    </a>

                    @if($isImage)
                        <img src="{{ $invoiceUrl }}" class="preview-img" alt="Invois / Bukti">
                    @elseif($isPdf)
                        <iframe src="{{ $invoiceUrl }}" class="pdf-frame"></iframe>
                    @else
                        <p style="color:#64748b; margin-top:15px;">
                            Preview tidak tersedia untuk format file ini. Sila tekan butang buka file.
                        </p>
                    @endif
                @else
                    <p style="color:#64748b; font-weight:bold;">
                        Tiada file invois atau bukti dimuat naik untuk rekod ini.
                    </p>
                @endif
            </div>
        </div>
    </div>

    <div class="back-row">
        <a href="/admin/rental-records" class="back-btn">Back</a>
    </div>

</div>

</body>
</html>
