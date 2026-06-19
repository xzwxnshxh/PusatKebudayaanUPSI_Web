<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sistem Sewaan Pusat Kebudayaan UPSI</title>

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
        }

        .admin-box {
            text-align: center;
            padding-bottom: 24px;
            border-bottom: 1px solid rgba(255,255,255,0.22);
            margin-bottom: 24px;
            cursor: pointer;
        }

        .admin-box:hover {
            opacity: 0.92;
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
            transition: 0.2s ease;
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

        .search-area {
            width: 360px;
            position: relative;
        }

        .search-area span {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 15px;
        }

        .search-area input {
            width: 100%;
            padding: 12px 15px 12px 42px;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            background: #f8fafc;
            outline: none;
            font-size: 14px;
        }

        .search-area input:focus {
            border-color: #174894;
            box-shadow: 0 0 0 3px rgba(23,72,148,0.12);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #111827;
            font-weight: bold;
            padding: 8px 12px;
            border-radius: 14px;
            transition: 0.2s ease;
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

        .page-title {
            margin-bottom: 22px;
        }

        .page-title h1 {
            margin: 0;
            font-size: 32px;
            color: #123f84;
            letter-spacing: 0.5px;
        }

        .page-title p {
            margin: 7px 0 0;
            color: #64748b;
            font-size: 15px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
            margin-bottom: 30px;
        }

        .summary-card {
            border-radius: 18px;
            padding: 23px;
            box-shadow: 0 8px 22px rgba(15,23,42,0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            min-height: 145px;
            border: 1px solid rgba(255,255,255,0.65);
        }

        .summary-card h3 {
            margin: 0 0 10px;
            font-size: 15px;
            color: #334155;
            line-height: 1.4;
        }

        .summary-card .number {
            font-size: 40px;
            font-weight: 800;
            color: #0f172a;
        }

        .summary-card .small-text {
            font-size: 13px;
            margin-top: 5px;
            color: #475569;
            line-height: 1.4;
        }

        .summary-card .icon {
            width: 60px;
            height: 60px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            flex-shrink: 0;
        }

        .card-pakaian {
            background: linear-gradient(135deg, #e0f2fe, #ffffff);
            border-bottom: 5px solid #0284c7;
        }

        .card-pakaian .icon {
            background: #bae6fd;
            color: #0369a1;
        }

        .card-muzik {
            background: linear-gradient(135deg, #fef3c7, #ffffff);
            border-bottom: 5px solid #d8aa2b;
        }

        .card-muzik .icon {
            background: #fde68a;
            color: #92400e;
        }

        .card-temujanji {
            background: linear-gradient(135deg, #dcfce7, #ffffff);
            border-bottom: 5px solid #16a34a;
        }

        .card-temujanji .icon {
            background: #bbf7d0;
            color: #166534;
        }

        .table-card {
            background: white;
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 8px 22px rgba(15,23,42,0.07);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .table-header h2 {
            margin: 0;
            color: #111827;
            font-size: 24px;
        }

        .table-header span {
            background: #f8fafc;
            color: #64748b;
            padding: 8px 12px;
            border-radius: 999px;
            font-size: 13px;
            border: 1px solid #e5e7eb;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 14px;
        }

        th {
            background: #123f84;
            color: white;
            padding: 15px;
            text-align: left;
            font-size: 14px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
            color: #334155;
        }

        tr:hover {
            background: #f8fafc;
        }

        .badge {
            padding: 7px 13px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }

        .pending {
            background: #fef3c7;
            color: #92400e;
        }

        .confirm {
            background: #dcfce7;
            color: #166534;
        }

        .cancel {
            background: #fee2e2;
            color: #991b1b;
        }

        .completed {
            background: #dbeafe;
            color: #1e40af;
        }

        .empty {
            text-align: center;
            padding: 32px;
            color: #64748b;
        }

        /* ============================= */
        /* TAMBAHAN SAHAJA: POSTER APPS */
        /* ============================= */

        .app-alert {
            padding: 14px 18px;
            border-radius: 14px;
            margin-bottom: 18px;
            font-size: 14px;
            font-weight: 600;
        }

        .app-alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }

        .app-alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .app-content-card {
            background: white;
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 8px 22px rgba(15,23,42,0.07);
            margin-top: 30px;
        }

        .app-content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .app-content-header h2 {
            margin: 0;
            color: #111827;
            font-size: 24px;
        }

        .app-content-header span {
            background: #f8fafc;
            color: #64748b;
            padding: 8px 12px;
            border-radius: 999px;
            font-size: 13px;
            border: 1px solid #e5e7eb;
        }

        .poster-section-grid {
            display: grid;
            grid-template-columns: 1fr 1.3fr;
            gap: 22px;
        }

        .poster-upload-box,
        .poster-preview-box,
        .announcement-manage-box,
        .announcement-preview-box {
            border: 1px solid #e5e7eb;
            border-radius: 18px;
            padding: 20px;
            background: #f8fafc;
        }

        .poster-upload-box h3,
        .poster-preview-box h3,
        .announcement-manage-box h3,
        .announcement-preview-box h3 {
            margin: 0 0 14px;
            color: #123f84;
            font-size: 18px;
        }

        .poster-file-input {
            width: 100%;
            background: white;
            border: 1px dashed #94a3b8;
            padding: 14px;
            border-radius: 14px;
            cursor: pointer;
        }

        .poster-file-input:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .selected-file-text {
            margin-top: 10px;
            font-size: 13px;
            color: #64748b;
        }

        .selected-poster-preview {
            width: 100%;
            height: 220px;
            object-fit: contain;
            object-position: center;
            border-radius: 14px;
            margin-top: 14px;
            display: none;
            border: 1px solid #e5e7eb;
            background: white;
        }

        .app-btn-row {
            display: flex;
            gap: 10px;
            margin-top: 14px;
            flex-wrap: wrap;
        }

        .app-btn {
            border: none;
            padding: 11px 16px;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            font-size: 14px;
            transition: 0.2s ease;
        }

        .app-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .app-btn-upload {
            background: #123f84;
            color: white;
        }

        .app-btn-upload:hover {
            background: #0f3470;
        }

        .app-btn-clear {
            background: #e5e7eb;
            color: #334155;
        }

        .app-btn-clear:hover {
            background: #cbd5e1;
        }

        .app-btn-delete {
            background: #fee2e2;
            color: #991b1b;
        }

        .app-btn-delete:hover {
            background: #ef4444;
            color: white;
        }

        .app-btn-update {
            background: #fef3c7;
            color: #92400e;
        }

        .app-btn-update:hover {
            background: #d8aa2b;
            color: white;
        }

        .app-btn-slide {
            background: #e0f2fe;
            color: #0369a1;
        }

        .app-btn-slide:hover {
            background: #0284c7;
            color: white;
        }

        .poster-slider {
            background: white;
            border-radius: 18px;
            border: 1px solid #e5e7eb;
            padding: 14px;
            text-align: center;
            overflow: hidden;
        }

        .poster-slider img {
            width: 100%;
            height: 330px;
            object-fit: contain;
            object-position: center;
            border-radius: 14px;
            background: white;
        }

        .poster-empty {
            height: 320px;
            border-radius: 14px;
            background: #eef3fb;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-weight: 600;
            text-align: center;
            padding: 20px;
        }

        .poster-counter {
            margin-top: 10px;
            color: #64748b;
            font-size: 13px;
        }

        .poster-note {
            font-size: 13px;
            color: #64748b;
            margin-top: 8px;
            line-height: 1.4;
        }

        .announcement-section-grid {
            margin-top: 26px;
            display: grid;
            grid-template-columns: 1fr 1.3fr;
            gap: 22px;
        }

        .announcement-manage-box textarea {
            width: 100%;
            min-height: 120px;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 14px;
            font-family: Arial, sans-serif;
            font-size: 14px;
            outline: none;
            resize: vertical;
            background: white;
        }

        .announcement-manage-box textarea:focus {
            border-color: #174894;
            box-shadow: 0 0 0 3px rgba(23,72,148,0.12);
        }

        .announcement-item {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 14px;
        }

        .announcement-preview {
            background: linear-gradient(135deg, #fef3c7, #ffffff);
            border-left: 5px solid #d8aa2b;
            padding: 14px 16px;
            border-radius: 14px;
            margin-bottom: 12px;
            color: #334155;
            line-height: 1.5;
            font-size: 14px;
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
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .topbar {
                flex-direction: column;
                align-items: stretch;
                gap: 14px;
            }

            .search-area {
                width: 100%;
            }

            .table-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .app-content-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .poster-section-grid,
            .announcement-section-grid {
                grid-template-columns: 1fr;
            }

            .poster-slider img,
            .poster-empty {
                height: 240px;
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
            <a href="/admin/dashboard" class="active">🏠 Dashboard</a>
            <a href="/admin/items">📦 Pengurusan Barangan</a>
            <a href="/admin/appointments">📅 Pengurusan Temu Janji</a>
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
            <div class="search-area">
                <span>🔍</span>
                <input type="text" placeholder="Cari maklumat sistem...">
            </div>

            <a href="/admin/profile" class="topbar-right" style="text-decoration: none;">
                <strong>{{ $adminName ?? 'Admin' }}</strong>
                <div class="admin-small-logo">👨‍💼</div>
            </a>
        </div>

        <div class="page-title">
            <h1>DASHBOARD</h1>
            <p>Ringkasan maklumat sewaan barangan dan temu janji Pusat Kebudayaan UPSI.</p>
        </div>

        <section class="cards">

            <div class="summary-card card-pakaian">
                <div>
                    <h3>Jumlah Pakaian & Aksesori Kebudayaan Yang Tersedia</h3>
                    <div class="number">{{ $totalPakaianAvailable ?? 0 }}</div>
                    <div class="small-text">Jumlah kuantiti barangan kategori pakaian dan aksesori yang berstatus tersedia.</div>
                </div>
                <div class="icon">👘</div>
            </div>

            <div class="summary-card card-muzik">
                <div>
                    <h3>Jumlah Peralatan Muzik Moden / Tradisional Yang Tersedia</h3>
                    <div class="number">{{ $totalMuzikAvailable ?? 0 }}</div>
                    <div class="small-text">Jumlah kuantiti peralatan muzik yang berstatus tersedia.</div>
                </div>
                <div class="icon">🎵</div>
            </div>

            <div class="summary-card card-temujanji">
                <div>
                    <h3>Jumlah Temu Janji Berjaya</h3>
                    <div class="number">{{ $totalSuccessAppointments ?? 0 }}</div>
                    <div class="small-text">Jumlah temu janji yang telah disahkan atau selesai.</div>
                </div>
                <div class="icon">✅</div>
            </div>

        </section>

        <section class="table-card">

            <div class="table-header">
                <h2>Temu Janji Terkini</h2>
                <span>Senarai temu janji terbaru</span>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Nama Pelanggan</th>
                        <th>Nombor Telefon</th>
                        <th>Tarikh Ambil Barang</th>
                        <th>Status Temu Janji</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recentAppointments as $appointment)
                        @php
                            $status = $appointment->appointment_status ?? 'Pending';

                            $badgeClass = 'pending';
                            $displayStatus = 'Pending';

                            if (in_array($status, ['Confirm', 'Confirmed', 'Approved'])) {
                                $badgeClass = 'confirm';
                                $displayStatus = 'Confirm';
                            } elseif (in_array($status, ['Cancel', 'Cancelled', 'Rejected'])) {
                                $badgeClass = 'cancel';
                                $displayStatus = 'Cancel';
                            } elseif ($status == 'Completed') {
                                $badgeClass = 'completed';
                                $displayStatus = 'Completed';
                            }
                        @endphp

                        <tr>
                            <td>{{ $appointment->client_name ?? '-' }}</td>
                            <td>{{ $appointment->phone ?? '-' }}</td>
                            <td>{{ $appointment->pickup_date ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $badgeClass }}">
                                    {{ $displayStatus }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty">
                                Tiada temu janji terkini buat masa ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </section>

        @php
            $posterCollection = collect($posters ?? []);
            $announcementCollection = collect($announcements ?? []);
            $posterCount = $posterCollection->count();

            $posterSliderData = $posterCollection->map(function ($poster) {
                $posterPath = $poster->image_path ?? '';
                $posterUrl = str_starts_with($posterPath, 'http://') || str_starts_with($posterPath, 'https://')
                    ? $posterPath
                    : asset('storage/' . $posterPath);

                return [
                    'id' => $poster->id,
                    'url' => $posterUrl,
                    'deleteUrl' => url('/admin/posters/' . $poster->id),
                ];
            })->values();
        @endphp

        @if(session('success'))
            <div class="app-alert app-alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="app-alert app-alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="app-alert app-alert-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <section class="app-content-card">

            <div class="app-content-header">
                <h2>Kemaskini Poster dan Hebahan Aplikasi</h2>
                <span>Paparan di dalam aplikasi (Preview) </span>
            </div>

            <div class="poster-section-grid">

                <div class="poster-upload-box">
                    <h3>Muat Naik Poster Aplikasi</h3>

                    <form action="{{ url('/admin/posters/upload') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <input 
                            type="file" 
                            name="poster_image" 
                            id="posterImageInput"
                            class="poster-file-input"
                            accept="image/png, image/jpeg, image/jpg, image/webp"
                            {{ $posterCount >= 10 ? 'disabled' : '' }}
                            required
                        >

                        <div class="selected-file-text" id="selectedFileText">
                            Tiada fail dipilih.
                        </div>

                        <img id="selectedPosterPreview" class="selected-poster-preview" alt="Preview poster">

                        <div class="poster-note">
                            Jumlah poster sekarang: {{ $posterCount }}/10
                        </div>

                        <div class="app-btn-row">
                            <button 
                                type="submit" 
                                class="app-btn app-btn-upload"
                                {{ $posterCount >= 10 ? 'disabled' : '' }}
                            >
                                Muat Naik File
                            </button>

                            <button 
                                type="button" 
                                class="app-btn app-btn-clear"
                                onclick="clearSelectedPosterFile()"
                            >
                                Padam File
                            </button>
                        </div>

                        @if($posterCount >= 10)
                            <div class="poster-note" style="color:#991b1b;">
                                Maksimum 10 gambar sahaja. Padam satu poster dahulu untuk upload gambar baru.
                            </div>
                        @else
                            <div class="poster-note">
                                Format dibenarkan: JPG, JPEG, PNG, WEBP. Maksimum 10 gambar untuk slider apps.
                            </div>
                        @endif
                    </form>
                </div>

                <div class="poster-preview-box">
                    <h3>Tayangan Poster Dalam Aplikasi</h3>

                    <div class="poster-slider">

                        @if($posterCount > 0)
                            <img id="posterSlideImage" src="" alt="Poster apps">
                        @else
                            <div class="poster-empty" id="posterEmptyBox">
                                Belum ada poster dimuat naik.
                            </div>
                        @endif

                        <div class="poster-counter" id="posterCounter">
                            {{ $posterCount > 0 ? 'Poster 1 daripada ' . $posterCount : '0 poster' }}
                        </div>

                        @if($posterCount > 0)
                            <div class="app-btn-row" style="justify-content:center;">
                                <button type="button" class="app-btn app-btn-slide" onclick="previousPoster()">← Sebelum</button>
                                <button type="button" class="app-btn app-btn-slide" onclick="nextPoster()">Seterusnya →</button>
                            </div>

                            <form 
                                id="deletePosterForm" 
                                method="POST" 
                                onsubmit="return confirm('Adakah anda pasti mahu padam poster ini?');"
                            >
                                @csrf
                                @method('DELETE')

                                <div class="app-btn-row" style="justify-content:center;">
                                    <button type="submit" class="app-btn app-btn-delete">
                                        Padam Poster Ini
                                    </button>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>

            </div>

            <div class="announcement-section-grid">

                <div class="announcement-manage-box">
                    <h3>Tambah Ayat Hebahan</h3>

                    <form action="{{ url('/admin/announcements/add') }}" method="POST">
                        @csrf

                        <textarea 
                            name="message" 
                            placeholder="Contoh: Tempahan busana kebudayaan kini dibuka untuk pelajar UPSI."
                            required
                        ></textarea>

                        <div class="app-btn-row">
                            <button type="submit" class="app-btn app-btn-upload">
                                Tambah Hebahan
                            </button>
                        </div>
                    </form>

                    <hr style="border:none; border-top:1px solid #e5e7eb; margin:22px 0;">

                    <h3>Senarai Hebahan</h3>

                    @forelse($announcementCollection as $announcement)
                        <div class="announcement-item">

                            <form action="{{ url('/admin/announcements/' . $announcement->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <textarea name="message" required>{{ $announcement->message }}</textarea>

                                <div class="app-btn-row">
                                    <button type="submit" class="app-btn app-btn-update">
                                        Update
                                    </button>
                                </div>
                            </form>

                            <form 
                                action="{{ url('/admin/announcements/' . $announcement->id) }}" 
                                method="POST"
                                onsubmit="return confirm('Adakah anda pasti mahu padam ayat hebahan ini?');"
                            >
                                @csrf
                                @method('DELETE')

                                <div class="app-btn-row">
                                    <button type="submit" class="app-btn app-btn-delete">
                                        Delete
                                    </button>
                                </div>
                            </form>

                        </div>
                    @empty
                        <div class="poster-empty" style="height:150px;">
                            Belum ada ayat hebahan ditambah.
                        </div>
                    @endforelse
                </div>

                <div class="announcement-preview-box">
                    <h3>Tayangan Ayat Hebahan Dalam Aplikasi</h3>

                    @forelse($announcementCollection as $announcement)
                        <div class="announcement-preview">
                            📢 {{ $announcement->message }}
                        </div>
                    @empty
                        <div class="poster-empty" style="height:180px;">
                            Belum ada hebahan untuk dipaparkan dalam apps client.
                        </div>
                    @endforelse
                </div>

            </div>

        </section>

    </main>

</div>

<script>
    function confirmLogout(event) {
        const confirmAction = confirm("Adakah anda pasti mahu LOG OUT daripada sistem?");

        if (!confirmAction) {
            event.preventDefault();
            return false;
        }

        return true;
    }

    const appPosters = @json($posterSliderData ?? []);

    let currentPosterIndex = 0;

    function renderPosterSlide() {
        const image = document.getElementById('posterSlideImage');
        const counter = document.getElementById('posterCounter');
        const deleteForm = document.getElementById('deletePosterForm');

        if (!image || appPosters.length === 0) {
            return;
        }

        image.src = appPosters[currentPosterIndex].url;

        if (counter) {
            counter.textContent = `Poster ${currentPosterIndex + 1} daripada ${appPosters.length}`;
        }

        if (deleteForm) {
            deleteForm.action = appPosters[currentPosterIndex].deleteUrl;
        }
    }

    function nextPoster() {
        if (appPosters.length === 0) return;

        currentPosterIndex++;

        if (currentPosterIndex >= appPosters.length) {
            currentPosterIndex = 0;
        }

        renderPosterSlide();
    }

    function previousPoster() {
        if (appPosters.length === 0) return;

        currentPosterIndex--;

        if (currentPosterIndex < 0) {
            currentPosterIndex = appPosters.length - 1;
        }

        renderPosterSlide();
    }

    function clearSelectedPosterFile() {
        const posterInput = document.getElementById('posterImageInput');
        const selectedFileText = document.getElementById('selectedFileText');
        const selectedPosterPreview = document.getElementById('selectedPosterPreview');

        if (posterInput) {
            posterInput.value = '';
        }

        if (selectedFileText) {
            selectedFileText.textContent = 'Tiada fail dipilih.';
        }

        if (selectedPosterPreview) {
            selectedPosterPreview.style.display = 'none';
            selectedPosterPreview.src = '';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        renderPosterSlide();

        if (appPosters.length > 1) {
            setInterval(nextPoster, 4000);
        }

        const posterInput = document.getElementById('posterImageInput');
        const selectedFileText = document.getElementById('selectedFileText');
        const selectedPosterPreview = document.getElementById('selectedPosterPreview');

        if (posterInput) {
            posterInput.addEventListener('change', function () {
                const file = this.files[0];

                if (!file) {
                    clearSelectedPosterFile();
                    return;
                }

                selectedFileText.textContent = 'Fail dipilih: ' + file.name;

                const reader = new FileReader();

                reader.onload = function (e) {
                    selectedPosterPreview.src = e.target.result;
                    selectedPosterPreview.style.display = 'block';
                };

                reader.readAsDataURL(file);
            });
        }
    });
</script>

</body>
</html>
