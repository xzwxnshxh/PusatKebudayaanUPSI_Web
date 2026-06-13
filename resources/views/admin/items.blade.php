<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengurusan Barangan</title>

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

        .category-section,
        .item-section {
            background: white;
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 8px 22px rgba(15,23,42,0.07);
            margin-bottom: 26px;
        }

        .section-header,
        .item-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            gap: 15px;
        }

        .section-header h2,
        .item-top h2 {
            margin: 0;
            font-size: 24px;
            color: #111827;
        }

        .item-top p {
            margin: 6px 0 0;
            color: #64748b;
            font-size: 14px;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .category-card {
            display: block;
            text-decoration: none;
            color: #111827;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 20px;
            background: #f8fafc;
            transition: 0.2s ease;
            min-height: 120px;
        }

        .category-card:hover {
            transform: translateY(-2px);
            border-color: #174894;
        }

        .category-card.active {
            background: linear-gradient(135deg, #e0f2fe, #ffffff);
            border: 2px solid #174894;
        }

        .category-card.all-card {
            background: linear-gradient(135deg, #fef3c7, #ffffff);
            border-bottom: 5px solid #d8aa2b;
        }

        .category-card h3 {
            margin: 0;
            font-size: 18px;
            color: #123f84;
        }

        .category-card p {
            margin: 8px 0 0;
            color: #64748b;
            font-size: 14px;
            line-height: 1.5;
        }

        .filter-form {
            display: flex;
            gap: 10px;
            align-items: center;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .item-search-input {
            width: 300px;
            padding: 11px 14px;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            font-size: 14px;
            outline: none;
        }

        .item-search-input:focus {
            border-color: #174894;
            box-shadow: 0 0 0 3px rgba(23,72,148,0.12);
        }

        .filter-form select {
            padding: 11px 14px;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            font-size: 14px;
        }

        .filter-form button {
            padding: 11px 16px;
            background: #174894;
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .filter-form button:hover {
            background: #123f84;
        }

        .btn {
            display: inline-block;
            padding: 12px 18px;
            background: #174894;
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .btn:hover {
            background: #123f84;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 1250px;
            border-collapse: collapse;
            border-radius: 14px;
            overflow: hidden;
            table-layout: fixed;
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
            vertical-align: top;
        }

        tr:hover {
            background: #f8fafc;
        }

        .col-no {
            width: 60px;
        }

        .col-img {
            width: 120px;
        }

        .col-code {
            width: 130px;
        }

        .col-name {
            width: 170px;
        }

        .col-category {
            width: 210px;
        }

        .col-original {
            width: 120px;
        }

        .col-available {
            width: 130px;
        }

        .col-status {
            width: 170px;
        }

        .col-desc {
            width: 300px;
        }

        .col-action {
            width: 250px;
        }

        .item-img {
            width: 82px;
            height: 62px;
            border-radius: 10px;
            object-fit: cover;
            background: #f1f5f9;
        }

        .no-picture {
            width: 82px;
            height: 62px;
            border-radius: 10px;
            background: #f1f5f9;
            border: 1px dashed #cbd5e1;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            text-align: center;
            padding: 6px;
            line-height: 1.2;
        }

        .item-name-link {
            color: #123f84;
            font-weight: bold;
            text-decoration: none;
            display: block;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .item-name-link:hover {
            text-decoration: underline;
        }

        .desc-text {
            max-width: 100%;
            line-height: 1.35;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .status {
            padding: 7px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
            white-space: nowrap;
        }

        .available {
            background: #dcfce7;
            color: #166534;
        }

        .not-available {
            background: #fee2e2;
            color: #991b1b;
        }

        .maintenance {
            background: #fef3c7;
            color: #92400e;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #64748b;
            background: #f8fafc;
            border-radius: 14px;
            border: 1px dashed #cbd5e1;
        }

        .category-label {
            display: inline-block;
            background: #e0f2fe;
            color: #075985;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
            max-width: 170px;
            line-height: 1.25;
        }

        .action-wrapper {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: nowrap;
            white-space: nowrap;
        }

        .action-wrapper form {
            margin: 0;
        }

        .view-btn,
        .edit-btn {
            display: inline-block;
            padding: 8px 12px;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
        }

        .view-btn {
            background: #0ea5e9;
        }

        .edit-btn {
            background: #f59e0b;
        }

        .delete-btn {
            padding: 8px 12px;
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            font-size: 13px;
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

            .category-grid {
                grid-template-columns: 1fr;
            }

            .section-header,
            .item-top {
                flex-direction: column;
                align-items: flex-start;
            }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .item-search-input {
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
            <a href="/admin/items" class="active">📦 Pengurusan Barangan</a>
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
            <div>
                <h1>Pengurusan Barangan</h1>
                <p>Pilih kategori terlebih dahulu sebelum mengisi maklumat barangan sewaan.</p>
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

        <section class="category-section">
            <div class="section-header">
                <h2>Kategori Barangan</h2>
            </div>

            <div class="category-grid" id="categoryList">

                <a href="/admin/items?category_id=all&status={{ $selectedStatus ?? 'all' }}&search={{ urlencode($search ?? '') }}"
                   class="category-card all-card {{ $selectedCategoryId == 'all' ? 'active' : '' }}">

                    <h3>Semua</h3>
                    <p>Tekan untuk melihat semua barang daripada semua kategori.</p>
                </a>

                @foreach($categories as $category)
                    <a href="/admin/items?category_id={{ $category->id }}&status={{ $selectedStatus ?? 'all' }}&search={{ urlencode($search ?? '') }}"
                       class="category-card {{ $selectedCategoryId == $category->id ? 'active' : '' }}">

                        <h3>{{ $category->name }}</h3>
                        <p>Tekan untuk melihat dan menambah barang dalam kategori ini.</p>
                    </a>
                @endforeach

            </div>
        </section>

        <section class="item-section">

            <div class="item-top">
                <div>
                    @if($selectedCategoryId == 'all')
                        <h2>Senarai Semua Barangan</h2>
                        <p>Senarai semua barang yang telah didaftarkan dalam sistem.</p>
                    @elseif($selectedCategory)
                        <h2>Senarai Barangan: {{ $selectedCategory->name }}</h2>
                        <p>Senarai barang yang telah didaftarkan bagi kategori ini.</p>
                    @else
                        <h2>Senarai Barangan</h2>
                        <p>Sila pilih kategori terlebih dahulu untuk melihat senarai barangan.</p>
                    @endif
                </div>

                @if($selectedCategory)
                    <a href="/admin/items/create?category_id={{ $selectedCategory->id }}" class="btn">
                        + Tambah Barang
                    </a>
                @endif
            </div>

            @if($selectedCategory || $selectedCategoryId == 'all')

                <form method="GET" action="/admin/items" class="filter-form">
                    <input type="hidden" name="category_id" value="{{ $selectedCategoryId ?? 'all' }}">

                    <input 
                        type="text" 
                        name="search" 
                        class="item-search-input"
                        placeholder="Carian Kod / Nama / Deskripsi..."
                        value="{{ $search ?? '' }}"
                    >

                    <select name="status">
                        <option value="all" {{ ($selectedStatus ?? 'all') == 'all' ? 'selected' : '' }}>Semua Status</option>
                        <option value="Available" {{ ($selectedStatus ?? '') == 'Available' ? 'selected' : '' }}>Available</option>
                        <option value="Not Available" {{ ($selectedStatus ?? '') == 'Not Available' ? 'selected' : '' }}>Not Available</option>
                        <option value="Under Maintenance" {{ ($selectedStatus ?? '') == 'Under Maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                    </select>

                    <button type="submit">Tapis Senarai</button>
                </form>

                <div class="table-wrapper">
                    <table>
                        <colgroup>
                            <col class="col-no">
                            <col class="col-img">
                            <col class="col-code">
                            <col class="col-name">

                            @if($selectedCategoryId == 'all')
                                <col class="col-category">
                            @endif

                            <col class="col-original">
                            <col class="col-available">
                            <col class="col-status">
                            <col class="col-desc">
                            <col class="col-action">
                        </colgroup>

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Gambar</th>
                                <th>Kod Item</th>
                                <th>Nama Barang</th>

                                @if($selectedCategoryId == 'all')
                                    <th>Kategori</th>
                                @endif

                                <th>Kuantiti Asal</th>
                                <th>Kuantiti Sedia Ada</th>
                                <th>Status</th>
                                <th>Deskripsi</th>
                                <th>Tindakan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($items as $item)
                                @php
                                    $statusClass = 'available';

                                    if ($item->status == 'Not Available') {
                                        $statusClass = 'not-available';
                                    } elseif ($item->status == 'Under Maintenance') {
                                        $statusClass = 'maintenance';
                                    }

                                    $listImages = $item->image_urls ?? [];

                                    if (is_string($listImages)) {
                                        $decodedImages = json_decode($listImages, true);
                                        $listImages = is_array($decodedImages) ? $decodedImages : [];
                                    }

                                    if (!is_array($listImages)) {
                                        $listImages = [];
                                    }

                                    if (count($listImages) == 0 && $item->image_url) {
                                        $listImages[] = $item->image_url;
                                    }
                                @endphp

                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        @if(count($listImages) > 0)
                                            <img src="{{ $listImages[0] }}" class="item-img" alt="Gambar Barang">
                                        @else
                                            <div class="no-picture">
                                                No picture uploaded
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $item->item_code ?? '-' }}
                                    </td>

                                    <td>
                                        <a href="/admin/items/{{ $item->id }}" class="item-name-link">
                                            {{ $item->name }}
                                        </a>
                                    </td>

                                    @if($selectedCategoryId == 'all')
                                        <td>
                                            <span class="category-label">
                                                {{ $item->category->name ?? '-' }}
                                            </span>
                                        </td>
                                    @endif

                                    <td>{{ $item->original_quantity ?? $item->quantity }}</td>

                                    <td>{{ $item->quantity }}</td>

                                    <td>
                                        <span class="status {{ $statusClass }}">
                                            {{ $item->status }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="desc-text">
                                            {{ $item->description ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        <div class="action-wrapper">
                                            <a href="/admin/items/{{ $item->id }}" class="view-btn">View</a>

                                            <a href="/admin/items/{{ $item->id }}/edit" class="edit-btn">Edit</a>

                                            <form 
                                                action="/admin/items/{{ $item->id }}/delete" 
                                                method="POST" 
                                                onsubmit="return confirm('Adakah anda pasti mahu padam barang ini?');"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <input 
                                                    type="hidden" 
                                                    name="category_id" 
                                                    value="{{ $selectedCategoryId == 'all' ? $item->category_id : $selectedCategoryId }}"
                                                >

                                                <button type="submit" class="delete-btn">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $selectedCategoryId == 'all' ? '10' : '9' }}" class="empty">
                                        Tiada barang didaftarkan dalam kategori ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            @else
                <div class="empty">
                    Sila pilih kategori barangan dahulu sebelum mengisi atau melihat maklumat barang.
                </div>
            @endif

        </section>

    </main>

</div>

<script>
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