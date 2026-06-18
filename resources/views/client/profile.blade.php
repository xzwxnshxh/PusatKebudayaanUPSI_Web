@extends('client.layout')

@section('content')
<div class="page">
    <section class="section">
        @php
            $get = function ($data, array $keys, $default = '') {
                foreach ($keys as $key) {
                    if (is_array($data) && array_key_exists($key, $data)) {
                        return $data[$key];
                    }

                    if (is_object($data) && (isset($data->{$key}) || property_exists($data, $key))) {
                        return $data->{$key};
                    }
                }

                return $default;
            };

            $clientType = old('client_type') ?: $get($profile, ['user_type', 'client_type', 'customer_type', 'jenis_pelanggan', 'user_status'], 'Pelajar');
            $clientType = $clientType === 'Staff' ? 'Staf' : $clientType;
            $avatarUrl = $get($profile, ['avatar_url', 'profile_image', 'photo_url', 'image_url'], '');
            $logoutUrl = \Illuminate\Support\Facades\Route::has('client.logout') ? route('client.logout') : url('/client/logout');
        @endphp

        <div class="section-head">
            <div>
                <h2>Profil Pengguna</h2>
                <p>Kemaskini maklumat profil untuk memudahkan proses temu janji dan sewaan.</p>
            </div>

            <a class="btn btn-outline" href="{{ $logoutUrl }}" onclick="return confirm('Adakah anda pasti mahu log out?')"><span style="background:linear-gradient(135deg,#ef233c,#b91c1c);color:white;min-width:190px;min-height:66px;padding:18px 34px;border-radius:999px;font-size:22px;font-weight:900;display:inline-flex;align-items:center;justify-content:center;">Log Out</span></a>
        </div>

        <form method="POST" action="{{ route('client.profile.update') }}" class="card card-pad" enctype="multipart/form-data" id="profileForm">
            @csrf

            <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:22px;">
                <div style="display:flex;align-items:center;gap:16px;">
                    <div style="width:86px;height:86px;border-radius:50%;background:#f4f0ff;border:4px solid #fff3b7;display:flex;align-items:center;justify-content:center;overflow:hidden;color:#5b3b8c;font-size:38px;box-shadow:0 12px 26px rgba(0,0,0,.10);">
                        @if(!empty($avatarUrl))
                            <img id="avatarPreview" src="{{ $avatarUrl }}" alt="Gambar profil" style="width:100%;height:100%;object-fit:cover;display:block;">
                            <span id="avatarIcon" style="display:none;">👤</span>
                        @else
                            <img id="avatarPreview" src="" alt="Gambar profil" style="width:100%;height:100%;object-fit:cover;display:none;">
                            <span id="avatarIcon">👤</span>
                        @endif
                    </div>

                    <div>
                        <strong style="display:block;color:var(--deep-blue);font-size:20px;">{{ strtoupper($get($profile, ['full_name', 'name'], $clientName ?? 'PENGGUNA')) }}</strong>
                        <span style="display:block;color:var(--muted);font-weight:800;margin-top:4px;">{{ $get($profile, ['email'], $clientEmail ?? '') }}</span>
                    </div>
                </div>

                <button class="btn btn-blue" type="button" id="editProfileBtn">Kemaskini</button>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Penuh</label>
                    <input class="input profile-input" type="text" name="full_name" value="{{ old('full_name', $get($profile, ['full_name', 'name'], '')) }}" disabled>
                </div>

                <div class="form-group">
                    <label>Emel</label>
                    <input class="input" type="email" name="email" value="{{ old('email', $get($profile, ['email'], $clientEmail ?? '')) }}" readonly>
                </div>

                <div class="form-group">
                    <label>Nombor Telefon</label>
                    <input class="input profile-input" type="text" name="phone" value="{{ old('phone', $get($profile, ['phone', 'phone_number', 'nombor_telefon', 'no_telefon'], '')) }}" disabled>
                </div>

                <div class="form-group">
                    <label>No. Kad Pengenalan</label>
                    <input class="input profile-input" type="text" name="ic_no" value="{{ old('ic_no', $get($profile, ['ic_no', 'ic', 'nric', 'no_ic', 'nombor_kad_pengenalan', 'identity_no'], '')) }}" disabled>
                </div>

                <div class="form-group">
                    <label>Jenis Pelanggan</label>
                    <select name="client_type" id="clientType" class="profile-input" disabled>
                        <option value="Pelajar" {{ $clientType === 'Pelajar' ? 'selected' : '' }}>Pelajar</option>
                        <option value="Staf" {{ $clientType === 'Staf' ? 'selected' : '' }}>Staf</option>
                        <option value="Orang Luar" {{ $clientType === 'Orang Luar' ? 'selected' : '' }}>Orang Luar</option>
                    </select>
                </div>

                <div class="form-group conditional-field student-field">
                    <label>No. Matrik</label>
                    <input class="input profile-input" type="text" name="matric_no" value="{{ old('matric_no', $get($profile, ['matric_no', 'no_matrik', 'student_id'], '')) }}" disabled>
                </div>

                <div class="form-group conditional-field student-field">
                    <label>Jurusan</label>
                    <input class="input profile-input" type="text" name="programme" value="{{ old('programme', $get($profile, ['programme', 'program', 'course', 'jurusan'], '')) }}" disabled>
                </div>

                <div class="form-group conditional-field staff-field">
                    <label>Nombor Pekerja</label>
                    <input class="input profile-input" type="text" name="staff_no" value="{{ old('staff_no', $get($profile, ['staff_no', 'employee_no', 'no_pekerja', 'nombor_pekerja'], '')) }}" disabled>
                </div>

                <div class="form-group conditional-field staff-field">
                    <label>Pusat Tanggungjawab (PTJ)</label>
                    <input class="input profile-input" type="text" name="ptj" value="{{ old('ptj', $get($profile, ['ptj', 'pusat_tanggungjawab'], '')) }}" disabled>
                </div>

                <div class="form-group" id="avatarUploadGroup" style="display:none;grid-column:1 / -1;">
                    <label>Muat Naik Gambar Profil</label>
                    <input class="input profile-input" type="file" id="profileImage" name="avatar" accept="image/*" disabled>
                </div>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:24px;">
                <button class="btn btn-outline" type="button" id="cancelEditBtn" style="display:none;">Batal</button>
                <button class="btn btn-primary" type="submit" id="saveProfileBtn" style="display:none;">Simpan Kemaskini</button>
            </div>
        </form>
    </section>
