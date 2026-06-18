@extends('client.layout')

@section('content')
<div class="page">
    <section class="section">
        <div class="section-head">
            <div>
                <h2>Status Temu Janji</h2>
                <p>Cancelled dan Completed hanya dipaparkan selama 3 hari di halaman ini.</p>
            </div>
            <a class="btn btn-primary" href="{{ route('client.items') }}">Buat Tempahan Baru</a>
        </div>

        <div class="card card-pad" style="margin-bottom:18px;">
            <form method="GET" action="{{ route('client.status') }}" style="display:flex;gap:14px;align-items:end;flex-wrap:wrap;">
                <div style="flex:1;min-width:260px;">
                    <label style="display:block;margin-bottom:8px;font-weight:900;color:var(--muted);">Tapis Status</label>
                    <select name="status" class="form-control">
                        @php $selectedStatus = $selectedStatus ?? 'all'; @endphp
                        <option value="all" {{ $selectedStatus === 'all' ? 'selected' : '' }}>Semua</option>
                        <option value="pending" {{ $selectedStatus === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ $selectedStatus === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="not_completed" {{ in_array($selectedStatus, ['not completed','not_completed']) ? 'selected' : '' }}>Not Completed</option>
                        <option value="not_returned" {{ in_array($selectedStatus, ['not returned','not_returned']) ? 'selected' : '' }}>Not Returned</option>
                        <option value="cancelled" {{ $selectedStatus === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        <option value="completed" {{ $selectedStatus === 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>

                <button class="btn btn-blue" type="submit">Tapis</button>
            </form>
        </div>

        <div class="card card-pad">
            @if($appointments->isEmpty())
                <div class="empty-box">Tiada temu janji buat masa ini.</div>
            @else
                @php
                    $hasDeletableAppointments = $appointments->contains(function ($appointment) use ($helpers) {
                        return $helpers->helperCanClientDelete($appointment);
                    });
                    $hasDeleteRoute = \Illuminate\Support\Facades\Route::has('client.status.delete');
                @endphp

                @if($hasDeletableAppointments)
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;margin-bottom:18px;">
                        <button class="btn btn-outline" type="button" id="toggleStatusDeleteMode">Pilih rekod untuk dipadam</button>

                        <div id="statusDeleteToolbar" style="display:none;align-items:center;gap:14px;flex-wrap:wrap;">
                            <label style="display:flex;align-items:center;gap:10px;font-weight:900;color:var(--deep-blue);cursor:pointer;">
                                <input type="checkbox" id="selectAllDeleteStatus" style="width:18px;height:18px;">
                                Pilih Semua
                            </label>

                            <button
                                class="btn btn-red"
                                type="button"
                                id="deleteSelectedStatusBtn"
                                {{ $hasDeleteRoute ? '' : 'disabled' }}
                                title="{{ $hasDeleteRoute ? 'Padam rekod yang dipilih' : 'Route delete belum ditambah' }}">
                                Padam Dipilih
                            </button>

                            <button class="btn btn-outline" type="button" id="cancelStatusDeleteMode">Batal</button>
                        </div>
                    </div>
                @endif

                <div class="grid grid-3">
                    @foreach($appointments as $appointment)
                        @php
                            $status = $helpers->helperDisplayStatus($appointment);
                            $statusKey = strtolower(str_replace(' ', '-', $status));
                            $canDelete = $helpers->helperCanClientDelete($appointment);
                            $deleteAction = \Illuminate\Support\Facades\Route::has('client.status.delete')
                                ? route('client.status.delete', $appointment->id)
                                : null;
                        @endphp

                        <div class="card card-pad status-card" data-select-card="{{ $canDelete ? '1' : '0' }}" style="position:relative;">
                            @if($canDelete && $deleteAction)
                                <label class="status-delete-box" style="display:none;align-items:center;gap:8px;font-weight:900;color:var(--muted);cursor:pointer;margin-bottom:12px;">
                                    <input
                                        type="checkbox"
                                        class="status-delete-check"
                                        data-delete-url="{{ $deleteAction }}"
                                        style="width:18px;height:18px;">
                                    Pilih
                                </label>
                            @endif

                            <div style="display:flex;justify-content:space-between;gap:12px;align-items:flex-start;">
                                <h3 style="margin:0;color:var(--deep-blue);font-size:22px;">{{ $helpers->helperItemTitleSummary($appointment) }}</h3>
                                <span class="badge {{ $statusKey }}">{{ $status }}</span>
                            </div>

                            <div style="display:grid;grid-template-columns:120px 1fr;gap:10px 12px;margin:16px 0 4px;color:var(--muted);font-weight:900;">
                                <div>Kategori</div>
                                <div style="color:var(--deep-blue);">: {{ $helpers->helperItemCategorySummary($appointment) }}</div>
                                <div>Kuantiti</div>
                                <div style="color:var(--deep-blue);">: {{ $helpers->helperItemQuantity($appointment) }}</div>
                            </div>

                            <div class="info-grid" style="margin:18px 0;">
                                <div class="info-box">
                                    <label>Tarikh Temu Janji</label>
                                    <strong>{{ $helpers->helperPickupDate($appointment) }}</strong>
                                </div>
                                <div class="info-box">
                                    <label>Jangkaan Pulang</label>
                                    <strong>{{ $helpers->helperReturnDate($appointment) }}</strong>
                                </div>
                            </div>

                            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                                <a class="btn btn-blue" href="{{ route('client.status.show', $appointment->id) }}">Lihat</a>

                                @if(in_array(strtolower($status), ['pending','confirmed']))
                                    <form method="POST" action="{{ route('client.status.cancel', $appointment->id) }}">
                                        @csrf
                                        <button class="btn btn-red" type="submit" onclick="return confirm('Batalkan temu janji ini?')">Cancel</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const toggleBtn = document.getElementById('toggleStatusDeleteMode');
    const cancelBtn = document.getElementById('cancelStatusDeleteMode');
    const toolbar = document.getElementById('statusDeleteToolbar');
    const selectAll = document.getElementById('selectAllDeleteStatus');
    const deleteBtn = document.getElementById('deleteSelectedStatusBtn');
    const boxes = Array.from(document.querySelectorAll('.status-delete-box'));
    const checks = Array.from(document.querySelectorAll('.status-delete-check'));
    const cards = Array.from(document.querySelectorAll('.status-card'));
    let deleteMode = false;

    function setDeleteMode(active) {
        deleteMode = active;
        if (toolbar) toolbar.style.display = active ? 'flex' : 'none';
        if (toggleBtn) toggleBtn.style.display = active ? 'none' : 'inline-flex';
        boxes.forEach(box => box.style.display = active ? 'flex' : 'none');
        if (!active) {
            checks.forEach(check => check.checked = false);
            if (selectAll) selectAll.checked = false;
        }
    }

    if (toggleBtn) toggleBtn.addEventListener('click', () => setDeleteMode(true));
    if (cancelBtn) cancelBtn.addEventListener('click', () => setDeleteMode(false));

    if (selectAll) {
        selectAll.addEventListener('change', function () {
            checks.forEach(check => check.checked = selectAll.checked);
        });
    }

    cards.forEach(card => {
        let timer = null;
        const canSelect = card.dataset.selectCard === '1';
        const start = () => {
            if (!canSelect || deleteMode) return;
            timer = setTimeout(() => setDeleteMode(true), 3000);
        };
        const stop = () => {
            if (timer) clearTimeout(timer);
            timer = null;
        };
        card.addEventListener('mousedown', start);
        card.addEventListener('mouseup', stop);
        card.addEventListener('mouseleave', stop);
        card.addEventListener('touchstart', start, { passive: true });
        card.addEventListener('touchend', stop);
        card.addEventListener('touchcancel', stop);
    });

    if (deleteBtn) {
        deleteBtn.addEventListener('click', async function () {
            const selected = checks.filter(check => check.checked);

            if (selected.length === 0) {
                alert('Sila pilih rekod Cancelled atau Completed yang ingin dipadam.');
                return;
            }

            if (!confirm('Padam ' + selected.length + ' rekod yang dipilih daripada paparan client?')) {
                return;
            }

            deleteBtn.disabled = true;
            deleteBtn.textContent = 'Memadam...';

            try {
                for (const check of selected) {
                    const response = await fetch(check.dataset.deleteUrl, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'Content-Type': 'application/x-www-form-urlencoded'
                        },
                        body: '_method=DELETE'
                    });

                    if (!response.ok) throw new Error('Gagal padam salah satu rekod.');
                }

                window.location.reload();
            } catch (error) {
                alert(error.message || 'Gagal memadam rekod yang dipilih.');
                deleteBtn.disabled = false;
                deleteBtn.textContent = 'Padam Dipilih';
            }
        });
    }
})();
</script>
@endpush
