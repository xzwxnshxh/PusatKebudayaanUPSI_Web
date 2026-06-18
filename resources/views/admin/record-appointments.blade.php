<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekod Temu Janji</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #eef3fb;
            color: #0f172a;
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
            overflow-y: auto;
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
            padding: 24px 32px;
        }

        .topbar {
            background: white;
            border-radius: 20px;
            padding: 20px 26px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 10px 26px rgba(15,23,42,0.07);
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
            font-size: 14px;
        }

        .admin-mini {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: bold;
            color: #111827;
            text-decoration: none;
        }

        .admin-mini-icon {
            width: 42px;
            height: 42px;
            background: #f1f5f9;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .period-tabs {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .period-tabs a {
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 999px;
            background: white;
            color: #123f84;
            font-weight: bold;
            border: 1px solid #dbeafe;
            box-shadow: 0 6px 16px rgba(15,23,42,0.05);
        }

        .period-tabs a.active {
            background: #123f84;
            color: white;
        }

        .period-filter-card {
            background: white;
            border-radius: 18px;
            padding: 16px 20px;
            box-shadow: 0 10px 26px rgba(15,23,42,0.06);
            border: 1px solid #e5e7eb;
            margin-bottom: 22px;
        }

        .period-filter-form {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
        }

        .period-filter-form input,
        .period-filter-form select {
            height: 46px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            padding: 8px 14px;
            background: #f8fafc;
            font-size: 14px;
            min-width: 180px;
        }

        .period-filter-form button {
            height: 46px;
            border: none;
            background: #123f84;
            color: white;
            border-radius: 12px;
            padding: 0 20px;
            font-weight: bold;
            cursor: pointer;
        }

        .period-title-text {
            color: #475569;
            font-size: 14px;
            font-weight: bold;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 13px 16px;
            border-radius: 12px;
            line-height: 1.35;
        }

        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 24px;
        }

        .kpi-card {
            background: white;
            border-radius: 18px;
            padding: 20px;
            box-shadow: 0 10px 26px rgba(15,23,42,0.07);
            border: 1px solid #e5e7eb;
            position: relative;
            overflow: hidden;
            min-height: 145px;
        }

        .kpi-card::after {
            content: "";
            width: 88px;
            height: 88px;
            border-radius: 50%;
            position: absolute;
            right: -20px;
            top: -26px;
            opacity: 0.55;
        }

        .kpi-blue::after {
            background: #bfdbfe;
        }

        .kpi-red::after {
            background: #fecaca;
        }

        .kpi-green::after {
            background: #bbf7d0;
        }

        .kpi-gold::after {
            background: #fde68a;
        }

        .kpi-label {
            color: #64748b;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            position: relative;
            z-index: 2;
        }

        .kpi-number {
            font-size: 31px;
            font-weight: 900;
            color: #0f172a;
            margin-bottom: 8px;
            line-height: 1.2;
            position: relative;
            z-index: 2;
        }

        .kpi-sub {
            color: #526581;
            font-weight: bold;
            font-size: 13px;
            line-height: 1.45;
            position: relative;
            z-index: 2;
        }

        .chart-grid {
            display: grid;
            grid-template-columns: 0.85fr 1.15fr;
            gap: 22px;
            margin-bottom: 24px;
        }

        .chart-card,
        .table-card {
            background: white;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 12px 28px rgba(15,23,42,0.08);
            border: 1px solid #e5e7eb;
            overflow: hidden;
        }

        .chart-card.professional {
            position: relative;
        }

        .chart-card.professional::before {
            content: "";
            position: absolute;
            inset: 0 0 auto 0;
            height: 5px;
            background: linear-gradient(90deg, #123f84, #22c55e, #ef4444);
        }

        .card-title {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 18px;
            gap: 14px;
        }

        .card-title h2 {
            margin: 0;
            color: #123f84;
            font-size: 22px;
            line-height: 1.2;
        }

       .card-title span {
    color: #64748b;
    font-size: 13px;
    font-weight: 500;
    line-height: 1.4;
    text-align: right;
}

.chart-period-label {
    color: #526581;
    font-size: 13px;
    font-weight: 500 !important;
    line-height: 1.4;
    text-align: right;
    max-width: 220px;
}

        .chart-title-clean {
            align-items: flex-start;
        }

        .chart-subtitle {
            margin-top: 6px;
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.45;
        }

        .chart-subtitle strong {
            color: #475569;
            font-weight: 800;
        }

        .chart-canvas-box {
            height: 320px;
            position: relative;
        }

        .status-chart-layout {
            display: grid;
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .status-summary-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .mini-status-card {
            border-radius: 16px;
            padding: 14px 15px;
            border: 1px solid #e5e7eb;
            background: #f8fafc;
        }

        .mini-status-card .mini-label {
            font-size: 12px;
            color: #64748b;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .mini-status-card .mini-value {
            font-size: 24px;
            font-weight: 900;
            color: #0f172a;
        }

        .mini-status-card.completed {
            background: linear-gradient(135deg, #f0fdf4, #ffffff);
            border-color: #bbf7d0;
        }

        .mini-status-card.cancelled {
            background: linear-gradient(135deg, #fef2f2, #ffffff);
            border-color: #fecaca;
        }

        .legend-dot {
            display: inline-block;
            width: 9px;
            height: 9px;
            border-radius: 999px;
            margin-right: 6px;
        }

        .dot-green {
            background: #16a34a;
        }

        .dot-red {
            background: #dc2626;
        }

        .filter-row {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
            margin-bottom: 22px;
        }

        .filter-row input,
        .filter-row select {
            padding: 13px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            background: #f8fafc;
            font-size: 14px;
            outline: none;
            height: 52px;
        }

        .filter-row input[type="text"] {
            width: 310px;
        }

        .filter-row button {
            background: #123f84;
            color: white;
            border: none;
            padding: 13px 20px;
            border-radius: 12px;
            font-weight: bold;
            cursor: pointer;
            height: 52px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: 14px;
        }

        table {
            width: 100%;
            min-width: 1320px;
            border-collapse: collapse;
            table-layout: fixed;
        }

        th {
            background: #123f84;
            color: white;
            padding: 12px 13px;
            text-align: left;
            font-size: 13px;
            white-space: normal;
            line-height: 1.25;
        }

        td {
            padding: 12px 13px;
            border-bottom: 1px solid #e5e7eb;
            color: #334155;
            font-size: 13px;
            vertical-align: middle;
            line-height: 1.3;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .name-text {
            color: #123f84;
            font-weight: bold;
        }

        .status-badge {
            display: inline-flex;
            min-width: 96px;
            height: 34px;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            font-weight: bold;
            font-size: 12px;
            padding: 0 14px;
            white-space: nowrap;
        }

        .status-completed {
            background: #dcfce7;
            color: #166534;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .view-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #0ea5e9;
            color: white;
            padding: 9px 15px;
            border-radius: 9px;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
        }

        .empty-row {
            text-align: center;
            padding: 32px;
            color: #64748b;
            font-weight: bold;
        }

        @media(max-width: 1000px) {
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

            .topbar,
            .card-title {
                flex-direction: column;
                align-items: flex-start;
            }

            .kpi-grid,
            .chart-grid,
            .status-summary-row {
                grid-template-columns: 1fr;
            }

            .filter-row input,
            .filter-row select,
            .filter-row button,
            .period-filter-form input,
            .period-filter-form select,
            .period-filter-form button {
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
            <a href="/admin/appointments">📅 Pengurusan Temu Janji</a>
            <a href="/admin/rental-records">📄 Rekod Sewaan</a>
            <a href="/admin/appointment-records" class="active">🗂️ Rekod Temu Janji</a>
           <a 
    href="/admin/logout" 
    class="logout"
    onclick="return confirmLogout(event);"
>
    🚪 Logout
</a>
    </aside>

    <main class="main">

        <div class="topbar">
            <div>
                <h1>Rekod Temu Janji</h1>
                <p>Analisis dan sejarah temu janji yang telah dibatalkan atau selesai dilaksanakan.</p>
            </div>

            <a href="/admin/profile" class="admin-mini">
                <span>{{ strtoupper($adminName ?? 'Admin') }}</span>
                <div class="admin-mini-icon">👨‍💼</div>
            </a>
        </div>

        <div class="period-tabs">
            <a href="/admin/appointment-records?period=daily&date={{ $dateInputValue }}&week={{ $weekInputValue }}&month={{ $monthInputValue }}&year={{ $yearInputValue }}&search={{ urlencode($search) }}&status={{ $selectedStatus }}&client_type={{ urlencode($selectedClientType) }}" class="{{ $period == 'daily' ? 'active' : '' }}">Harian</a>

            <a href="/admin/appointment-records?period=weekly&date={{ $dateInputValue }}&week={{ $weekInputValue }}&month={{ $monthInputValue }}&year={{ $yearInputValue }}&search={{ urlencode($search) }}&status={{ $selectedStatus }}&client_type={{ urlencode($selectedClientType) }}" class="{{ $period == 'weekly' ? 'active' : '' }}">Mingguan</a>

            <a href="/admin/appointment-records?period=monthly&date={{ $dateInputValue }}&week={{ $weekInputValue }}&month={{ $monthInputValue }}&year={{ $yearInputValue }}&search={{ urlencode($search) }}&status={{ $selectedStatus }}&client_type={{ urlencode($selectedClientType) }}" class="{{ $period == 'monthly' ? 'active' : '' }}">Bulanan</a>

            <a href="/admin/appointment-records?period=yearly&date={{ $dateInputValue }}&week={{ $weekInputValue }}&month={{ $monthInputValue }}&year={{ $yearInputValue }}&search={{ urlencode($search) }}&status={{ $selectedStatus }}&client_type={{ urlencode($selectedClientType) }}" class="{{ $period == 'yearly' ? 'active' : '' }}">Tahunan</a>
        </div>

        <div class="period-filter-card">
            <form method="GET" action="/admin/appointment-records" class="period-filter-form">
                <input type="hidden" name="period" value="{{ $period }}">
                <input type="hidden" name="search" value="{{ $search }}">
                <input type="hidden" name="status" value="{{ $selectedStatus }}">
                <input type="hidden" name="client_type" value="{{ $selectedClientType }}">

                @if($period == 'daily')
                    <input type="date" name="date" value="{{ $dateInputValue }}">
                    <input type="hidden" name="week" value="{{ $weekInputValue }}">
                    <input type="hidden" name="month" value="{{ $monthInputValue }}">
                    <input type="hidden" name="year" value="{{ $yearInputValue }}">
                @endif

                @if($period == 'weekly')
                    <input type="week" name="week" value="{{ $weekInputValue }}">
                    <input type="hidden" name="date" value="{{ $dateInputValue }}">
                    <input type="hidden" name="month" value="{{ $monthInputValue }}">
                    <input type="hidden" name="year" value="{{ $yearInputValue }}">
                @endif

                @if($period == 'monthly')
                    <input type="month" name="month" value="{{ $monthInputValue }}">
                    <input type="hidden" name="date" value="{{ $dateInputValue }}">
                    <input type="hidden" name="week" value="{{ $weekInputValue }}">
                    <input type="hidden" name="year" value="{{ $yearInputValue }}">
                @endif

                @if($period == 'yearly')
                    <select name="year">
                        @for($year = now()->year; $year >= now()->year - 5; $year--)
                            <option value="{{ $year }}" {{ $yearInputValue == $year ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endfor
                    </select>
                    <input type="hidden" name="date" value="{{ $dateInputValue }}">
                    <input type="hidden" name="week" value="{{ $weekInputValue }}">
                    <input type="hidden" name="month" value="{{ $monthInputValue }}">
                @endif

                <button type="submit">Papar</button>

                <span class="period-title-text">{{ $periodTitle }}</span>
            </form>
        </div>

        <div class="kpi-grid">
            <div class="kpi-card kpi-blue">
                <div class="kpi-label">Jumlah Rekod</div>
                <div class="kpi-number">{{ $totalRecords }}</div>
                <div class="kpi-sub">
    <div>Cancelled + Completed untuk</div>
    <div>{{ $periodTitle }}</div>
</div>
            </div>

            <div class="kpi-card kpi-red">
                <div class="kpi-label">Cancelled</div>
                <div class="kpi-number">{{ $cancelledCount }}</div>
                <div class="kpi-sub">{{ $cancelledRate }}% daripada jumlah rekod</div>
            </div>

            <div class="kpi-card kpi-green">
                <div class="kpi-label">Completed</div>
                <div class="kpi-number">{{ $completedCount }}</div>
                <div class="kpi-sub">{{ $completedRate }}% daripada jumlah rekod</div>
            </div>

            <div class="kpi-card kpi-gold">
                <div class="kpi-label">Kadar Selesai</div>
                <div class="kpi-number">{{ $completedRate }}%</div>
                <div class="kpi-sub">Peratus temu janji yang berjaya</div>
            </div>
        </div>

        <div class="chart-grid">
            <div class="chart-card professional">
                <div class="card-title">
    <div>
        <h2>Status Temu Janji</h2>
        <div class="chart-subtitle">
            Ringkasan status mengikut tempoh
        </div>
    </div>

    <span class="chart-period-label">{{ $periodTitle }}</span>
</div>

                <div class="status-chart-layout">
                    <div class="chart-canvas-box">
                        <canvas id="statusChart"></canvas>
                    </div>

                    <div class="status-summary-row">
                        <div class="mini-status-card completed">
                            <div class="mini-label">
                                <span class="legend-dot dot-green"></span>Completed
                            </div>
                            <div class="mini-value">{{ $completedCount }}</div>
                        </div>

                        <div class="mini-status-card cancelled">
                            <div class="mini-label">
                                <span class="legend-dot dot-red"></span>Cancelled
                            </div>
                            <div class="mini-value">{{ $cancelledCount }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="chart-card professional">
                <div class="card-title">
                    <div>
                        <h2>Trend Temu Janji</h2>
                        <div class="chart-subtitle">Perbandingan Completed dan Cancelled mengikut tempoh</div>
                    </div>
                    <span>{{ $periodTitle }}</span>
                </div>

                <div class="chart-canvas-box">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div style="background:#dcfce7; border:1px solid #86efac; color:#166534; padding:14px 18px; border-radius:14px; font-weight:800; margin-bottom:16px;">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div style="background:#fee2e2; border:1px solid #fca5a5; color:#991b1b; padding:14px 18px; border-radius:14px; font-weight:800; margin-bottom:16px;">
                {{ session('error') }}
            </div>
        @endif

        <div class="table-card">
            <div class="card-title">
                <h2>Senarai Rekod Temu Janji</h2>
                <span>{{ $tableRecords->count() }} rekod dipaparkan</span>
            </div>

            <form method="GET" action="/admin/appointment-records" class="filter-row">
                <input type="hidden" name="period" value="{{ $period }}">
                <input type="hidden" name="date" value="{{ $dateInputValue }}">
                <input type="hidden" name="week" value="{{ $weekInputValue }}">
                <input type="hidden" name="month" value="{{ $monthInputValue }}">
                <input type="hidden" name="year" value="{{ $yearInputValue }}">

                <input
                    type="text"
                    name="search"
                    placeholder="Cari nama pelanggan / telefon / no matrik / jurusan / no pekerja / PTJ..."
                    value="{{ $search }}"
                >

                <select name="status">
                    <option value="all" {{ $selectedStatus == 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="Completed" {{ $selectedStatus == 'Completed' ? 'selected' : '' }}>Completed</option>
                    <option value="Cancelled" {{ $selectedStatus == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>

                <select name="client_type">
                    <option value="all" {{ $selectedClientType == 'all' ? 'selected' : '' }}>Semua Jenis Pelanggan</option>

                    @foreach($clientTypes as $clientType)
                        <option value="{{ $clientType }}" {{ $selectedClientType == $clientType ? 'selected' : '' }}>
                            {{ $clientType }}
                        </option>
                    @endforeach
                </select>

                <button type="submit">Tapis Rekod</button>
            </form>

            <div style="display:flex; gap:12px; flex-wrap:wrap; align-items:center; margin-bottom:18px;">
                <form id="appointmentBulkDeleteForm" method="POST" action="/admin/appointment-records/bulk-delete" onsubmit="return confirmAppointmentBulkDelete();" style="display:flex; gap:10px; align-items:center;">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="record_ids" id="appointmentSelectedIds">
                    <button type="button" id="appointmentBulkDeleteButton" style="background:#fecaca; color:#991b1b; border:none; border-radius:12px; padding:12px 18px; font-weight:900; cursor:pointer;">
                        Padam Rekod Dipilih
                    </button>
                </form>

                <form method="POST" action="/admin/appointment-records/delete-year" onsubmit="return confirmAppointmentYearDelete();" style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                    @csrf
                    @method('DELETE')
                    <select name="delete_year" required style="height:44px; border:1px solid #cbd5e1; border-radius:12px; padding:0 14px; font-weight:800;">
                        <option value="">Pilih Tahun Untuk Padam</option>
                        @foreach(($availableYears ?? []) as $deleteYear)
                            <option value="{{ $deleteYear }}">{{ $deleteYear }}</option>
                        @endforeach
                    </select>
                    <button type="submit" style="background:#6b7280; color:white; border:none; border-radius:12px; padding:12px 18px; font-weight:900; cursor:pointer;">
                        Padam Ikut Tahun
                    </button>
                </form>
            </div>

            <div style="background:#fff7ed; border:1px solid #fed7aa; color:#9a3412; padding:12px 14px; border-radius:14px; font-size:13px; font-weight:800; margin-bottom:15px;">
                Nota: Padam di sini hanya memadam rekod daripada paparan Rekod Temu Janji. Data asal masih kekal dalam database.
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th class="appointment-select-col" style="display:none;width:55px;"><input type="checkbox" id="appointmentSelectAll" onchange="toggleAppointmentSelectAll(this)"></th>
                            <th style="width:55px;">No.</th>
                            <th style="width:150px;">Nama Pelanggan</th>
                            <th style="width:130px;">Jenis Pelanggan</th>
                            <th style="width:135px;">No. Matrik /<br>No. Pekerja</th>
                            <th style="width:170px;">Jurusan / PTJ</th>
                            <th style="width:130px;">Tarikh Temu<br>Janji</th>
                            <th style="width:160px;">Tarikh Pengesahan<br>Admin</th>
                            <th style="width:155px;">Tarikh Pemulangan<br>Barang</th>
                            <th style="width:120px;">Status</th>
                            <th style="width:100px;">Tindakan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($tableRecords as $record)
                            @php
                                $clientTypeLower = strtolower($record->client_type ?? '');
                                $isStudent = $clientTypeLower === 'pelajar';
                                $isStaff = $clientTypeLower === 'staff' || $clientTypeLower === 'staf';

                                $appointmentDate = !empty($record->pickup_date)
                                    ? \Carbon\Carbon::parse($record->pickup_date)->format('d/m/Y')
                                    : '-';

                                $status = $record->status ?? '-';
                                $isCancelled = strtolower($status) === 'cancelled';

                                $confirmedDate = (!$isCancelled && !empty($record->appointment_confirmed_on))
                                    ? \Carbon\Carbon::parse($record->appointment_confirmed_on)->format('d/m/Y')
                                    : '-';

                                $returnDate = (!$isCancelled && !empty($record->display_return_date))
                                    ? \Carbon\Carbon::parse($record->display_return_date)->format('d/m/Y')
                                    : '-';

                                $statusClass = strtolower($status) === 'completed' ? 'status-completed' : 'status-cancelled';
                            @endphp

                            <tr>
                                <td class="appointment-select-col" style="display:none;">
                                    <input type="checkbox" class="appointment-record-checkbox" value="{{ $record->id }}" onchange="updateAppointmentSelectedIds()">
                                </td>
                                <td>{{ $loop->iteration }}</td>

                                <td class="name-text">{{ $record->client_name ?? '-' }}</td>

                                <td>{{ $record->client_type ?? '-' }}</td>

                                <td>{{ $isStudent ? ($record->matric_no ?? '-') : ($isStaff ? ($record->staff_no ?? '-') : '-') }}</td>

                                <td>{{ $isStudent ? ($record->programme ?? '-') : ($isStaff ? ($record->ptj ?? '-') : '-') }}</td>

                                <td>{{ $appointmentDate }}</td>

                                <td>{{ $confirmedDate }}</td>

                                <td>{{ $returnDate }}</td>

                                <td>
                                    <span class="status-badge {{ $statusClass }}">
                                        {{ $status }}
                                    </span>
                                </td>

                                <td>
                                    <a href="/admin/appointments/{{ $record->id }}" class="view-btn">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="empty-row">
                                    Tiada rekod temu janji dijumpai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>

<script>
    function updateAppointmentSelectedIds() {
        const checked = Array.from(document.querySelectorAll('.appointment-record-checkbox:checked')).map(item => item.value);
        const hiddenInput = document.getElementById('appointmentSelectedIds');
        const deleteButton = document.getElementById('appointmentBulkDeleteButton');
        if (hiddenInput) {
            hiddenInput.value = checked.join(',');
        }

        if (deleteButton) {
            deleteButton.style.background = checked.length > 0 ? '#dc2626' : '#fecaca';
            deleteButton.style.color = checked.length > 0 ? 'white' : '#991b1b';
        }

        const selectAll = document.getElementById('appointmentSelectAll');
        const allBoxes = Array.from(document.querySelectorAll('.appointment-record-checkbox'));
        if (selectAll && allBoxes.length > 0) {
            selectAll.checked = checked.length === allBoxes.length;
        }
    }

    function toggleAppointmentSelectAll(source) {
        document.querySelectorAll('.appointment-record-checkbox').forEach(item => {
            item.checked = source.checked;
        });
        updateAppointmentSelectedIds();
    }

    let appointmentDeleteMode = false;

    function setAppointmentDeleteMode(active) {
        appointmentDeleteMode = active;
        document.querySelectorAll('.appointment-select-col').forEach(col => {
            col.style.display = active ? '' : 'none';
        });

        if (!active) {
            document.querySelectorAll('.appointment-record-checkbox').forEach(item => {
                item.checked = false;
            });

            const selectAll = document.getElementById('appointmentSelectAll');
            if (selectAll) {
                selectAll.checked = false;
            }
        }

        updateAppointmentSelectedIds();
    }

    const appointmentBulkDeleteButton = document.getElementById('appointmentBulkDeleteButton');
    if (appointmentBulkDeleteButton) {
        appointmentBulkDeleteButton.addEventListener('click', function () {
            if (!appointmentDeleteMode) {
                setAppointmentDeleteMode(true);
                return;
            }

            const form = document.getElementById('appointmentBulkDeleteForm');
            if (form && confirmAppointmentBulkDelete()) {
                form.submit();
            }
        });
    }

    function confirmAppointmentBulkDelete() {
        updateAppointmentSelectedIds();
        const value = document.getElementById('appointmentSelectedIds').value;
        if (!value) {
            alert('Sila pilih sekurang-kurangnya satu rekod temu janji untuk dipadam.');
            return false;
        }

        if (!confirm('Pengesahan pertama: Padam rekod temu janji terpilih daripada paparan Rekod Temu Janji?')) {
            return false;
        }

        return confirm('Pengesahan kedua: Data asal masih kekal dalam database. Teruskan?');
    }

    function confirmAppointmentYearDelete() {
        if (!confirm('Pengesahan pertama: Padam semua rekod temu janji untuk tahun yang dipilih daripada paparan Rekod Temu Janji?')) {
            return false;
        }

        return confirm('Pengesahan kedua: Data asal masih kekal dalam database. Teruskan?');
    }

    const statusChartData = @json($statusChart);
    const trendChartData = @json($trendChart);

    const centerTextPlugin = {
        id: 'centerTextPlugin',
        beforeDraw(chart) {
            if (chart.config.type !== 'doughnut') return;

            const { width, height, ctx } = chart;
            ctx.save();

            const total = statusChartData.data.reduce((sum, value) => sum + Number(value), 0);

            ctx.font = '900 30px Arial';
            ctx.fillStyle = '#0f172a';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(total, width / 2, height / 2 - 8);

            ctx.font = 'bold 12px Arial';
            ctx.fillStyle = '#64748b';
            ctx.fillText('Jumlah Rekod', width / 2, height / 2 + 22);

            ctx.restore();
        }
    };

    const statusCtx = document.getElementById('statusChart').getContext('2d');

    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: statusChartData.labels,
            datasets: [{
                data: statusChartData.data,
                backgroundColor: [
                    '#16a34a',
                    '#dc2626'
                ],
                borderColor: '#ffffff',
                borderWidth: 6,
                hoverBorderWidth: 6,
                hoverOffset: 10
            }]
        },
        plugins: [centerTextPlugin],
        options: {
            maintainAspectRatio: false,
            cutout: '72%',
            layout: {
                padding: 8
            },
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: '#475569',
                        usePointStyle: true,
                        pointStyle: 'circle',
                        padding: 18,
                        font: {
                            weight: 'bold',
                            size: 12
                        }
                    }
                },
                tooltip: {
                    backgroundColor: '#0f172a',
                    titleColor: '#ffffff',
                    bodyColor: '#ffffff',
                    padding: 12,
                    cornerRadius: 10,
                    callbacks: {
                        label: function(context) {
                            const total = statusChartData.data.reduce((sum, value) => sum + Number(value), 0);
                            const value = Number(context.raw);
                            const percentage = total > 0 ? Math.round((value / total) * 100) : 0;
                            return context.label + ': ' + value + ' rekod (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });

    const trendCtx = document.getElementById('trendChart').getContext('2d');

    const completedGradient = trendCtx.createLinearGradient(0, 0, 0, 320);
    completedGradient.addColorStop(0, 'rgba(22, 163, 74, 0.95)');
    completedGradient.addColorStop(1, 'rgba(34, 197, 94, 0.45)');

    const cancelledGradient = trendCtx.createLinearGradient(0, 0, 0, 320);
    cancelledGradient.addColorStop(0, 'rgba(220, 38, 38, 0.95)');
    cancelledGradient.addColorStop(1, 'rgba(239, 68, 68, 0.45)');

    new Chart(trendCtx, {
        type: 'bar',
        data: {
            labels: trendChartData.labels,
            datasets: [
                {
                    label: 'Completed',
                    data: trendChartData.completed,
                    backgroundColor: completedGradient,
                    borderColor: '#15803d',
                    borderWidth: 1,
                    borderRadius: 10,
                    barPercentage: 0.72,
                    categoryPercentage: 0.62
                },
                {
                    label: 'Cancelled',
                    data: trendChartData.cancelled,
                    backgroundColor: cancelledGradient,
                    borderColor: '#b91c1c',
                    borderWidth: 1,
                    borderRadius: 10,
                    barPercentage: 0.72,
                    categoryPercentage: 0.62
                }
            ]
        },
        options: {
            maintainAspectRatio: false,
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                    align: 'end',
                    labels: {
                        color: '#475569',
                        usePointStyle: true,
                        pointStyle: 'rectRounded',
                        padding: 18,
                        font: {
                            weight: 'bold',
                            size: 12
                        }
                    }
                },
                tooltip: {
                    backgroundColor: '#0f172a',
                    titleColor: '#ffffff',
                    bodyColor: '#ffffff',
                    padding: 12,
                    cornerRadius: 10,
                    displayColors: true,
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + context.raw + ' rekod';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        color: '#64748b',
                        font: {
                            weight: 'bold'
                        }
                    },
                    grid: {
                        color: 'rgba(148, 163, 184, 0.22)'
                    }
                },
                x: {
                    ticks: {
                        color: '#64748b',
                        font: {
                            weight: 'bold'
                        }
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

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
