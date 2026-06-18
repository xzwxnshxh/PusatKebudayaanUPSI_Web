@extends('client.layout')

@section('content')
<div class="page">
    <section class="section booking-section">
        <div class="section-head">
            <div>
                <h2>Tempah Temu Janji</h2>
                <p>Lengkapkan maklumat temu janji untuk perbincangan dan melihat barangan.</p>
            </div>
            <a class="btn btn-outline" href="{{ route('client.cart') }}">← Kembali Troli</a>
        </div>

        <form method="POST" action="{{ route('client.booking.store') }}" class="booking-form">
            @csrf

            <div class="booking-banner">
                <div>📅</div>
                <h3>Ringkasan Tempahan Temu Janji</h3>
            </div>

            <div class="card card-pad booking-card">
                <div class="table-title">
                    <div class="icon-square">📦</div>
                    <h3>Senarai Barang Yang Disewa</h3>
                </div>

                @php $categoryMap = $categoryMap ?? []; @endphp

                <div class="table-wrap booking-table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Kategori</th>
                                <th>Kuantiti</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cart as $row)
                                <tr>
                                    <td><strong>{{ $row['name'] ?? 'Barangan' }}</strong></td>
                                    <td>{{ $row['category_name'] ?? (($row['category_id'] ?? null) && isset($categoryMap[$row['category_id']]) ? $categoryMap[$row['category_id']] : '-') }}</td>
                                    <td>{{ $row['quantity'] ?? 1 }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card card-pad booking-card">
                <div class="table-title">
                    <div class="icon-square">👤</div>
                    <h3>Maklumat Pemohon</h3>
                </div>

                @php
                    /*
                        Fix No. Pekerja dan PTJ sahaja:
                        - Normalise jenis pelanggan supaya 'staf', 'staff', 'Staf' tetap dipilih sebagai Staf.
                        - Simpan nilai profile dalam variable supaya field visible dan hidden guna nilai yang sama.
                        - Hidden backup dihantar ke controller sebagai profile_staff_no dan profile_ptj.
                    */
                    $rawClientType = old('client_type') ?: ($profile->user_type ?? $profile->client_type ?? $profile->customer_type ?? $profile->jenis_pelanggan ?? $profile->user_status ?? 'Pelajar');
                    $rawClientTypeKey = strtolower(trim((string) $rawClientType));

                    if (in_array($rawClientTypeKey, ['staf', 'staff'], true)) {
                        $clientType = 'Staf';
                    } elseif (in_array($rawClientTypeKey, ['pelajar', 'student'], true)) {
                        $clientType = 'Pelajar';
                    } elseif (in_array($rawClientTypeKey, ['orang luar', 'orang_luar', 'outsider', 'external'], true)) {
                        $clientType = 'Orang Luar';
                    } else {
                        $clientType = $rawClientType ?: 'Pelajar';
                    }

                    $profileStaffNo = old('staff_no')
                        ?: ($profile->staff_no
                            ?? $profile->staff_id
                            ?? $profile->no_pekerja
                            ?? $profile->nombor_pekerja
                            ?? $profile->employee_no
                            ?? $profile->employee_id
                            ?? $profile->staff_number
                            ?? $profile->employee_number
                            ?? $profile->no_staf
                            ?? $profile->nombor_staf
                            ?? '');

                    $profilePtj = old('ptj')
                        ?: ($profile->ptj
                            ?? $profile->ptj_name
                            ?? $profile->department
                            ?? $profile->department_name
                            ?? $profile->pusat_tanggungjawab
                            ?? $profile->pusat_tanggung_jawab
                            ?? $profile->pusat_tanggung_jawab
                            ?? $profile->jabatan
                            ?? $profile->bahagian
                            ?? $profile->unit
                            ?? '');
                @endphp

                <input type="hidden" id="profileStaffNoBackup" name="profile_staff_no" value="{{ $profileStaffNo }}">
                <input type="hidden" id="profilePtjBackup" name="profile_ptj" value="{{ $profilePtj }}">

                <div class="form-grid booking-form-grid">
                    <div class="form-group">
                        <label>Nama penuh</label>
                        <input class="input" type="text" name="client_name" value="{{ old('client_name', $profile->full_name ?? $profile->name ?? $profile->client_name ?? '') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Emel</label>
                        <input class="input" type="email" name="email" value="{{ old('email', $profile->email ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label>No. telefon</label>
                        <input class="input" type="text" name="phone" value="{{ old('phone', $profile->phone ?? $profile->phone_number ?? $profile->nombor_telefon ?? $profile->no_telefon ?? '') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Jenis pelanggan</label>
                        <select name="client_type" id="clientType" required>
                            <option value="Pelajar" {{ $clientType === 'Pelajar' ? 'selected' : '' }}>Pelajar</option>
                            <option value="Staf" {{ $clientType === 'Staf' ? 'selected' : '' }}>Staf</option>
                            <option value="Orang Luar" {{ $clientType === 'Orang Luar' ? 'selected' : '' }}>Orang Luar</option>
                        </select>
                    </div>

                    <div class="form-group client-field student-field">
                        <label>No. matrik</label>
                        <input class="input" type="text" name="matric_no" value="{{ old('matric_no', $profile->matric_no ?? $profile->no_matrik ?? $profile->student_id ?? '') }}">
                    </div>

                    <div class="form-group client-field student-field">
                        <label>Jurusan</label>
                        <input class="input" type="text" name="programme" value="{{ old('programme', $profile->programme ?? $profile->program ?? $profile->course ?? $profile->jurusan ?? '') }}">
                    </div>

                    <div class="form-group client-field staff-field">
                        <label>No. pekerja</label>
                        <input class="input" type="text" id="staffNoInput" name="staff_no" value="{{ $profileStaffNo }}">
                    </div>

                    <div class="form-group client-field staff-field">
                        <label>PTJ</label>
                        <input class="input" type="text" id="ptjInput" name="ptj" value="{{ $profilePtj }}">
                    </div>

                    <div class="form-group full">
                        <label>Tujuan</label>
                        <textarea class="input" name="purpose" rows="5" required placeholder="Nyatakan tujuan sewaan / penggunaan barangan.">{{ old('purpose') }}</textarea>
                    </div>

                    <div class="form-group" style="display:grid;gap:14px;">
                        <div>
                            <label>Tarikh temu janji / ambil barang</label>
                            <input class="input" type="date" id="appointmentDate" name="appointment_date" min="{{ $minimumPickupDate->toDateString() }}" value="{{ old('appointment_date') }}" required style="width:100%;max-width:100%;display:block;">
                        </div>

                        <div>
                            <label>Jangkaan tarikh pemulangan barang</label>
                            <input class="input" type="date" id="returnDate" name="return_date" min="{{ $minimumReturnDate->toDateString() }}" value="{{ old('return_date') }}" required style="width:100%;max-width:100%;display:block;">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Masa</label>
                        <select name="appointment_time" required>
                            <option value="">Pilih masa</option>
                            <option value="08:00 - 09:00" {{ old('appointment_time') === '08:00 - 09:00' ? 'selected' : '' }}>08:00 - 09:00</option>
                            <option value="09:00 - 10:00" {{ old('appointment_time') === '09:00 - 10:00' ? 'selected' : '' }}>09:00 - 10:00</option>
                            <option value="10:00 - 11:00" {{ old('appointment_time') === '10:00 - 11:00' ? 'selected' : '' }}>10:00 - 11:00</option>
                            <option value="11:00 - 12:00" {{ old('appointment_time') === '11:00 - 12:00' ? 'selected' : '' }}>11:00 - 12:00</option>
                            <option value="14:00 - 15:00" {{ old('appointment_time') === '14:00 - 15:00' ? 'selected' : '' }}>14:00 - 15:00</option>
                            <option value="15:00 - 16:00" {{ old('appointment_time') === '15:00 - 16:00' ? 'selected' : '' }}>15:00 - 16:00</option>
                        </select>
                    </div>

                </div>
            </div>
            <div class="booking-bottom-actions">
                <a class="btn btn-outline" href="{{ route('client.cart') }}">Batal</a>
                <button class="btn btn-primary" type="submit">➤ Hantar Temu Janji</button>
            </div>
        </form>
    </section>
</div>
@endsection

@push('scripts')
<script>
    const clientType = document.getElementById('clientType');
    const appointmentDate = document.getElementById('appointmentDate');
    const returnDate = document.getElementById('returnDate');
    const staffNoInput = document.getElementById('staffNoInput');
    const ptjInput = document.getElementById('ptjInput');
    const profileStaffNoBackup = document.getElementById('profileStaffNoBackup');
    const profilePtjBackup = document.getElementById('profilePtjBackup');
    const minimumPickup = new Date('{{ $minimumPickupDate->toDateString() }}T00:00:00');

    function toggleClientFields() {
        const type = clientType.value;
        const isStaff = type === 'Staf' || type === 'Staff' || type === 'staf' || type === 'staff';

        document.querySelectorAll('.student-field').forEach(el => el.style.display = type === 'Pelajar' ? '' : 'none');
        document.querySelectorAll('.staff-field').forEach(el => el.style.display = isStaff ? '' : 'none');

        /*
            Fix No. Pekerja dan PTJ sahaja:
            Kalau jenis pelanggan Staf dan field kosong, isi semula daripada hidden backup profile.
            Ini tidak ubah profile dan tidak kacau field lain.
        */
        if (isStaff) {
            if (staffNoInput && profileStaffNoBackup && !staffNoInput.value.trim()) {
                staffNoInput.value = profileStaffNoBackup.value || '';
            }

            if (ptjInput && profilePtjBackup && !ptjInput.value.trim()) {
                ptjInput.value = profilePtjBackup.value || '';
            }
        }
    }

    function isWeekend(date) {
        return date.getDay() === 0 || date.getDay() === 6;
    }

    function toInputDate(date) {
        const y = date.getFullYear();
        const m = String(date.getMonth() + 1).padStart(2, '0');
        const d = String(date.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    function addWorkingDays(date, workingDays) {
        const current = new Date(date.getTime());
        let count = 0;

        while (count < workingDays) {
            current.setDate(current.getDate() + 1);

            if (!isWeekend(current)) {
                count++;
            }
        }

        return current;
    }

    function validatePickupAndSetReturn() {
        if (!appointmentDate.value) {
            return;
        }

        const selected = new Date(appointmentDate.value + 'T00:00:00');

        if (isWeekend(selected)) {
            alert('Tarikh temu janji / ambil barang tidak boleh jatuh pada hari Sabtu atau Ahad.');
            appointmentDate.value = '';
            returnDate.value = '';
            return;
        }

        if (selected < minimumPickup) {
            alert('Tarikh temu janji / ambil barang perlu dibuat sekurang-kurangnya 3 hari bekerja lebih awal.');
            appointmentDate.value = '';
            returnDate.value = '';
            return;
        }

        const minReturn = addWorkingDays(selected, 2);
        returnDate.min = toInputDate(minReturn);

        if (!returnDate.value || new Date(returnDate.value + 'T00:00:00') < minReturn || isWeekend(new Date(returnDate.value + 'T00:00:00'))) {
            returnDate.value = toInputDate(minReturn);
        }
    }

    function validateReturnDate() {
        if (!returnDate.value) {
            return;
        }

        const selected = new Date(returnDate.value + 'T00:00:00');

        if (isWeekend(selected)) {
            alert('Tarikh pemulangan tidak boleh jatuh pada hari Sabtu atau Ahad.');
            returnDate.value = returnDate.min || '';
        }
    }

    document.querySelector('.booking-form').addEventListener('submit', function () {
        const type = clientType.value;
        const isStaff = type === 'Staf' || type === 'Staff' || type === 'staf' || type === 'staff';

        if (isStaff) {
            if (staffNoInput && profileStaffNoBackup && !staffNoInput.value.trim()) {
                staffNoInput.value = profileStaffNoBackup.value || '';
            }

            if (ptjInput && profilePtjBackup && !ptjInput.value.trim()) {
                ptjInput.value = profilePtjBackup.value || '';
            }
        }
    });

    clientType.addEventListener('change', toggleClientFields);
    appointmentDate.addEventListener('change', validatePickupAndSetReturn);
    returnDate.addEventListener('change', validateReturnDate);

    toggleClientFields();

    if (appointmentDate.value) {
        validatePickupAndSetReturn();
    }
</script>
@endpush
