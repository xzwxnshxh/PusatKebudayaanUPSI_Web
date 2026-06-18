<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengurusan Temu Janji</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #eef3fb;
            color: #111827;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 270px;
            background: linear-gradient(180deg, #123f84, #1d2f78);
            color: white;
            padding: 24px 18px;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 9999;
        }

        .admin-box {
            text-align: center;
            padding-bottom: 24px;
            border-bottom: 1px solid rgba(255,255,255,0.22);
            margin-bottom: 24px;
            cursor: pointer;
        }

        .admin-logo {
            width: 74px;
            height: 74px;
            border-radius: 50%;
            background: white;
            color: #123f84;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            margin: 0 auto 12px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.18);
        }

        .admin-box h2 {
            margin: 0;
            font-size: 24px;
            letter-spacing: 1px;
        }

        .admin-box p {
            margin: 7px 0 0;
            font-size: 13px;
            line-height: 1.4;
            color: rgba(255,255,255,0.85);
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            text-decoration: none;
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 10px;
            font-size: 15px;
            font-weight: 600;
        }

        .menu a:hover,
        .menu a.active {
            background: rgba(255,255,255,0.17);
        }

        .menu .logout {
            margin-top: 28px;
            background: rgba(255,255,255,0.12);
        }

        .menu .logout:hover {
            background: #dc2626;
        }

        .main {
            margin-left: 270px;
            width: calc(100% - 270px);
            padding: 26px 34px;
        }

        .topbar {
            background: white;
            border-radius: 18px;
            padding: 18px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 8px 22px rgba(15,23,42,0.06);
            margin-bottom: 28px;
        }

        .topbar h1 {
            margin: 0;
            font-size: 30px;
            color: #123f84;
        }

        .topbar p {
            margin: 6px 0 0;
            color: #64748b;
            font-size: 14px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #111827;
            font-weight: bold;
            padding: 8px 12px;
            border-radius: 14px;
            text-decoration: none;
        }

        .topbar-right:hover {
            background: #f1f5f9;
        }

        .admin-small-logo {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-weight: bold;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-weight: bold;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 22px;
            margin-bottom: 28px;
        }

        .summary-card {
            position: relative;
            overflow: hidden;
            border-radius: 22px;
            padding: 24px;
            min-height: 165px;
            box-shadow: 0 14px 32px rgba(15,23,42,0.09);
            border: 1px solid rgba(226,232,240,0.9);
            background: white;
        }

        .summary-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(255,255,255,0.45));
            z-index: 1;
        }

        .summary-card::after {
            content: "";
            position: absolute;
            right: -28px;
            top: -28px;
            width: 115px;
            height: 115px;
            border-radius: 50%;
            opacity: 0.8;
            z-index: 1;
        }

        .summary-content {
            position: relative;
            z-index: 2;
        }

        .summary-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 22px;
        }

        .summary-title {
            margin: 0;
            color: #334155;
            font-size: 17px;
            font-weight: 800;
        }

        .summary-icon {
            width: 46px;
            height: 46px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            background: rgba(255,255,255,0.75);
            box-shadow: 0 8px 20px rgba(15,23,42,0.08);
        }

        .summary-number {
            font-size: 44px;
            font-weight: 900;
            color: #0f172a;
            line-height: 1;
            margin-bottom: 12px;
        }

        .summary-desc {
            margin: 0;
            color: #526581;
            font-weight: bold;
            font-size: 14px;
            line-height: 1.45;
        }

        .summary-line {
            width: 58px;
            height: 5px;
            border-radius: 999px;
            margin-top: 16px;
        }

        .pending-card {
            background: linear-gradient(135deg, #fff7d6, #ffffff);
        }

        .pending-card::after {
            background: #fde68a;
        }

        .pending-card .summary-line {
            background: #f59e0b;
        }

        .confirmed-card {
            background: linear-gradient(135deg, #dcfce7, #ffffff);
        }

        .confirmed-card::after {
            background: #bbf7d0;
        }

        .confirmed-card .summary-line {
            background: #22c55e;
        }

        .not-returned-card {
            background: linear-gradient(135deg, #ffedd5, #ffffff);
        }

        .not-returned-card::after {
            background: #fdba74;
        }

        .not-returned-card .summary-line {
            background: #f97316;
        }

        .cancelled-card {
            background: linear-gradient(135deg, #fee2e2, #ffffff);
        }

        .cancelled-card::after {
            background: #fecaca;
        }

        .cancelled-card .summary-line {
            background: #ef4444;
        }

        .completed-card {
            background: linear-gradient(135deg, #dbeafe, #ffffff);
        }

        .completed-card::after {
            background: #bfdbfe;
        }

        .completed-card .summary-line {
            background: #3b82f6;
        }

        .appointment-section {
            background: white;
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 8px 22px rgba(15,23,42,0.07);
            margin-bottom: 26px;
        }

        .item-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            gap: 15px;
        }

        .item-top h2 {
            margin: 0;
            font-size: 26px;
            color: #111827;
        }

        .item-top p {
            margin: 6px 0 0;
            color: #64748b;
            font-size: 14px;
        }

        .filter-row {
            display: flex;
            gap: 12px;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .filter-form {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        .search-input {
            width: 330px;
            padding: 13px 14px;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            font-size: 14px;
            outline: none;
        }

        .search-input:focus {
            border-color: #174894;
            box-shadow: 0 0 0 3px rgba(23,72,148,0.12);
        }

        .status-select {
            padding: 13px 14px;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            font-size: 14px;
            outline: none;
            min-width: 180px;
        }

        .filter-btn {
            padding: 13px 18px;
            background: #174894;
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .filter-btn:hover {
            background: #123f84;
        }

        .delete-selected-btn {
            padding: 13px 20px;
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .delete-selected-btn:hover {
            background: #b91c1c;
        }

        .select-info {
            display: none;
            margin-bottom: 15px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            padding: 12px 15px;
            border-radius: 12px;
            font-weight: bold;
        }

        .select-info.active {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .select-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .select-all-btn {
            border: none;
            background: #174894;
            color: white;
            padding: 9px 14px;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
        }

        .cancel-select-btn {
            border: none;
            background: #64748b;
            color: white;
            padding: 9px 14px;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
        }

        .confirm-delete-btn {
            border: none;
            background: #cbd5e1;
            color: white;
            padding: 9px 14px;
            border-radius: 10px;
            font-weight: bold;
            cursor: not-allowed;
        }

        .confirm-delete-btn.active {
            background: #dc2626;
            cursor: pointer;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: 14px;
        }

        table {
            width: 100%;
            min-width: 1050px;
            border-collapse: collapse;
            table-layout: fixed;
        }

        th {
            background: #123f84;
            color: white;
            padding: 15px;
            text-align: left;
            font-size: 14px;
            white-space: nowrap;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
            color: #334155;
            vertical-align: middle;
        }

        tr:hover {
            background: #f8fafc;
        }

        tr.selected {
            background: #eff6ff !important;
            outline: 2px solid #93c5fd;
        }

        .col-no {
            width: 90px;
        }

        .col-name {
            width: 240px;
        }

        .col-phone {
            width: 190px;
        }

        .col-date {
            width: 190px;
        }

        .col-status {
            width: 190px;
        }

        .col-action {
            width: 260px;
        }

        .no-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .select-check-wrap {
            display: none;
        }

        body.select-mode .select-check-wrap {
            display: inline-flex;
        }

        .row-checkbox {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }

        .client-name-cell {
            cursor: pointer;
            user-select: none;
        }

        .client-name {
            font-weight: bold;
            color: #123f84;
            display: inline-block;
            line-height: 1.4;
        }

        .client-name-hint {
            display: none;
            color: #64748b;
            font-size: 11px;
            margin-top: 4px;
        }

        body.select-mode .client-name-hint {
            display: block;
        }

        .status-badge {
            padding: 7px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
            white-space: nowrap;
        }

        .pending {
            background: #fef3c7;
            color: #92400e;
        }

        .confirmed {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .not-returned {
            background: #ffedd5;
            color: #c2410c;
        }

        .cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .completed {
            background: #dcfce7;
            color: #166534;
        }

        .action-wrapper {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .view-btn,
        .complete-btn {
            display: inline-block;
            padding: 8px 12px;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
            white-space: nowrap;
        }

        .view-btn {
            background: #0ea5e9;
        }

        .view-btn:hover {
            background: #0284c7;
        }

        .complete-btn {
            background: #16a34a;
        }

        .complete-btn:hover {
            background: #15803d;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #64748b;
            background: #f8fafc;
            border-radius: 14px;
            border: 1px dashed #cbd5e1;
        }

        @media (max-width: 1000px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .layout {
                flex-direction: column;
            }

            .main {
                margin-left: 0;
                width: 100%;
                padding: 18px;
            }

            .summary-grid {
                grid-template-columns: 1fr;
            }

            .filter-row,
            .filter-form,
            .item-top,
            .topbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .search-input,
            .status-select,
            .filter-btn,
            .delete-selected-btn {
                width: 100%;
            }

            .select-info.active {
                align-items: stretch;
            }

            .select-actions,
            .select-all-btn,
            .cancel-select-btn,
            .confirm-delete-btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <aside class="sidebar">

        <a href="/admin/profile" style="text-decoration: none; color: white;">
            <div class="admin-box">
                <div class="admin-logo">👨‍💼</div>
                <h2>{{ strtoupper($adminName ?? 'Admin') }}</h2>
                <p>Sistem Sewaan Pusat Kebudayaan UPSI</p>
            </div>
        </a>

        <nav class="menu">
            <a href="/admin/dashboard">🏠 Dashboard</a>
            <a href="/admin/items">📦 Pengurusan Barangan</a>
            <a href="/admin/appointments" class="active">📅 Pengurusan Temu Janji</a>
           <a href="/admin/rental-records">📄 Rekod Sewaan</a>
           <a href="/admin/appointment-records">🗂️ Rekod Temu Janji</a>
            <a 
    href="/admin/logout" 
    class="logout"
    onclick="return confirmLogout(event);"
>
    🚪 Logout
</a>
        </nav>

    </aside>

    <main class="main">

        <div class="topbar">
            <div>
                <h1>Pengurusan Temu Janji</h1>
                <p>Semak dan urus senarai temu janji sewaan daripada pelanggan.</p>
            </div>

            <a href="/admin/profile" class="topbar-right">
                <strong>{{ $adminName ?? 'Admin' }}</strong>
                <div class="admin-small-logo">👨‍💼</div>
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

        <div class="summary-grid">
            <div class="summary-card pending-card">
                <div class="summary-content">
                    <div class="summary-top">
                        <h3 class="summary-title">Pending</h3>
                        <div class="summary-icon">⏳</div>
                    </div>
                    <div class="summary-number">{{ $pendingCount ?? 0 }}</div>
                    <p class="summary-desc">Temu janji yang masih menunggu tindakan admin.</p>
                    <div class="summary-line"></div>
                </div>
            </div>

            <div class="summary-card confirmed-card">
                <div class="summary-content">
                    <div class="summary-top">
                        <h3 class="summary-title">Confirmed</h3>
                        <div class="summary-icon">✅</div>
                    </div>
                    <div class="summary-number">{{ $confirmedCount ?? 0 }}</div>
                    <p class="summary-desc">Temu janji yang telah disahkan oleh admin.</p>
                    <div class="summary-line"></div>
                </div>
            </div>

            <div class="summary-card not-returned-card">
                <div class="summary-content">
                    <div class="summary-top">
                        <h3 class="summary-title">Not Returned</h3>
                        <div class="summary-icon">📦</div>
                    </div>
                    <div class="summary-number">{{ $notReturnedCount ?? 0 }}</div>
                    <p class="summary-desc">Barang telah disewa tetapi belum dipulangkan.</p>
                    <div class="summary-line"></div>
                </div>
            </div>

            <div class="summary-card cancelled-card">
                <div class="summary-content">
                    <div class="summary-top">
                        <h3 class="summary-title">Cancelled</h3>
                        <div class="summary-icon">❌</div>
                    </div>
                    <div class="summary-number">{{ $cancelledCount ?? 0 }}</div>
                    <p class="summary-desc">Temu janji yang telah dibatalkan dalam sistem.</p>
                    <div class="summary-line"></div>
                </div>
            </div>

            <div class="summary-card completed-card">
                <div class="summary-content">
                    <div class="summary-top">
                        <h3 class="summary-title">Completed</h3>
                        <div class="summary-icon">📌</div>
                    </div>
                    <div class="summary-number">{{ $completedCount ?? 0 }}</div>
                    <p class="summary-desc">Temu janji yang telah selesai dilaksanakan.</p>
                    <div class="summary-line"></div>
                </div>
            </div>
        </div>

        <section class="appointment-section">

            <div class="item-top">
                <div>
                    <h2>Senarai Temu Janji</h2>
                    <p>Tekan lama pada nama pelanggan untuk memilih dan memadam temu janji.</p>
                </div>
            </div>

            <div class="filter-row">
                <form action="/admin/appointments" method="GET" class="filter-form">
                    <input 
                        type="text" 
                        name="search" 
                        class="search-input" 
                        placeholder="Carian Temu Janji..." 
                        value="{{ $search ?? '' }}"
                    >

                    <select name="status" class="status-select">
                        <option value="all" {{ ($selectedStatus ?? 'all') == 'all' ? 'selected' : '' }}>Semua Status</option>
                        <option value="Pending" {{ ($selectedStatus ?? '') == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Confirmed" {{ ($selectedStatus ?? '') == 'Confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="Cancelled" {{ ($selectedStatus ?? '') == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                        <option value="Completed" {{ ($selectedStatus ?? '') == 'Completed' ? 'selected' : '' }}>Completed</option>
                    </select>

                    <button type="submit" class="filter-btn">
                        Tapis Senarai
                    </button>
                </form>

                <button 
                    type="button" 
                    class="delete-selected-btn" 
                    id="startSelectButton" 
                    onclick="openSelectMode()"
                >
                    Archive
                </button>
            </div>

            <div class="select-info" id="selectInfo">
                <span id="selectedCountText">0 temu janji dipilih</span>

                <div class="select-actions">
                    <button type="button" class="select-all-btn" onclick="selectAllRows()">
                        Select All
                    </button>

                    <button type="button" class="cancel-select-btn" onclick="cancelSelectMode()">
                        Cancel
                    </button>

                    <button type="button" class="confirm-delete-btn" id="deleteButton" onclick="submitDeleteForm()" disabled>
                        Archive Selected
                    </button>
                </div>
            </div>

            <form action="/admin/appointments/bulk-delete" method="POST" id="deleteForm">
                @csrf
                @method('DELETE')

                <div class="table-wrapper">
                    <table>
                        <colgroup>
                            <col class="col-no">
                            <col class="col-name">
                            <col class="col-phone">
                            <col class="col-date">
                            <col class="col-status">
                            <col class="col-action">
                        </colgroup>

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Pelanggan</th>
                                <th>Nombor Telefon</th>
                                <th>Tarikh Temu Janji</th>
                                <th>Status Temu Janji</th>
                                <th>Tindakan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($appointments as $appointment)
                                @php
                                    $phone = $appointment->phone_number ?? $appointment->phone ?? '-';

                                    $date = $appointment->pickup_date
                                        ? \Carbon\Carbon::parse($appointment->pickup_date)->format('d/m/Y')
                                        : '-';

                                    $statusText = strtolower(trim($appointment->status ?? ''));
                                    $hasRentalUpdateForComplete = !empty($appointment->has_rental_record);
                                    $expectedReturnDateValue = $appointment->return_date ?? null;
                                    $isOverdueReturn = false;

                                    if (!empty($expectedReturnDateValue)) {
                                        try {
                                            $isOverdueReturn = \Carbon\Carbon::parse($expectedReturnDateValue)
                                                ->startOfDay()
                                                ->lt(\Carbon\Carbon::today());
                                        } catch (\Exception $e) {
                                            $isOverdueReturn = false;
                                        }
                                    }

                                    $isNotReturned = $statusText === 'confirmed' && $hasRentalUpdateForComplete && $isOverdueReturn;

                                    $statusClass = 'pending';

                                    if ($isNotReturned) {
                                        $statusClass = 'not-returned';
                                    } elseif ($statusText === 'confirmed') {
                                        $statusClass = 'confirmed';
                                    } elseif ($statusText === 'cancelled') {
                                        $statusClass = 'cancelled';
                                    } elseif ($statusText === 'completed') {
                                        $statusClass = 'completed';
                                    }

                                    $displayStatus = $isNotReturned
                                        ? 'Not Returned'
                                        : ($appointment->status ?? '-');

                                    $canMarkCompleted = $statusText === 'confirmed' && $hasRentalUpdateForComplete;
                                @endphp

                                <tr class="appointment-row" onclick="toggleRowIfSelectMode(this)">
                                    <td>
                                        <div class="no-cell">
                                            <span class="select-check-wrap">
                                                <input 
                                                    type="checkbox" 
                                                    name="appointment_ids[]" 
                                                    value="{{ $appointment->id }}" 
                                                    class="row-checkbox"
                                                    onclick="event.stopPropagation(); updateCheckboxSelection(this);"
                                                >
                                            </span>

                                            <span>{{ $loop->iteration }}</span>
                                        </div>
                                    </td>

                                    <td 
                                        class="client-name-cell"
                                        onmousedown="startNameLongPress(this.closest('tr'))"
                                        onmouseup="cancelNameLongPress()"
                                        onmouseleave="cancelNameLongPress()"
                                        ontouchstart="startNameLongPress(this.closest('tr'))"
                                        ontouchend="cancelNameLongPress()"
                                    >
                                        <span class="client-name">
                                            {{ $appointment->client_name ?? '-' }}
                                        </span>
                                        <div class="client-name-hint">Klik baris untuk pilih / batal pilih</div>
                                    </td>

                                    <td>{{ $phone }}</td>

                                    <td>{{ $date }}</td>

                                    <td>
                                        <span class="status-badge {{ $statusClass }}">
                                            {{ $displayStatus }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="action-wrapper" onclick="event.stopPropagation();">
                                            <a href="/admin/appointments/{{ $appointment->id }}" class="view-btn">
                                                View
                                            </a>

                                            @if($canMarkCompleted)
                                                <a href="/admin/appointments/{{ $appointment->id }}/complete" class="complete-btn">
                                                    Mark as Completed
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="empty">
                                        Tiada temu janji ditemui.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </form>

        </section>

    </main>

</div>

<script>
    let selectMode = false;
    let longPressTimer = null;

    function startNameLongPress(row) {
        longPressTimer = setTimeout(function () {
            openSelectMode();
            selectRow(row, true);
        }, 600);
    }

    function cancelNameLongPress() {
        clearTimeout(longPressTimer);
    }

    function openSelectMode() {
        selectMode = true;

        document.body.classList.add('select-mode');
        document.getElementById('selectInfo').classList.add('active');
        document.getElementById('startSelectButton').style.display = 'none';

        updateDeleteButton();
    }

    function cancelSelectMode() {
        selectMode = false;

        document.body.classList.remove('select-mode');
        document.getElementById('selectInfo').classList.remove('active');
        document.getElementById('startSelectButton').style.display = 'inline-block';

        const rows = document.querySelectorAll('.appointment-row');
        const checkboxes = document.querySelectorAll('.row-checkbox');

        rows.forEach(function(row) {
            row.classList.remove('selected');
        });

        checkboxes.forEach(function(checkbox) {
            checkbox.checked = false;
        });

        updateDeleteButton();
    }

    function toggleRowIfSelectMode(row) {
        if (!selectMode) {
            return;
        }

        const checkbox = row.querySelector('.row-checkbox');
        checkbox.checked = !checkbox.checked;

        updateCheckboxSelection(checkbox);
    }

    function selectRow(row, shouldSelect) {
        const checkbox = row.querySelector('.row-checkbox');

        checkbox.checked = shouldSelect;

        updateCheckboxSelection(checkbox);
    }

    function updateCheckboxSelection(checkbox) {
        const row = checkbox.closest('tr');

        if (checkbox.checked) {
            row.classList.add('selected');
        } else {
            row.classList.remove('selected');
        }

        updateDeleteButton();
    }

    function updateDeleteButton() {
        const checkedBoxes = document.querySelectorAll('.row-checkbox:checked');
        const deleteButton = document.getElementById('deleteButton');
        const selectedCountText = document.getElementById('selectedCountText');

        selectedCountText.textContent = checkedBoxes.length + ' temu janji dipilih';

        if (checkedBoxes.length > 0) {
            deleteButton.disabled = false;
            deleteButton.classList.add('active');
        } else {
            deleteButton.disabled = true;
            deleteButton.classList.remove('active');
        }
    }

    function selectAllRows() {
        openSelectMode();

        const rows = document.querySelectorAll('.appointment-row');
        const checkboxes = document.querySelectorAll('.row-checkbox');

        rows.forEach(function(row) {
            row.classList.add('selected');
        });

        checkboxes.forEach(function(checkbox) {
            checkbox.checked = true;
        });

        updateDeleteButton();
    }

    function submitDeleteForm() {
        const checkedBoxes = document.querySelectorAll('.row-checkbox:checked');

        if (checkedBoxes.length === 0) {
            alert('Sila pilih temu janji yang ingin diarkibkan.');
            return;
        }

        if (confirm('Archive hanya sembunyikan temu janji Completed/Cancelled daripada Pengurusan Temu Janji. Data kekal di Rekod Sewaan, Rekod Temu Janji dan Supabase. Teruskan?')) {
            document.getElementById('deleteForm').submit();
        }
    }

    function confirmLogout(event) {
    const confirmAction = confirm("Adakah anda pasti mahu log out daripada sistem?");

    if (!confirmAction) {
        event.preventDefault();
        return false;
    }

    return true;
}
</script>

</body>
</html>
