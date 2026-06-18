@extends('client.layout')

@section('content')
<div class="page">
    <section class="section">
        <div class="section-head">
            <div>
                <h2>Rekod Sewaan</h2>
                <p>Senarai temu janji yang telah Completed atau Cancelled.</p>
            </div>
            <a class="btn btn-outline" href="{{ route('client.status') }}">Status Temu Janji</a>
        </div>

        <div class="card card-pad" style="margin-bottom:18px;">
            <form method="GET" action="{{ route('client.records') }}" style="display:flex;gap:14px;align-items:end;flex-wrap:wrap;">
                <div style="flex:1;min-width:240px;">
                    <label style="display:block;margin-bottom:8px;font-weight:900;color:var(--muted);">Tapis Status</label>
                    @php $selectedStatus = $selectedStatus ?? 'all'; @endphp
                    <select name="status" class="form-control">
                        <option value="all" {{ $selectedStatus === 'all' ? 'selected' : '' }}>Semua</option>
                        <option value="completed" {{ $selectedStatus === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ $selectedStatus === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div style="flex:1;min-width:200px;">
                    <label style="display:block;margin-bottom:8px;font-weight:900;color:var(--muted);">Tapis Tahun</label>
                    @php
                        $selectedYear = $selectedYear ?? 'all';
                        $recordYears = collect($recordYears ?? []);
                    @endphp
                    <select name="year" class="form-control">
                        <option value="all" {{ $selectedYear === 'all' ? 'selected' : '' }}>Semua Tahun</option>
                        @foreach($recordYears as $year)
                            <option value="{{ $year }}" {{ (string) $selectedYear === (string) $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>

                <button class="btn btn-blue" type="submit">Tapis</button>
            </form>
        </div>

        <div class="card card-pad">
            @if($appointments->isEmpty())
                <div class="empty-box">Tiada rekod sewaan buat masa ini.</div>
            @else
                @php
                    $hasDeleteRoute = \Illuminate\Support\Facades\Route::has('client.records.delete');
                @endphp

                <div style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;margin-bottom:18px;">
                    <button class="btn btn-outline" type="button" id="toggleRecordDeleteMode">Pilih rekod untuk dipadam</button>

                    <div id="recordDeleteToolbar" style="display:none;align-items:center;gap:14px;flex-wrap:wrap;">
                        <label style="display:flex;align-items:center;gap:10px;font-weight:900;color:var(--deep-blue);cursor:pointer;">
                            <input type="checkbox" id="selectAllDeleteRecords" style="width:18px;height:18px;">
                            Pilih Semua
                        </label>

                        <button
                            class="btn btn-red"
                            type="button"
                            id="deleteSelectedRecordsBtn"
                            {{ $hasDeleteRoute ? '' : 'disabled' }}
                            title="{{ $hasDeleteRoute ? 'Padam rekod yang dipilih' : 'Route delete belum ditambah' }}">
                            Delete Dipilih
                        </button>

                        <button class="btn btn-outline" type="button" id="cancelRecordDeleteMode">Batal</button>
                    </div>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th class="record-select-col" style="display:none;width:70px;">Pilih</th>
                                <th>No.</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Kuantiti Keseluruhan</th>
                                <th>Tarikh Temu Janji</th>
                                <th>Tarikh Pulang</th>
                                <th>Status</th>
                                <th>Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($appointments as $index => $appointment)
                                @php
                                    $status = $helpers->helperDisplayStatus($appointment);
                                    $statusKey = strtolower(str_replace(' ', '-', $status));
                                    $deleteAction = \Illuminate\Support\Facades\Route::has('client.records.delete')
                                        ? route('client.records.delete', $appointment->id)
                                        : null;
                                @endphp
                                <tr class="record-row" data-select-card="1">
                                    <td class="record-select-col" style="display:none;">
                                        @if($deleteAction)
                                            <input
                                                type="checkbox"
                                                class="record-delete-check"
                                                data-delete-url="{{ $deleteAction }}"
                                                style="width:18px;height:18px;">
                                        @endif
                                    </td>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong>{{ $helpers->helperItemTitleSummary($appointment) }}</strong></td>
                                    <td>{{ $helpers->helperItemCategorySummary($appointment) }}</td>
                                    <td>{{ $helpers->helperItemQuantity($appointment) }}</td>
                                    <td>{{ $helpers->helperPickupDate($appointment) }}</td>
                                    <td>{{ $helpers->helperReturnDate($appointment) }}</td>
                                    <td><span class="badge {{ $statusKey }}">{{ $status }}</span></td>
                                    <td>
                                        <a class="btn btn-blue" href="{{ route('client.records.show', $appointment->id) }}">Lihat</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const toggleBtn = document.getElementById('toggleRecordDeleteMode');
    const cancelBtn = document.getElementById('cancelRecordDeleteMode');
    const toolbar = document.getElementById('recordDeleteToolbar');
    const selectAll = document.getElementById('selectAllDeleteRecords');
    const deleteBtn = document.getElementById('deleteSelectedRecordsBtn');
    const selectCols = Array.from(document.querySelectorAll('.record-select-col'));
    const checks = Array.from(document.querySelectorAll('.record-delete-check'));
    const rows = Array.from(document.querySelectorAll('.record-row'));
    let deleteMode = false;

    function setDeleteMode(active) {
        deleteMode = active;
        if (toolbar) toolbar.style.display = active ? 'flex' : 'none';
        if (toggleBtn) toggleBtn.style.display = active ? 'none' : 'inline-flex';
        selectCols.forEach(col => col.style.display = active ? '' : 'none');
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

    rows.forEach(row => {
        let timer = null;
        const start = () => {
            if (deleteMode) return;
            timer = setTimeout(() => setDeleteMode(true), 3000);
        };
        const stop = () => {
            if (timer) clearTimeout(timer);
            timer = null;
        };
        row.addEventListener('mousedown', start);
        row.addEventListener('mouseup', stop);
        row.addEventListener('mouseleave', stop);
        row.addEventListener('touchstart', start, { passive: true });
        row.addEventListener('touchend', stop);
        row.addEventListener('touchcancel', stop);
    });

    if (deleteBtn) {
        deleteBtn.addEventListener('click', async function () {
            const selected = checks.filter(check => check.checked);

            if (selected.length === 0) {
                alert('Sila pilih rekod yang ingin dipadam.');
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
                deleteBtn.textContent = 'Delete Dipilih';
            }
        });
    }
})();
</script>
@endpush