</div>
@endsection

@push('scripts')
<script>
    const editProfileBtn = document.getElementById('editProfileBtn');
    const saveProfileBtn = document.getElementById('saveProfileBtn');
    const cancelEditBtn = document.getElementById('cancelEditBtn');
    const profileInputs = document.querySelectorAll('.profile-input');
    const clientType = document.getElementById('clientType');
    const studentFields = document.querySelectorAll('.student-field');
    const staffFields = document.querySelectorAll('.staff-field');
    const avatarUploadGroup = document.getElementById('avatarUploadGroup');
    const profileImage = document.getElementById('profileImage');
    const avatarPreview = document.getElementById('avatarPreview');
    const avatarIcon = document.getElementById('avatarIcon');

    function updateConditionalFields() {
        const selected = clientType.value;

        studentFields.forEach(field => field.style.display = selected === 'Pelajar' ? '' : 'none');
        staffFields.forEach(field => field.style.display = selected === 'Staf' ? '' : 'none');
    }

    function setEditMode(isEditing) {
        profileInputs.forEach(input => input.disabled = !isEditing);

        editProfileBtn.style.display = isEditing ? 'none' : 'inline-flex';
        saveProfileBtn.style.display = isEditing ? 'inline-flex' : 'none';
        cancelEditBtn.style.display = isEditing ? 'inline-flex' : 'none';
        avatarUploadGroup.style.display = isEditing ? '' : 'none';

        updateConditionalFields();
    }

    editProfileBtn.addEventListener('click', function () {
        setEditMode(true);
    });

    cancelEditBtn.addEventListener('click', function () {
        window.location.reload();
    });

    clientType.addEventListener('change', updateConditionalFields);
    updateConditionalFields();
    setEditMode(false);

    if (profileImage) {
        profileImage.addEventListener('change', function (event) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                avatarPreview.src = e.target.result;
                avatarPreview.style.display = 'block';
                avatarIcon.style.display = 'none';
            };
            reader.readAsDataURL(file);
        });
    }
</script>
@endpush
