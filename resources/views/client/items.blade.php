@extends('client.layout')

@section('content')
<div class="page">
    <section class="section">
        <div class="section-head">
            <div>
                <h2>Senarai Barangan</h2>
                <p>Lihat barangan sewaan mengikut kategori dan status ketersediaan.</p>
            </div>
            <a class="btn btn-primary" href="{{ route('client.cart') }}">Lihat Troli</a>
        </div>

        <div class="card card-pad">
            <form class="filter-box" method="GET" action="{{ route('client.items') }}">
                <input class="input" type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama barang / deskripsi..." style="min-width:280px;">
                <select name="category">
                    <option value="all">Semua Kategori</option>
                    <option value="pakaian" {{ request('category') === 'pakaian' ? 'selected' : '' }}>Pakaian & Aksesori Kebudayaan</option>
                    <option value="muzik" {{ request('category') === 'muzik' ? 'selected' : '' }}>Peralatan Muzik Moden / Tradisional</option>
                </select>
                <select name="status">
                    <option value="all">Semua Status</option>
                    <option value="Available" {{ request('status') === 'Available' ? 'selected' : '' }}>Available</option>
                    <option value="Not Available" {{ request('status') === 'Not Available' ? 'selected' : '' }}>Not Available</option>
                    <option value="Under Maintenance" {{ request('status') === 'Under Maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                </select>
                <button class="btn btn-blue" type="submit">Tapis Barangan</button>
            </form>

            @if($items->isEmpty())
                <div class="empty-box">Tiada barangan dijumpai.</div>
            @else
                <div class="grid grid-3">
                    @foreach($items as $item)
                        @php
                            $status = $helpers->helperItemStatus($item);
                            $image = $helpers->helperItemImage($item);
                            $category = $helpers->helperCategoryName($item, $categoryMap);
                        @endphp
                        <div class="card item-card">
                            @if($image)
                                <img class="item-image" src="{{ $image }}" alt="{{ $item->name }}">
                            @else
                                <div class="item-image" style="display:flex;align-items:center;justify-content:center;color:var(--muted);font-weight:900;">No Image</div>
                            @endif
                            <div>
                                <h3>{{ $item->name }}</h3>
                                <p class="meta">{{ $category }}</p>
                                <p class="meta">Kuantiti tersedia: <strong>{{ $item->quantity ?? 0 }}</strong></p>
                                <p><span class="badge {{ strtolower(str_replace(' ', '-', $status)) }}">{{ $status }}</span></p>
                                <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:14px;">
                                    <a class="btn btn-blue" href="{{ route('client.items.show', $item->id) }}">Lihat</a>
                                    @if(strtolower($status) === 'available')
                                        <form method="POST" action="{{ route('client.cart.add', $item->id) }}">
                                            @csrf
                                            <input type="hidden" name="quantity" value="1">
                                            <button class="btn btn-primary" type="submit">Tambah Troli</button>
                                        </form>
                                    @else
                                        <button class="btn btn-soft" type="button" disabled>Tidak Tersedia</button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</div>
@endsection
