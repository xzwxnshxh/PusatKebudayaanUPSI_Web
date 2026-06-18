@extends('client.layout')

@section('content')
<div class="page">
    <section class="section">
        <a class="btn btn-outline" href="{{ route('client.items') }}">← Kembali</a>
        <div style="height:18px;"></div>

        <div class="card card-pad detail-hero">
            <div>
                @if(!empty($images))
                    <div class="item-image-slider" id="itemImageSlider" style="position:relative;overflow:hidden;border-radius:24px;">
                        @foreach($images as $index => $image)
                            <img
                                class="detail-image item-slide"
                                src="{{ $image }}"
                                alt="{{ $item->name }}"
                                style="{{ $index === 0 ? 'opacity:1;position:relative;' : 'opacity:0;position:absolute;inset:0;' }}transition:opacity .45s ease;width:100%;height:100%;object-fit:cover;"
                            >
                        @endforeach

                        @if(count($images) > 1)
                            <div class="item-slide-dots" style="position:absolute;left:0;right:0;bottom:16px;display:flex;justify-content:center;gap:8px;z-index:5;">
                                @foreach($images as $index => $image)
                                    <span
                                        class="{{ $index === 0 ? 'active' : '' }}"
                                        style="width:{{ $index === 0 ? '28px' : '10px' }};height:10px;border-radius:999px;background:{{ $index === 0 ? 'var(--gold)' : 'rgba(255,255,255,.65)' }};display:block;transition:all .3s ease;"
                                    ></span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @else
                    <div class="detail-image" style="display:flex;align-items:center;justify-content:center;color:var(--muted);font-weight:900;">No Image</div>
                @endif
            </div>

            <div>
                @php
                    $status = $helpers->helperItemStatus($item);
                    $statusClass = strtolower(str_replace(' ', '-', $status));
                    $categoryName = $category->name ?? ($item->category_name ?? $item->category ?? '-');
                    $categoryLower = strtolower($categoryName);
                    $isEquipmentCategory = str_contains($categoryLower, 'muzik')
                        || str_contains($categoryLower, 'peralatan')
                        || str_contains($categoryLower, 'instrument')
                        || str_contains($categoryLower, 'tradisional');

                    $rulesTitle = $isEquipmentCategory
                        ? 'Syarat dan Peraturan Untuk Sewaan Peralatan'
                        : 'Syarat dan Peraturan Untuk Sewaan Busana';

                    $rulesItemLabel = $isEquipmentCategory ? 'peralatan' : 'pakaian/aksesori';
                    $isAvailable = strtolower($status) === 'available' && (int)($item->quantity ?? 0) > 0;
                @endphp

                <span class="badge {{ $statusClass }}">{{ $status }}</span>
                <h2 style="font-size:42px;margin:16px 0 8px;color:var(--deep-blue);">{{ $item->name }}</h2>
                <p class="meta" style="font-size:18px;">{{ $categoryName }}</p>

                <div class="info-grid" style="margin:24px 0;">
                    <div class="info-box">
                        <label>Kuantiti Tersedia</label>
                        <strong>{{ $item->quantity ?? 0 }}</strong>
                    </div>
                    <div class="info-box">
                        <label>Status</label>
                        <span class="badge {{ $statusClass }}">{{ $status }}</span>
                    </div>
                </div>

                <div class="info-box">
                    <label>Deskripsi</label>
                    <p class="meta" style="margin:0;">{{ $item->description ?? 'Tiada deskripsi.' }}</p>
                </div>

                <div class="rental-rules" style="margin-top:18px;">
                    <h3>{{ $rulesTitle }}</h3>
                    <ol>
                        <li>Permohonan hendaklah dibuat sekurang-kurangnya 3 hari bekerja sebelum tarikh digunakan.</li>
                        <li>Pemohon bertanggungjawab sepenuhnya ke atas {{ $rulesItemLabel }} yang disewa dan jika berlaku kehilangan atau kerosakan, kos ganti rugi akan dikenakan kepada pemohon berdasarkan kos pembelian atau harga terkini (mana yang lebih tinggi).</li>
                        <li>Jika tidak menjelaskan kos ganti rugi dalam masa yang telah ditetapkan, Universiti berhak untuk membuat potongan gaji (staf) / menahan skrol pengajian (pelajar).</li>
                        <li>Pemohon perlu menyediakan tenaga pekerja untuk mengambil {{ $rulesItemLabel }} dan memulangkan semula ke tempat yang asal.</li>
                        <li>Pihak Pusat Kebudayaan berhak menarik balik kelulusan sewaan jika berlaku pertindihan program utama universiti yang perlu didahulukan.</li>
                    </ol>
                    <div class="rules-note">
                        <strong>NOTA:</strong> Tempahan terus tidak dibenarkan melalui aplikasi. Sila buat janji temu untuk perbincangan atau melihat barangan dengan pihak pengurusan.
                    </div>
                </div>

                @if($isAvailable)
                    <form method="POST" action="{{ route('client.cart.add', $item->id) }}" style="margin-top:22px;display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
                        @csrf
                        <input class="input" type="number" name="quantity" min="1" max="{{ $item->quantity ?? 1 }}" value="1" style="width:130px;">
                        <button class="btn btn-primary" type="submit">Tambah ke Troli</button>
                        <button class="btn btn-blue" type="submit" name="direct_booking" value="1">Buat Temu Janji</button>
                    </form>
                @else
                    <div class="empty-box" style="margin-top:22px;">Barang ini tidak tersedia untuk ditempah buat masa ini.</div>
                @endif
            </div>
        </div>
    </section>
</div>
@if(!empty($images) && count($images) > 1)
    <script>
        (function () {
            const slides = document.querySelectorAll('#itemImageSlider .item-slide');
            const dots = document.querySelectorAll('#itemImageSlider .item-slide-dots span');

            if (slides.length <= 1) {
                return;
            }

            let current = 0;

            setInterval(function () {
                slides[current].style.opacity = '0';
                slides[current].style.position = 'absolute';
                slides[current].style.inset = '0';

                if (dots[current]) {
                    dots[current].classList.remove('active');
                    dots[current].style.width = '10px';
                    dots[current].style.background = 'rgba(255,255,255,.65)';
                }

                current = (current + 1) % slides.length;

                slides[current].style.opacity = '1';
                slides[current].style.position = 'relative';
                slides[current].style.inset = 'auto';

                if (dots[current]) {
                    dots[current].classList.add('active');
                    dots[current].style.width = '28px';
                    dots[current].style.background = 'var(--gold)';
                }
            }, 3000);
        })();
    </script>
@endif

@endsection
