<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Butiran Barang</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #eef3fb;
            color: #111827;
            padding: 35px;
        }

        .container {
            max-width: 1350px;
            margin: 0 auto;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 16px 20px;
            border-radius: 14px;
            margin-bottom: 22px;
            font-weight: bold;
            font-size: 16px;
        }

        .details-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 8px 25px rgba(15,23,42,0.08);
            display: grid;
            grid-template-columns: 520px 1fr;
            gap: 35px;
        }

        .image-box {
            width: 100%;
        }

        .main-img {
            width: 100%;
            height: 470px;
            object-fit: contain;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            background: #f8fafc;
            padding: 10px;
        }

        .no-image {
            width: 100%;
            height: 470px;
            border-radius: 16px;
            background: #f1f5f9;
            border: 1px dashed #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            text-align: center;
            font-size: 16px;
            font-weight: bold;
        }

        .thumb-row {
            display: flex;
            gap: 12px;
            margin-top: 14px;
            flex-wrap: wrap;
        }

        .thumb-img {
            width: 90px;
            height: 78px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid #e5e7eb;
            cursor: pointer;
            background: #f8fafc;
            transition: 0.2s ease;
        }

        .thumb-img:hover {
            border-color: #174894;
            transform: scale(1.04);
        }

        .info-box {
            padding-top: 5px;
        }

        h1 {
            margin: 0 0 8px;
            font-size: 38px;
            color: #111827;
            font-weight: 800;
        }

        .item-id {
            color: #64748b;
            margin-bottom: 28px;
            font-size: 15px;
        }

        .detail-row {
            display: grid;
            grid-template-columns: 180px 1fr;
            margin-bottom: 20px;
            gap: 18px;
            align-items: start;
        }

        .detail-label {
            font-weight: bold;
            color: #111827;
            font-size: 16px;
        }

        .detail-value {
            color: #1e293b;
            line-height: 1.6;
            font-size: 16px;
        }

        .status {
            padding: 9px 16px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: bold;
            display: inline-block;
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

        .action-card {
            background: white;
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 8px 25px rgba(15,23,42,0.08);
            margin-top: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .back-btn {
            padding: 14px 22px;
            background: #e0f2fe;
            color: #075985;
            border-radius: 13px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
        }

        .back-btn:hover {
            background: #bae6fd;
        }

        .right-actions {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .edit-btn {
            padding: 14px 22px;
            background: #f59e0b;
            color: white;
            border-radius: 13px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
        }

        .edit-btn:hover {
            background: #d97706;
        }

        .delete-form {
            margin: 0;
        }

        .delete-btn {
            padding: 14px 22px;
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 13px;
            font-weight: bold;
            cursor: pointer;
            font-size: 15px;
        }

        .delete-btn:hover {
            background: #b91c1c;
        }

        @media(max-width: 950px) {
            body {
                padding: 20px;
            }

            .details-card {
                grid-template-columns: 1fr;
                padding: 22px;
            }

            .main-img,
            .no-image {
                height: 360px;
            }

            h1 {
                font-size: 30px;
            }

            .detail-row {
                grid-template-columns: 1fr;
                gap: 5px;
            }

            .action-card {
                flex-direction: column;
                gap: 14px;
                align-items: stretch;
            }

            .right-actions {
                width: 100%;
                flex-direction: column;
            }

            .edit-btn,
            .delete-btn,
            .back-btn {
                width: 100%;
                text-align: center;
            }

            .delete-form {
                width: 100%;
            }
        }
    </style>
</head>

<body>

@php
    $statusClass = 'available';

    if ($item->status == 'Not Available') {
        $statusClass = 'not-available';
    } elseif ($item->status == 'Under Maintenance') {
        $statusClass = 'maintenance';
    }

    $images = $item->image_urls ?? [];

    if (is_string($images)) {
        $decodedImages = json_decode($images, true);
        $images = is_array($decodedImages) ? $decodedImages : [];
    }

    if (!is_array($images)) {
        $images = [];
    }

    if (count($images) == 0 && $item->image_url) {
        $images[] = $item->image_url;
    }

    $tarikhDaftar = '-';

    if ($item->created_at) {
        $tarikhDaftar = \Carbon\Carbon::parse($item->created_at)->format('d/m/Y');
    }
@endphp

<div class="container">

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="details-card">

        <div class="image-box">
            @if(count($images) > 0)
                <img src="{{ $images[0] }}" class="main-img" id="mainImage" alt="Gambar Barang">

                <div class="thumb-row">
                    @foreach($images as $image)
                        <img 
                            src="{{ $image }}" 
                            class="thumb-img" 
                            alt="Thumbnail Barang"
                            onclick="document.getElementById('mainImage').src=this.src"
                        >
                    @endforeach
                </div>
            @else
                <div class="no-image">
                    No picture uploaded
                </div>
            @endif
        </div>

        <div class="info-box">
            <h1>{{ $item->name }}</h1>

            <div class="item-id">
                ID Sistem: ITEM-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}
            </div>

            <div class="detail-row">
                <div class="detail-label">Kod Item:</div>
                <div class="detail-value">
                    {{ $item->item_code ?? '-' }}
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Kategori:</div>
                <div class="detail-value">
                    {{ $item->category->name ?? '-' }}
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Status:</div>
                <div class="detail-value">
                    <span class="status {{ $statusClass }}">
                        {{ $item->status }}
                    </span>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Penerangan:</div>
                <div class="detail-value">
                    {{ $item->description ?? '-' }}
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Kuantiti Asal:</div>
                <div class="detail-value">
                    {{ $item->original_quantity ?? $item->quantity }}
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Kuantiti Sedia Ada:</div>
                <div class="detail-value">
                    {{ $item->quantity }}
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Tarikh Daftar:</div>
                <div class="detail-value">
                    {{ $tarikhDaftar }}
                </div>
            </div>
        </div>

    </div>

    <div class="action-card">
        <a href="/admin/items?category_id={{ $item->category_id }}" class="back-btn">
            ← Back to List
        </a>

        <div class="right-actions">
            <a href="/admin/items/{{ $item->id }}/edit" class="edit-btn">
                ✎ Edit Item
            </a>

            <form 
                action="/admin/items/{{ $item->id }}/delete" 
                method="POST" 
                class="delete-form"
                onsubmit="return confirm('Adakah anda pasti mahu padam barang ini?');"
            >
                @csrf
                @method('DELETE')

                <input type="hidden" name="category_id" value="{{ $item->category_id }}">

                <button type="submit" class="delete-btn">
                    🗑 Delete Item
                </button>
            </form>
        </div>
    </div>

</div>

</body>
</html>