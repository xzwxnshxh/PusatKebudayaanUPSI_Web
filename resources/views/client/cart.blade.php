@extends('client.layout')

@section('content')
<div class="page">
    <section class="section">
        <div class="section-head">
            <div>
                <h2>Troli Sewaan</h2>
                <p>Semak barangan yang dipilih sebelum membuat temu janji.</p>
            </div>
            <a class="btn btn-outline" href="{{ route('client.items') }}">+ Tambah Barang</a>
        </div>

        <div class="card card-pad cart-page-card">
            @if(empty($cart))
                <div class="empty-box">Troli masih kosong.</div>
            @else
                @php
                    $categoryMap = $categoryMap ?? [];
                    $groupedCart = collect($cart)->groupBy(function ($row) use ($categoryMap) {
                        $categoryId = $row['category_id'] ?? null;
                        return $row['category_name'] ?? ($categoryId && isset($categoryMap[$categoryId]) ? $categoryMap[$categoryId] : 'Lain-lain');
                    }, true);
                    $totalCart = count($cart);
                @endphp

                <form method="POST" action="{{ route('client.cart.update') }}" id="cartForm">
                    @csrf

                    <div class="cart-category-list">
                        @foreach($groupedCart as $categoryName => $rows)
                            <div class="cart-category-card">
                                <div class="cart-category-head">
                                    <label class="check-wrap">
                                        <input type="checkbox" class="category-check" checked>
                                        <span>{{ $categoryName }}</span>
                                    </label>
                                    <span class="category-count">{{ count($rows) }} item</span>
                                </div>

                                <div class="cart-items-list">
                                    @foreach($rows as $key => $row)
                                        <div class="cart-item-row">
                                            <label class="check-wrap item-check-wrap">
                                                <input type="checkbox" name="selected_items[]" value="{{ $key }}" class="item-check" checked>
                                            </label>

                                            @if(!empty($row['image']))
                                                <img class="cart-item-img" src="{{ $row['image'] }}" alt="{{ $row['name'] ?? 'Barangan' }}">
                                            @else
                                                <div class="cart-item-img cart-no-image">No Image</div>
                                            @endif

                                            <div class="cart-item-info">
                                                <h3>{{ $row['name'] ?? 'Barangan' }}</h3>
                                                <p>Kuantiti tersedia: {{ $row['available_quantity'] ?? '-' }}</p>
                                                <span class="badge {{ strtolower(str_replace(' ', '-', $row['status'] ?? 'Available')) }}">{{ $row['status'] ?? 'Available' }}</span>
                                            </div>

                                            <div class="qty-control">
                                                <button type="button" class="qty-btn" data-action="minus">−</button>
                                                <input type="number" name="quantities[{{ $key }}]" value="{{ $row['quantity'] ?? 1 }}" min="1" max="{{ $row['available_quantity'] ?? 999 }}">
                                                <button type="button" class="qty-btn" data-action="plus">+</button>
                                            </div>

                                            <a class="cart-remove" href="{{ route('client.cart.remove', $key) }}" onclick="return confirm('Padam barang ini daripada troli?')">Padam</a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="cart-bottom-bar">
                        <label class="check-wrap select-all-wrap">
                            <input type="checkbox" id="selectAllCart" checked>
                            <span>All</span>
                        </label>

                        <div class="cart-actions-right">
                            <a class="btn btn-soft" href="{{ route('client.cart.clear') }}" onclick="return confirm('Kosongkan troli?')">Kosongkan Troli</a>
                            <button class="btn btn-primary" type="submit" name="intent" value="booking">Buat Temu Janji ({{ $totalCart }})</button>
                        </div>
                    </div>
                </form>
            @endif
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    const selectAll = document.getElementById('selectAllCart');
    const itemChecks = [...document.querySelectorAll('.item-check')];
    const categoryChecks = [...document.querySelectorAll('.category-check')];

    function syncSelectAll() {
        if (!selectAll) return;
        selectAll.checked = itemChecks.length > 0 && itemChecks.every(check => check.checked);
    }

    if (selectAll) {
        selectAll.addEventListener('change', () => {
            itemChecks.forEach(check => check.checked = selectAll.checked);
            categoryChecks.forEach(check => check.checked = selectAll.checked);
        });
    }

    categoryChecks.forEach(categoryCheck => {
        categoryCheck.addEventListener('change', () => {
            const card = categoryCheck.closest('.cart-category-card');
            card.querySelectorAll('.item-check').forEach(check => check.checked = categoryCheck.checked);
            syncSelectAll();
        });
    });

    itemChecks.forEach(check => {
        check.addEventListener('change', () => {
            const card = check.closest('.cart-category-card');
            const cardChecks = [...card.querySelectorAll('.item-check')];
            const categoryCheck = card.querySelector('.category-check');
            categoryCheck.checked = cardChecks.every(rowCheck => rowCheck.checked);
            syncSelectAll();
        });
    });

    document.querySelectorAll('.qty-control').forEach(control => {
        const input = control.querySelector('input');
        control.querySelectorAll('.qty-btn').forEach(button => {
            button.addEventListener('click', () => {
                const current = parseInt(input.value || '1', 10);
                const min = parseInt(input.min || '1', 10);
                const max = parseInt(input.max || '999', 10);

                if (button.dataset.action === 'plus') {
                    input.value = Math.min(max, current + 1);
                } else {
                    input.value = Math.max(min, current - 1);
                }
            });
        });
    });
</script>
@endpush
