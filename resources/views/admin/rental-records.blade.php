<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekod Sewaan</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

        .period-tabs {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 22px;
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
            margin-bottom: 22px;
        }

        .kpi-card {
            background: white;
            border-radius: 18px;
            padding: 20px;
            box-shadow: 0 10px 26px rgba(15,23,42,0.07);
            border: 1px solid #e5e7eb;
            position: relative;
            overflow: hidden;
            min-height: 155px;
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

        .kpi-green::after {
            background: #bbf7d0;
        }

        .kpi-gold::after {
            background: #fde68a;
        }

        .kpi-purple::after {
            background: #ddd6fe;
        }

        .kpi-label {
            color: #64748b;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .kpi-number {
            font-size: 31px;
            font-weight: 900;
            color: #0f172a;
            margin-bottom: 8px;
            line-height: 1.25;
        }

        .kpi-sub {
            color: #526581;
            font-weight: bold;
            font-size: 13px;
            line-height: 1.5;
        }

        .chart-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
            margin-bottom: 24px;
        }

        .chart-card,
        .table-card {
            background: white;
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 10px 26px rgba(15,23,42,0.07);
            border: 1px solid #e5e7eb;
        }

        .wide-chart {
            grid-column: 1 / -1;
        }

        .chart-canvas-box {
            height: 310px;
            position: relative;
        }

        .top-chart-box {
            height: 460px;
            position: relative;
        }

        .card-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            gap: 14px;
        }

        .card-title h2 {
            margin: 0;
            color: #123f84;
            font-size: 22px;
        }

        .card-title span {
            color: #64748b;
            font-size: 13px;
            font-weight: bold;
        }

        .chart-filter-form {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .chart-filter-form button {
            height: 42px;
            border: none;
            background: #123f84;
            color: white;
            border-radius: 12px;
            padding: 0 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .chart-filter-form select {
            height: 42px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            padding: 8px 12px;
            background: #f8fafc;
            font-size: 14px;
            min-width: 170px;
        }

        .chart-filter-form select.category-select {
            min-width: 310px;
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
            width: 300px;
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
            min-width: 1380px;
            border-collapse: collapse;
            table-layout: fixed;
        }

        th {
            background: #123f84;
            color: white;
            padding: 11px 12px;
            text-align: left;
            font-size: 13px;
            white-space: normal;
            line-height: 1.25;
        }

        td {
            padding: 10px 12px;
            border-bottom: 1px solid #e5e7eb;
            color: #334155;
            font-size: 13px;
            vertical-align: middle;
            line-height: 1.28;
        }

        tbody tr {
            min-height: 58px;
        }

        td strong {
            font-size: 13px;
        }

        .student-small {
            display: block;
            margin-top: 4px;
            color: #64748b;
            font-size: 12px;
            font-weight: bold;
            line-height: 1.4;
        }

        .payment-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 78px;
            height: 34px;
            padding: 0 14px;
            border-radius: 999px;
            font-weight: bold;
            font-size: 12px;
            white-space: nowrap;
            line-height: 1;
        }

        .paid {
            background: #dcfce7;
            color: #166534;
        }

        .unpaid {
            background: #fee2e2;
            color: #991b1b;
        }

        .invoice-btn,
        .view-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            padding: 8px 12px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
            margin-right: 5px;
            margin-bottom: 5px;
            white-space: nowrap;
        }

        .view-btn {
            background: #0ea5e9;
        }

        .invoice-btn {
            background: #475569;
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
            .chart-grid {
                grid-template-columns: 1fr;
            }

            .wide-chart {
                grid-column: auto;
            }

            .filter-row input,
            .filter-row select,
            .filter-row button,
            .chart-filter-form select,
            .chart-filter-form button {
                width: 100%;
            }

            .chart-filter-form {
                width: 100%;
                justify-content: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

@php
    $fixedCategories = [
        'Pakaian & Aksesori Kebudayaan',
        'Peralatan Muzik Moden / Tradisional',
    ];

    $categoryQuantityData = [];
    $categoryIncomeData = [];

    foreach ($fixedCategories as $fixedCategory) {
        $categoryQuantityData[$fixedCategory] = 0;
        $categoryIncomeData[$fixedCategory] = 0;
    }

    $normalizeCategory = function ($value) {
        $value = strtolower((string) $value);
        $value = str_replace([' ', "\t", "\n", "\r"], '', $value);
        return $value;
    };

    foreach ($tableRecords as $recordForCategory) {
        $categoryText = $normalizeCategory($recordForCategory->category_names ?? '');
        $recordQuantity = (int) ($recordForCategory->total_quantity ?? 0);
        $recordIncome = (float) ($recordForCategory->total_price ?? 0);

        foreach ($fixedCategories as $fixedCategory) {
            $fixedCategoryNormal = $normalizeCategory($fixedCategory);

            if (str_contains($categoryText, $fixedCategoryNormal)) {
                $categoryQuantityData[$fixedCategory] += $recordQuantity;
                $categoryIncomeData[$fixedCategory] += $recordIncome;
            }
        }
    }

    $categoryChartFixed = [
        'labels' => array_values($fixedCategories),
        'data' => array_values($categoryQuantityData),
    ];

    $incomeCategoryChart = [
        'labels' => array_values($fixedCategories),
        'data' => array_values($categoryIncomeData),
    ];

    $topCategoryDisplay = '-';
    $maxCategoryQty = -1;

    foreach ($categoryQuantityData as $categoryName => $categoryQty) {
        if ($categoryQty > $maxCategoryQty) {
            $maxCategoryQty = $categoryQty;
            $topCategoryDisplay = $categoryName;
        }
    }

    if ($maxCategoryQty <= 0) {
        $topCategoryDisplay = $topCategory ?? '-';
    }

    $topItemCount = count($topItemChart['labels'] ?? []);
@endphp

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
            <a href="/admin/rental-records" class="active">📄 Rekod Sewaan</a>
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
                <h1>Rekod Sewaan</h1>
                <p>Analisis sewaan selesai, pendapatan, invois/bukti dan barangan paling banyak disewa.</p>
            </div>

            <a href="/admin/profile" class="admin-mini">
                <span>{{ strtoupper($adminName ?? 'Admin') }}</span>
                <div class="admin-mini-icon">👨‍💼</div>
            </a>
        </div>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        <div class="period-tabs">
            <a href="/admin/rental-records?period=daily&date={{ $dateInputValue }}&week={{ $weekInputValue }}&month={{ $monthInputValue }}&year={{ $yearInputValue }}&top={{ $topLimit }}&item_category={{ urlencode($selectedCategory) }}&search={{ urlencode($search) }}&payment_status={{ $selectedPayment }}" class="{{ $period == 'daily' ? 'active' : '' }}">
                Harian
            </a>

            <a href="/admin/rental-records?period=weekly&date={{ $dateInputValue }}&week={{ $weekInputValue }}&month={{ $monthInputValue }}&year={{ $yearInputValue }}&top={{ $topLimit }}&item_category={{ urlencode($selectedCategory) }}&search={{ urlencode($search) }}&payment_status={{ $selectedPayment }}" class="{{ $period == 'weekly' ? 'active' : '' }}">
                Mingguan
            </a>

            <a href="/admin/rental-records?period=monthly&date={{ $dateInputValue }}&week={{ $weekInputValue }}&month={{ $monthInputValue }}&year={{ $yearInputValue }}&top={{ $topLimit }}&item_category={{ urlencode($selectedCategory) }}&search={{ urlencode($search) }}&payment_status={{ $selectedPayment }}" class="{{ $period == 'monthly' ? 'active' : '' }}">
                Bulanan
            </a>

            <a href="/admin/rental-records?period=yearly&date={{ $dateInputValue }}&week={{ $weekInputValue }}&month={{ $monthInputValue }}&year={{ $yearInputValue }}&top={{ $topLimit }}&item_category={{ urlencode($selectedCategory) }}&search={{ urlencode($search) }}&payment_status={{ $selectedPayment }}" class="{{ $period == 'yearly' ? 'active' : '' }}">
                Tahunan
            </a>
        </div>

        <div class="period-filter-card">
            <form method="GET" action="/admin/rental-records" class="period-filter-form">
                <input type="hidden" name="period" value="{{ $period }}">
                <input type="hidden" name="top" value="{{ $topLimit }}">
                <input type="hidden" name="item_category" value="{{ $selectedCategory }}">
                <input type="hidden" name="search" value="{{ $search }}">
                <input type="hidden" name="payment_status" value="{{ $selectedPayment }}">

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
                <div class="kpi-label">Rekod Sewaan Selesai</div>
                <div class="kpi-number">{{ $totalRentalRecords }}</div>
                <div class="kpi-sub">Rekod sewaan selesai untuk {{ $periodTitle }}</div>
            </div>

            <div class="kpi-card kpi-green">
                <div class="kpi-label">Jumlah Pendapatan</div>
                <div class="kpi-number">RM {{ number_format($totalIncome, 2) }}</div>
                <div class="kpi-sub">Jumlah bayaran sewaan selesai</div>
            </div>

            <div class="kpi-card kpi-gold">
                <div class="kpi-label">Jumlah Barang Disewa</div>
                <div class="kpi-number">{{ $totalItemsRented }}</div>
                <div class="kpi-sub">Jumlah kuantiti barang yang disewa</div>
            </div>

            <div class="kpi-card kpi-purple">
                <div class="kpi-label">Kategori Paling Laku</div>
                <div class="kpi-number" style="font-size:21px;">{{ $topCategoryDisplay }}</div>
                <div class="kpi-sub">Kategori paling banyak disewa</div>
            </div>
        </div>

        <div class="chart-grid">
            <div class="chart-card">
                <div class="card-title">
                    <div>
                        <h2>Trend Rekod Sewaan Selesai</h2>
                    </div>

                    <span>{{ $periodTitle }}</span>
                </div>

                <div class="chart-canvas-box">
                    <canvas id="completedChart"></canvas>
                </div>
            </div>

            <div class="chart-card">
                <div class="card-title">
                    <h2>Sewaan Mengikut Kategori</h2>
                    <span>Dua kategori utama</span>
                </div>

                <div class="chart-canvas-box">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>

            <div class="chart-card">
                <div class="card-title">
                    <h2>Pendapatan Mengikut Kategori</h2>
                    <span>Jumlah RM mengikut kategori</span>
                </div>

                <div class="chart-canvas-box">
                    <canvas id="incomeCategoryChart"></canvas>
                </div>
            </div>

            <div class="chart-card wide-chart">
                <div class="card-title">
                    <div>
                        <h2>Top {{ $topLimit }} Barang Paling Banyak Disewa</h2>
                        <span>{{ $topItemCount }} barang dipaparkan berdasarkan data sewaan semasa</span>
                    </div>

                    <form method="GET" action="/admin/rental-records" class="chart-filter-form">
                        <input type="hidden" name="period" value="{{ $period }}">
                        <input type="hidden" name="date" value="{{ $dateInputValue }}">
                        <input type="hidden" name="week" value="{{ $weekInputValue }}">
                        <input type="hidden" name="month" value="{{ $monthInputValue }}">
                        <input type="hidden" name="year" value="{{ $yearInputValue }}">
                        <input type="hidden" name="search" value="{{ $search }}">
                        <input type="hidden" name="payment_status" value="{{ $selectedPayment }}">

                        <select name="item_category" class="category-select">
                            <option value="all" {{ $selectedCategory == 'all' ? 'selected' : '' }}>Semua Kategori</option>

                            @foreach($fixedCategories as $category)
                                <option value="{{ $category }}" {{ $selectedCategory == $category ? 'selected' : '' }}>
                                    {{ $category }}
                                </option>
                            @endforeach
                        </select>

                        <select name="top">
                            <option value="5" {{ $topLimit == 5 ? 'selected' : '' }}>Top 5</option>
                            <option value="10" {{ $topLimit == 10 ? 'selected' : '' }}>Top 10</option>
                            <option value="15" {{ $topLimit == 15 ? 'selected' : '' }}>Top 15</option>
                            <option value="20" {{ $topLimit == 20 ? 'selected' : '' }}>Top 20</option>
                        </select>

                        <button type="submit">Papar</button>
                    </form>
                </div>

                <div class="top-chart-box">
                    <canvas id="topItemChart"></canvas>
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
                <h2>Senarai Rekod Sewaan</h2>
                <span>{{ $tableRecords->count() }} rekod dipaparkan</span>
            </div>

            <form method="GET" action="/admin/rental-records" class="filter-row">
                <input type="hidden" name="period" value="{{ $period }}">
                <input type="hidden" name="date" value="{{ $dateInputValue }}">
                <input type="hidden" name="week" value="{{ $weekInputValue }}">
                <input type="hidden" name="month" value="{{ $monthInputValue }}">
                <input type="hidden" name="year" value="{{ $yearInputValue }}">
                <input type="hidden" name="item_category" value="{{ $selectedCategory }}">
                <input type="hidden" name="top" value="{{ $topLimit }}">

                <input 
                    type="text" 
                    name="search" 
                    placeholder="Cari pelanggan / barang / no matrik / jurusan / no pekerja / PTJ..." 
                    value="{{ $search }}"
                >

                <select name="payment_status">
                    <option value="all" {{ $selectedPayment == 'all' ? 'selected' : '' }}>Semua Bayaran</option>
                    <option value="PAID" {{ $selectedPayment == 'PAID' ? 'selected' : '' }}>PAID</option>
                    <option value="UNPAID" {{ $selectedPayment == 'UNPAID' ? 'selected' : '' }}>UNPAID</option>
                </select>

                <button type="submit">Tapis Rekod</button>
            </form>

            <div style="display:flex; gap:12px; flex-wrap:wrap; align-items:center; margin-bottom:18px;">
                <form id="rentalBulkDeleteForm" method="POST" action="/admin/rental-records/bulk-delete" onsubmit="return confirmRentalBulkDelete();" style="display:flex; gap:10px; align-items:center;">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="record_ids" id="rentalSelectedIds">
                    <button type="button" id="rentalBulkDeleteButton" style="background:#fecaca; color:#991b1b; border:none; border-radius:12px; padding:12px 18px; font-weight:900; cursor:pointer;">
                        Padam Rekod Dipilih
                    </button>
                </form>

                <form method="POST" action="/admin/rental-records/delete-year" onsubmit="return confirmRentalYearDelete();" style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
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
                Nota: Padam di sini hanya memadam rekod daripada paparan Rekod Sewaan. Data asal masih kekal dalam database.
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th class="rental-select-col" style="display:none;width:55px;"><input type="checkbox" id="rentalSelectAll" onchange="toggleRentalSelectAll(this)"></th>
                            <th style="width:55px;">No.</th>
                            <th style="width:150px;">Nama Pelanggan</th>
                            <th style="width:130px;">Jenis Pelanggan</th>
                            <th style="width:135px;">No. Matrik /<br>No. Pekerja</th>
                            <th style="width:160px;">Jurusan / PTJ</th>
                            <th style="width:140px;">Barang</th>
                            <th style="width:170px;">Kategori</th>
                            <th style="width:80px;">Kuantiti</th>
                            <th style="width:120px;">Jumlah Harga</th>
                            <th style="width:130px;">Status Bayaran</th>
                            <th style="width:130px;">Tarikh Temu Janji</th>
                            <th style="width:140px;">Tarikh Pemulangan</th>
                            <th style="width:125px;">Tindakan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($tableRecords as $record)
                            @php
                                $appointmentDate = $record->pickup_date ? \Carbon\Carbon::parse($record->pickup_date)->format('d/m/Y') : '-';

                                $returnRaw = $record->display_return_date
                                    ?? $record->rental_return_date
                                    ?? $record->appointment_return_date
                                    ?? $record->return_date
                                    ?? null;

                                $returnDate = !empty($returnRaw)
                                    ? \Carbon\Carbon::parse($returnRaw)->format('d/m/Y')
                                    : '-';

                                $paymentClass = $record->payment_status == 'PAID' ? 'paid' : 'unpaid';
                                $paymentText = $record->payment_status == 'PAID' ? 'PAID' : 'UNPAID';

                                $clientTypeLower = strtolower($record->client_type ?? '');
                                $isStudent = $clientTypeLower === 'pelajar';
                                $isStaff = $clientTypeLower === 'staff' || $clientTypeLower === 'staf';
                            @endphp

                            <tr>
                                <td class="rental-select-col" style="display:none;">
                                    <input type="checkbox" class="rental-record-checkbox" value="{{ $record->appointment_id }}" onchange="updateRentalSelectedIds()">
                                </td>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <strong style="color:#123f84;">{{ $record->client_name ?? '-' }}</strong>
                                </td>

                                <td>{{ $record->client_type ?? '-' }}</td>

                                <td>{{ $isStudent ? ($record->matric_no ?? '-') : ($isStaff ? ($record->staff_no ?? '-') : '-') }}</td>

                                <td>{{ $isStudent ? ($record->programme ?? '-') : ($isStaff ? ($record->ptj ?? '-') : '-') }}</td>

                                <td>{{ $record->item_names ?: '-' }}</td>

                                <td>{{ $record->category_names ?: '-' }}</td>

                                <td>{{ $record->total_quantity }}</td>

                                <td><strong>RM {{ number_format((float) $record->total_price, 2) }}</strong></td>

                                <td>
                                    <span class="payment-badge {{ $paymentClass }}">
                                        {{ $paymentText }}
                                    </span>
                                </td>

                                <td>{{ $appointmentDate }}</td>

                                <td>{{ $returnDate }}</td>

                                <td>
                                    <a href="/admin/appointments/{{ $record->appointment_id }}" class="view-btn">View</a>

                                    @php
                                        $invoiceFile = $record->invoice_file
                                            ?? $record->invoice_url
                                            ?? $record->file_url
                                            ?? $record->receipt_url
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
                                            class="invoice-btn"
                                        >
                                            View Invoice
                                        </a>
                                    @else
                                        <span style="color:#64748b; font-weight:bold;">Tiada Invois</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="14" style="text-align:center; padding:30px; color:#64748b;">
                                    Tiada rekod sewaan ditemui.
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
    function updateRentalSelectedIds() {
        const checked = Array.from(document.querySelectorAll('.rental-record-checkbox:checked')).map(item => item.value);
        const hiddenInput = document.getElementById('rentalSelectedIds');
        const deleteButton = document.getElementById('rentalBulkDeleteButton');
        if (hiddenInput) {
            hiddenInput.value = checked.join(',');
        }

        if (deleteButton) {
            deleteButton.style.background = checked.length > 0 ? '#dc2626' : '#fecaca';
            deleteButton.style.color = checked.length > 0 ? 'white' : '#991b1b';
        }

        const selectAll = document.getElementById('rentalSelectAll');
        const allBoxes = Array.from(document.querySelectorAll('.rental-record-checkbox'));
        if (selectAll && allBoxes.length > 0) {
            selectAll.checked = checked.length === allBoxes.length;
        }
    }

    function toggleRentalSelectAll(source) {
        document.querySelectorAll('.rental-record-checkbox').forEach(item => {
            item.checked = source.checked;
        });
        updateRentalSelectedIds();
    }

    let rentalDeleteMode = false;

    function setRentalDeleteMode(active) {
        rentalDeleteMode = active;
        document.querySelectorAll('.rental-select-col').forEach(col => {
            col.style.display = active ? '' : 'none';
        });

        if (!active) {
            document.querySelectorAll('.rental-record-checkbox').forEach(item => {
                item.checked = false;
            });

            const selectAll = document.getElementById('rentalSelectAll');
            if (selectAll) {
                selectAll.checked = false;
            }
        }

        updateRentalSelectedIds();
    }

    const rentalBulkDeleteButton = document.getElementById('rentalBulkDeleteButton');
    if (rentalBulkDeleteButton) {
        rentalBulkDeleteButton.addEventListener('click', function () {
            if (!rentalDeleteMode) {
                setRentalDeleteMode(true);
                return;
            }

            const form = document.getElementById('rentalBulkDeleteForm');
            if (form && confirmRentalBulkDelete()) {
                form.submit();
            }
        });
    }

    function confirmRentalBulkDelete() {
        updateRentalSelectedIds();
        const value = document.getElementById('rentalSelectedIds').value;
        if (!value) {
            alert('Sila pilih sekurang-kurangnya satu rekod sewaan untuk dipadam.');
            return false;
        }

        if (!confirm('Pengesahan pertama: Padam rekod sewaan terpilih daripada paparan Rekod Sewaan?')) {
            return false;
        }

        return confirm('Pengesahan kedua: Data asal masih kekal dalam database. Teruskan?');
    }

    function confirmRentalYearDelete() {
        if (!confirm('Pengesahan pertama: Padam semua rekod sewaan untuk tahun yang dipilih daripada paparan Rekod Sewaan?')) {
            return false;
        }

        return confirm('Pengesahan kedua: Data asal masih kekal dalam database. Teruskan?');
    }

    const completedChartData = @json($completedChart);
    const categoryChartData = @json($categoryChartFixed);
    const incomeCategoryChartData = @json($incomeCategoryChart);
    const topItemChartData = @json($topItemChart);

    const blueGradient = (ctx) => {
        const gradient = ctx.chart.ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(30, 64, 175, 0.28)');
        gradient.addColorStop(1, 'rgba(30, 64, 175, 0.02)');
        return gradient;
    };

    new Chart(document.getElementById('completedChart'), {
        type: 'line',
        data: {
            labels: completedChartData.labels,
            datasets: [{
                label: 'Rekod Sewaan Selesai',
                data: completedChartData.data,
                borderColor: '#1e40af',
                backgroundColor: blueGradient,
                fill: true,
                tension: 0.35,
                pointRadius: 4,
                pointHoverRadius: 6,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#1e40af',
                pointBorderWidth: 2,
                borderWidth: 3
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: {
                        color: '#475569',
                        font: {
                            weight: 'bold'
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        color: '#64748b'
                    },
                    grid: {
                        color: 'rgba(148, 163, 184, 0.22)'
                    }
                },
                x: {
                    ticks: {
                        color: '#64748b'
                    },
                    grid: {
                        color: 'rgba(148, 163, 184, 0.18)'
                    }
                }
            }
        }
    });

    new Chart(document.getElementById('categoryChart'), {
        type: 'bar',
        data: {
            labels: categoryChartData.labels,
            datasets: [{
                label: 'Jumlah Sewaan',
                data: categoryChartData.data,
                backgroundColor: ['#050f6af8', '#046548'],
                borderRadius: 10,
                barThickness: 34
            }]
        },
        options: {
            maintainAspectRatio: false,
            indexAxis: 'y',
            plugins: {
                legend: {
                    labels: {
                        color: '#475569',
                        font: {
                            weight: 'bold'
                        }
                    }
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        color: '#64748b'
                    },
                    grid: {
                        color: 'rgba(148, 163, 184, 0.20)'
                    }
                },
                y: {
                    ticks: {
                        color: '#64748b'
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    new Chart(document.getElementById('incomeCategoryChart'), {
        type: 'bar',
        data: {
            labels: incomeCategoryChartData.labels,
            datasets: [{
                label: 'Jumlah Pendapatan (RM)',
                data: incomeCategoryChartData.data,
                backgroundColor: ['#7f89dd', '#5bad95'],
                borderRadius: 10,
                barThickness: 34
            }]
        },
        options: {
            maintainAspectRatio: false,
            indexAxis: 'y',
            plugins: {
                legend: {
                    labels: {
                        color: '#475569',
                        font: {
                            weight: 'bold'
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'RM ' + Number(context.raw).toFixed(2);
                        }
                    }
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        color: '#64748b',
                        callback: function(value) {
                            return 'RM ' + value;
                        }
                    },
                    grid: {
                        color: 'rgba(148, 163, 184, 0.20)'
                    }
                },
                y: {
                    ticks: {
                        color: '#64748b'
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    new Chart(document.getElementById('topItemChart'), {
        type: 'bar',
        data: {
            labels: topItemChartData.labels,
            datasets: [{
                label: 'Jumlah Kuantiti Disewa',
                data: topItemChartData.data,
                backgroundColor: '#334155',
                borderRadius: 10,
                barThickness: 34
            }]
        },
        options: {
            maintainAspectRatio: false,
            indexAxis: 'y',
            plugins: {
                legend: {
                    labels: {
                        color: '#475569',
                        font: {
                            weight: 'bold'
                        }
                    }
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        color: '#64748b'
                    },
                    grid: {
                        color: 'rgba(148, 163, 184, 0.22)'
                    }
                },
                y: {
                    ticks: {
                        color: '#64748b'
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
