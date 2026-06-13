<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mark as Completed</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #eef3fb 0%, #f8fafc 100%);
            color: #0f172a;
            padding: 28px;
        }

        .container {
            max-width: 1180px;
            margin: 0 auto;
        }

        .hero {
            background: linear-gradient(135deg, #123f84, #1d4f9a);
            border-radius: 24px;
            padding: 28px 32px;
            margin-bottom: 24px;
            color: white;
            box-shadow: 0 18px 35px rgba(18,63,132,0.22);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .hero h1 {
            margin: 0;
            font-size: 34px;
        }

        .hero p {
            margin: 8px 0 0;
            color: rgba(255,255,255,0.82);
            font-size: 15px;
        }

        .admin-box {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: bold;
            background: rgba(255,255,255,0.12);
            padding: 10px 14px;
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,0.18);
        }

        .admin-icon {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: white;
            color: #123f84;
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
            border: 1px solid #fecaca;
        }

        .alert-error ul {
            margin: 8px 0 0;
            padding-left: 20px;
        }

        .card {
            background: white;
            border-radius: 22px;
            box-shadow: 0 12px 28px rgba(15,23,42,0.07);
            border: 1px solid #e5e7eb;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .card-header {
            padding: 18px 24px;
            border-bottom: 1px solid #e5e7eb;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-header h2 {
            margin: 0;
            font-size: 21px;
            color: #123f84;
        }

        .card-header span {
            font-size: 13px;
            color: #64748b;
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
            font-size: 13px;
            color: #64748b;
            font-weight: bold;
            margin-bottom: 7px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .info-box div {
            font-size: 16px;
            color: #0f172a;
            font-weight: 700;
            line-height: 1.5;
        }

        .note-box {
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            color: #475569;
            padding: 16px 18px;
            border-radius: 14px;
            line-height: 1.6;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
            border-radius: 16px;
            overflow: hidden;
        }

        th {
            background: #123f84;
            color: white;
            padding: 15px 16px;
            text-align: left;
            font-size: 14px;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
            vertical-align: middle;
        }

        tr:nth-child(even) {
            background: #f8fafc;
        }

        input[type="number"],
        input[type="date"],
        textarea {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 14px;
            outline: none;
            font-size: 15px;
            background: white;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        input:focus,
        textarea:focus {
            border-color: #174894;
            box-shadow: 0 0 0 3px rgba(23,72,148,0.12);
        }

        .form-row {
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: 20px;
            align-items: center;
            margin-bottom: 18px;
        }

        .form-row label {
            font-weight: bold;
        }

        .action-row {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 24px;
        }

        .btn {
            display: inline-block;
            border: none;
            border-radius: 14px;
            padding: 15px 22px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .complete-btn {
            background: #16a34a;
            color: white;
        }

        .complete-btn:hover {
            background: #15803d;
        }

        .back-btn {
            background: #e5e7eb;
            color: #111827;
        }

        .back-btn:hover {
            background: #d1d5db;
        }

        @media(max-width: 900px) {
            body {
                padding: 18px;
            }

            .hero,
            .card-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .info-grid,
            .form-row {
                grid-template-columns: 1fr;
            }

            .action-row {
                justify-content: stretch;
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
    $phone = $appointment->phone_number ?? $appointment->phone ?? '-';

    $appointmentDate = !empty($appointment->pickup_date)
        ? \Carbon\Carbon::parse($appointment->pickup_date)->format('d/m/Y')
        : '-';
@endphp

<div class="container">

    <div class="hero">
        <div>
            <h1>Mark as Completed</h1>
            <p>Kemaskini kuantiti akhir barang selepas pemulangan selesai dilaksanakan.</p>
        </div>

        <div class="admin-box">
            <span>{{ strtoupper($adminName ?? 'Admin') }}</span>
            <div class="admin-icon">👨‍💼</div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert-error">
            Sila semak maklumat berikut:
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div style="background:#dcfce7; color:#166534; padding:14px 16px; border-radius:14px; margin-bottom:18px; font-weight:bold;">
            {{ session('success') }}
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
                    <label>Tarikh Temu Janji / Ambil Barang</label>
                    <div>{{ $appointmentDate }}</div>
                </div>

                <div class="info-box">
                    <label>Status Temu Janji</label>
                    <div>{{ $appointment->status ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>

    <form 
        action="/admin/appointments/{{ $appointment->id }}/complete/update" 
        method="POST"
        onsubmit="return confirm('Adakah anda pasti mahu tanda temu janji ini sebagai Completed? Kuantiti barang akan dikemaskini mengikut jumlah yang diisi.');"
    >
        @csrf

        <div class="card">
            <div class="card-header">
                <h2>Kuantiti Akhir Barang</h2>
                <span>Final Item Quantity</span>
            </div>

            <div class="card-body">
                <div class="note-box">
                    Isi kuantiti barang yang benar-benar dipulangkan dan masih boleh digunakan. Sistem akan menambah semula kuantiti ini ke stok barang. Tarikh di bawah ialah tarikh pemulangan sebenar, bukan jangkaan tarikh pemulangan.
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Kuantiti Dibooking</th>
                                <th>Stok Semasa</th>
                                <th>Kuantiti Dipulangkan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($appointmentItems as $appointmentItem)
                                @php
                                    $appointmentItemId = $appointmentItem->appointment_item_id
                                        ?? $appointmentItem->id
                                        ?? $appointmentItem->item_id
                                        ?? $loop->index;

                                    $bookedQuantity = $appointmentItem->booked_quantity
                                        ?? $appointmentItem->quantity
                                        ?? 0;

                                    $currentQuantity = $appointmentItem->current_quantity
                                        ?? 0;
                                @endphp

                                <tr>
                                    <td>
                                        <strong>{{ $appointmentItem->item_name ?? '-' }}</strong>
                                    </td>

                                    <td>{{ $appointmentItem->category_name ?? '-' }}</td>

                                    <td>{{ $bookedQuantity }}</td>

                                    <td>{{ $currentQuantity }}</td>

                                    <td>
                                        <input 
                                            type="hidden"
                                            id="returned_quantity_hidden_{{ $appointmentItemId }}"
                                            name="returned_quantity[{{ $appointmentItemId }}]"
                                            value="{{ old('returned_quantities.' . $appointmentItemId, old('returned_quantity.' . $appointmentItemId, $bookedQuantity)) }}"
                                        >

                                        <input 
                                            type="number" 
                                            name="returned_quantities[{{ $appointmentItemId }}]" 
                                            min="0"
                                            max="{{ $bookedQuantity }}"
                                            value="{{ old('returned_quantities.' . $appointmentItemId, old('returned_quantity.' . $appointmentItemId, $bookedQuantity)) }}"
                                            required
                                            oninput="document.getElementById('returned_quantity_hidden_{{ $appointmentItemId }}').value = this.value;"
                                        >
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div style="margin-top: 22px;">
                    <div class="form-row">
                        <label>Tarikh Pemulangan Barang Sebenar</label>

                        <input 
                            type="date" 
                            name="completed_on" 
                            value="{{ old('completed_on', date('Y-m-d')) }}"
                            required
                        >
                    </div>

                    <div class="form-row">
                        <label>Catatan Admin</label>

                        <textarea 
                            name="completion_notes" 
                            placeholder="Contoh: Semua barang dipulangkan dalam keadaan baik."
                        >{{ old('completion_notes') }}</textarea>
                    </div>
                </div>

                <div class="action-row">
                    <a href="/admin/appointments" class="btn back-btn">
                        Back
                    </a>

                    <button type="submit" class="btn complete-btn">
                        MARK AS COMPLETED
                    </button>
                </div>
            </div>
        </div>
    </form>

</div>

</body>
</html>