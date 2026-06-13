<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang</title>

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
            max-width: 980px;
            margin: 0 auto;
            background: white;
            padding: 32px;
            border-radius: 20px;
            box-shadow: 0 8px 22px rgba(15,23,42,0.08);
            border-top: 6px solid #123f84;
        }

        h1 {
            margin: 0 0 10px;
            color: #123f84;
            font-size: 34px;
        }

        .subtitle {
            margin: 0 0 24px;
            color: #64748b;
            font-size: 15px;
        }

        .category-box {
            background: #e0f2fe;
            border: 1px solid #7dd3fc;
            color: #075985;
            padding: 15px 18px;
            border-radius: 13px;
            margin-bottom: 24px;
            font-weight: bold;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .error ul {
            margin: 8px 0 0;
            padding-left: 20px;
        }

        .form-card {
            border: 1px solid #e5e7eb;
            border-radius: 18px;
            padding: 24px;
            background: #ffffff;
        }

        .form-row {
            display: grid;
            grid-template-columns: 230px 1fr;
            gap: 20px;
            align-items: center;
            margin-bottom: 18px;
        }

        .form-row.top {
            align-items: flex-start;
        }

        label {
            font-weight: bold;
            font-size: 15px;
            color: #111827;
        }

        input, select, textarea {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            font-size: 15px;
            outline: none;
            background: white;
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #174894;
            box-shadow: 0 0 0 3px rgba(23,72,148,0.12);
        }

        input[readonly] {
            background: #f8fafc;
            color: #334155;
        }

        .file-upload-row {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .upload-preview-btn {
            width: auto;
            padding: 13px 16px;
            background: #0ea5e9;
            color: white;
            border: none;
            border-radius: 11px;
            font-weight: bold;
            cursor: pointer;
            white-space: nowrap;
        }

        .upload-preview-btn:hover {
            background: #0284c7;
        }

        .note {
            margin-top: 8px;
            color: #64748b;
            font-size: 13px;
            line-height: 1.5;
        }

        .preview-title {
            margin-top: 14px;
            font-size: 14px;
            font-weight: bold;
            color: #334155;
        }

        .preview-box {
            margin-top: 12px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .preview-item {
            width: 120px;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 13px;
            padding: 8px;
        }

        .preview-item img {
            width: 100%;
            height: 88px;
            object-fit: cover;
            border-radius: 10px;
            display: block;
            background: #f1f5f9;
        }

        .remove-preview {
            width: 100%;
            margin-top: 8px;
            padding: 8px;
            border: none;
            border-radius: 9px;
            background: #dc2626;
            color: white;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .remove-preview:hover {
            background: #b91c1c;
        }

        .no-preview {
            width: 130px;
            height: 88px;
            border-radius: 12px;
            background: #f1f5f9;
            border: 1px dashed #cbd5e1;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            text-align: center;
            padding: 10px;
            line-height: 1.3;
        }

        .btn-row {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 26px;
        }

        .save-btn {
            padding: 14px 22px;
            background: #174894;
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: bold;
            cursor: pointer;
            min-width: 120px;
        }

        .save-btn:hover {
            background: #123f84;
        }

        .cancel-btn {
            display: inline-block;
            padding: 14px 22px;
            background: #e5e7eb;
            color: #111827;
            text-decoration: none;
            border-radius: 12px;
            font-weight: bold;
            min-width: 120px;
            text-align: center;
        }

        .cancel-btn:hover {
            background: #d1d5db;
        }

        @media(max-width: 750px) {
            body {
                padding: 18px;
            }

            .container {
                padding: 24px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 8px;
            }

            .file-upload-row {
                flex-direction: column;
                align-items: stretch;
            }

            .btn-row {
                flex-direction: column-reverse;
            }

            .save-btn,
            .cancel-btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Tambah Barang Sewaan</h1>
    <p class="subtitle">Masukkan maklumat barang sewaan yang ingin didaftarkan dalam sistem.</p>

    <div class="category-box">
        Kategori Dipilih: {{ $selectedCategory->name }}
    </div>

    @if($errors->any())
        <div class="error">
            Sila semak maklumat berikut:
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/admin/items/store" method="POST" enctype="multipart/form-data" class="form-card">
        @csrf

        <input type="hidden" name="category_id" value="{{ $selectedCategory->id }}">

        <div class="form-row">
            <label>Kod Item</label>
            <input 
                type="text" 
                name="item_code" 
                placeholder="Contoh: PKK-001" 
                value="{{ old('item_code') }}" 
                required
            >
        </div>

        <div class="form-row">
            <label>Nama Barang</label>
            <input 
                type="text" 
                name="name" 
                placeholder="Contoh: Baju Melayu Lelaki" 
                value="{{ old('name') }}" 
                required
            >
        </div>

        <div class="form-row">
            <label>Kategori Barang</label>
            <input type="text" value="{{ $selectedCategory->name }}" readonly>
        </div>

        <div class="form-row top">
            <label>Gambar Barang Upload</label>

            <div>
                <div class="file-upload-row">
                    <input 
                        type="file" 
                        name="images[]" 
                        accept=".jpg,.jpeg,.png,.webp" 
                        multiple 
                        id="imageInput"
                    >

                    <button type="button" class="upload-preview-btn" id="uploadPreviewBtn">
                        Upload Gambar
                    </button>
                </div>

                <div class="note">
                    Pilih gambar dahulu, kemudian tekan <strong>Upload Gambar</strong>.
                    Maksimum 4 gambar. Boleh kosongkan jika tiada gambar.
                    Format dibenarkan: JPG, JPEG, PNG atau WEBP.
                </div>

                <div class="preview-title">Gambar yang dipilih:</div>

                <div id="previewContainer" class="preview-box">
                    <div class="no-preview">No picture uploaded</div>
                </div>
            </div>
        </div>

        <div class="form-row top">
            <label>Penerangan Barang</label>
            <textarea 
                name="description" 
                placeholder="Masukkan penerangan ringkas tentang barang"
            >{{ old('description') }}</textarea>
        </div>

        <div class="form-row">
            <label>Kuantiti Asal</label>
            <input 
                type="number" 
                name="original_quantity" 
                id="originalQuantityInput"
                min="0" 
                value="{{ old('original_quantity', 1) }}" 
                required
            >
        </div>

        <div class="form-row">
            <label>Kuantiti Sedia Ada</label>
            <input 
                type="number" 
                name="quantity" 
                id="quantityInput"
                min="0" 
                value="{{ old('quantity', 1) }}" 
                required
            >
        </div>

        <div class="form-row">
            <label>Status Barang</label>
            <select name="status" id="statusSelect" required>
                <option value="Available" {{ old('status', 'Available') == 'Available' ? 'selected' : '' }}>
                    Available
                </option>

                <option value="Not Available" {{ old('status') == 'Not Available' ? 'selected' : '' }}>
                    Not Available
                </option>

                <option value="Under Maintenance" {{ old('status') == 'Under Maintenance' ? 'selected' : '' }}>
                    Under Maintenance
                </option>
            </select>
        </div>

        <div class="note">
            <strong>Nota:</strong>
            Kuantiti asal ialah jumlah keseluruhan barang yang didaftarkan.
            Kuantiti sedia ada ialah jumlah barang yang masih boleh ditempah.
            Not Available akan menetapkan kuantiti sedia ada kepada 0.
            Under Maintenance boleh mempunyai kuantiti, tetapi client tidak boleh book.
        </div>

        <div class="btn-row">
            <a href="/admin/items?category_id={{ $selectedCategory->id }}" class="cancel-btn">
                Cancel
            </a>

            <button type="submit" class="save-btn">
                Save
            </button>
        </div>
    </form>

</div>

<script>
    const imageInput = document.getElementById('imageInput');
    const uploadPreviewBtn = document.getElementById('uploadPreviewBtn');
    const previewContainer = document.getElementById('previewContainer');

    let selectedFiles = [];
    let pendingFiles = [];

    imageInput.addEventListener('change', function () {
        pendingFiles = Array.from(this.files);
    });

    uploadPreviewBtn.addEventListener('click', function () {
        if (pendingFiles.length === 0) {
            alert('Sila pilih gambar dahulu.');
            return;
        }

        if ((selectedFiles.length + pendingFiles.length) > 4) {
            alert('Maksimum hanya 4 gambar sahaja.');
            pendingFiles = [];
            imageInput.value = '';
            syncFileInput();
            return;
        }

        selectedFiles = selectedFiles.concat(pendingFiles);
        pendingFiles = [];

        renderPreview();
        syncFileInput();
    });

    function renderPreview() {
        previewContainer.innerHTML = '';

        if (selectedFiles.length === 0) {
            previewContainer.innerHTML = '<div class="no-preview">No picture uploaded</div>';
            return;
        }

        selectedFiles.forEach((file, index) => {
            const reader = new FileReader();

            reader.onload = function (e) {
                const div = document.createElement('div');
                div.className = 'preview-item';

                div.innerHTML = `
                    <img src="${e.target.result}" alt="Preview">
                    <button type="button" class="remove-preview" onclick="removeSelectedImage(${index})">
                        Delete
                    </button>
                `;

                previewContainer.appendChild(div);
            };

            reader.readAsDataURL(file);
        });
    }

    function removeSelectedImage(index) {
        selectedFiles.splice(index, 1);
        renderPreview();
        syncFileInput();
    }

    function syncFileInput() {
        const dataTransfer = new DataTransfer();

        selectedFiles.forEach(file => {
            dataTransfer.items.add(file);
        });

        imageInput.files = dataTransfer.files;
    }

    const statusSelect = document.getElementById('statusSelect');
    const quantityInput = document.getElementById('quantityInput');
    const originalQuantityInput = document.getElementById('originalQuantityInput');

    function validateAvailableQuantity() {
        const originalQuantity = parseInt(originalQuantityInput.value || 0);
        const availableQuantity = parseInt(quantityInput.value || 0);

        if (availableQuantity > originalQuantity) {
            quantityInput.value = originalQuantity;
        }
    }

    function updateQuantityByStatus() {
        if (statusSelect.value === 'Not Available') {
            quantityInput.value = 0;
            quantityInput.readOnly = true;
            quantityInput.style.background = '#f1f5f9';
            quantityInput.style.cursor = 'not-allowed';
        } else {
            quantityInput.readOnly = false;
            quantityInput.style.background = 'white';
            quantityInput.style.cursor = 'text';

            if (quantityInput.value === '' || parseInt(quantityInput.value) < 0) {
                quantityInput.value = 1;
            }

            validateAvailableQuantity();
        }
    }

    statusSelect.addEventListener('change', updateQuantityByStatus);
    originalQuantityInput.addEventListener('input', validateAvailableQuantity);
    quantityInput.addEventListener('input', validateAvailableQuantity);
    updateQuantityByStatus();
</script>

</body>
</html>