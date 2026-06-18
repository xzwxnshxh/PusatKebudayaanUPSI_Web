<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lengkapkan Profil | Sistem Sewaan Pusat Kebudayaan</title>

    <style>
        :root {
            --navy: #071d35;
            --gold: #f4c95d;
            --text: #0b1d35;
            --muted: #667085;
            --input: #f8fafc;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #020b18;
        }

        .page {
            min-height: 100vh;
            position: relative;
            background-image: url("{{ asset('client/images/culture_bg.png') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 26px 18px;
        }

        .page::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(2, 12, 25, 0.25), rgba(2, 12, 25, 0.92));
            z-index: 1;
        }

        .back-btn {
            position: absolute;
            top: 26px;
            left: 30px;
            z-index: 5;
            width: 46px;
            height: 46px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            text-decoration: none;
            font-size: 31px;
            font-weight: 900;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.24);
            backdrop-filter: blur(10px);
        }

        .card {
            position: relative;
            z-index: 2;
            width: min(700px, calc(100vw - 36px));
            background: rgba(255, 255, 255, 0.96);
            border-radius: 30px;
            padding: 30px 42px 32px;
            box-shadow: 0 28px 72px rgba(0, 0, 0, 0.42);
            border: 1px solid rgba(255, 255, 255, 0.80);
        }

        .header-row {
            text-align: center;
            margin-bottom: 22px;
        }

        .header-row h1 {
            color: var(--text);
            font-size: 34px;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .header-row p {
            margin-top: 8px;
            color: var(--muted);
            font-size: 15px;
            font-weight: 800;
        }

        .photo-area {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 24px;
        }

        .avatar {
            width: 96px;
            height: 96px;
            border-radius: 50%;
            background: #f4f0ff;
            border: 5px solid #fff3b7;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            color: #5b3b8c;
            font-size: 43px;
            box-shadow: 0 12px 26px rgba(0, 0, 0, 0.12);
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }

        .upload-label {
            margin-top: 12px;
            color: #0b376c;
            font-size: 15px;
            font-weight: 900;
            cursor: pointer;
        }

        .upload-label input {
            display: none;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px 14px;
        }

        .full {
            grid-column: 1 / -1;
        }

        .field label {
            display: block;
            margin: 0 0 7px 4px;
            color: #344054;
            font-size: 13.5px;
            font-weight: 900;
        }

        .input-wrap,
        .select-wrap {
            width: 100%;
            height: 54px;
            border-radius: 16px;
            background: var(--input);
            border: 1.4px solid #e1e7ef;
            display: flex;
            align-items: center;
            padding: 0 16px;
        }

        .input-wrap:focus-within,
        .select-wrap:focus-within {
            background: white;
            border-color: var(--gold);
            box-shadow: 0 0 0 4px rgba(244, 201, 93, 0.18);
        }

        .input-wrap input,
        .select-wrap select {
            width: 100%;
            border: 0;
            outline: 0;
            background: transparent;
            color: var(--text);
            font-size: 15.5px;
            font-weight: 800;
        }

        .input-wrap input::placeholder {
            color: #7b8492;
            font-weight: 800;
        }

        .conditional-section {
            grid-column: 1 / -1;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .hidden {
            display: none;
        }

        .alert-error, .alert-success {
            width: 100%;
            padding: 12px 16px;
            border-radius: 16px;
            margin-bottom: 16px;
            font-weight: 800;
            font-size: 14px;
            text-align: center;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .main-btn {
            width: 100%;
            height: 58px;
            border: 0;
            border-radius: 999px;
            margin-top: 22px;
            background: linear-gradient(135deg, #fff4bd, #f4c95d);
            color: var(--text);
            font-size: 20px;
            font-weight: 900;
            cursor: pointer;
            box-shadow: 0 15px 28px rgba(244, 201, 93, 0.24);
        }

        @media (max-width: 760px) {
            .card {
                width: min(560px, calc(100vw - 28px));
                padding: 28px 22px 30px;
            }

            .form-grid,
            .conditional-section {
                grid-template-columns: 1fr;
            }

            .header-row h1 {
                font-size: 29px;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <a class="back-btn" href="{{ url('/client/register') }}">‹</a>

        <section class="card">
            <div class="header-row">
                <h1>Lengkapkan Profil</h1>
                <p>Untuk pengguna kali pertama. Lengkapkan profil anda sebelum membuat tempahan.</p>
            </div>

            <div class="photo-area">
                <div class="avatar" id="avatarBox">
                    <span id="avatarIcon" {{ !empty($profile['avatar_url'] ?? '') ? 'style=display:none;' : '' }}>👤</span>
                    <img id="avatarPreview" alt="Gambar profil" src="{{ $profile['avatar_url'] ?? '' }}" {{ !empty($profile['avatar_url'] ?? '') ? 'style=display:block;' : '' }}>
                </div>
                <label class="upload-label">
                    Muat naik gambar profil
                    <input type="file" id="profileImage" name="avatar" accept="image/*">
                </label>
            </div>

            @if ($errors->any())
                <div class="alert-error">{{ $errors->first() }}</div>
            @endif

            @if (session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            <form id="profileForm" method="POST" action="{{ route('client.complete-profile.submit') }}" enctype="multipart/form-data">
                @csrf
                <div class="form-grid">
                    <div class="field full">
                        <label>Nama penuh</label>
                        <div class="input-wrap">
                            <input type="text" id="fullName" name="full_name" value="{{ old('full_name', $profile['full_name'] ?? '') }}" placeholder="Nama penuh" required>
                        </div>
                    </div>

                    <div class="field">
                        <label>Nombor kad pengenalan</label>
                        <div class="input-wrap">
                            <input type="text" id="ic" name="ic" value="{{ old('ic', $profile['ic'] ?? '') }}" placeholder="Contoh: 010101010101" required>
                        </div>
                    </div>

                    <div class="field">
                        <label>Jenis pengguna</label>
                        <div class="select-wrap">
                            <select id="userType" name="user_type" required>
                                <option value="Pelajar" {{ old('user_type', $profile['user_type'] ?? 'Pelajar') == 'Pelajar' ? 'selected' : '' }}>Pelajar</option>
                                <option value="Staf" {{ old('user_type', $profile['user_type'] ?? 'Pelajar') == 'Staf' ? 'selected' : '' }}>Staf</option>
                                <option value="Orang Luar" {{ old('user_type', $profile['user_type'] ?? 'Pelajar') == 'Orang Luar' ? 'selected' : '' }}>Orang Luar</option>
                            </select>
                        </div>
                    </div>

                    <div class="conditional-section" id="studentFields">
                        <div class="field">
                            <label>Nombor matrik</label>
                            <div class="input-wrap">
                                <input type="text" id="matricNo" name="matric_no" value="{{ old('matric_no', $profile['matric_no'] ?? '') }}" placeholder="Nombor matrik">
                            </div>
                        </div>

                        <div class="field">
                            <label>Jurusan</label>
                            <div class="input-wrap">
                                <input type="text" id="course" name="program" value="{{ old('program', $profile['program'] ?? $profile['programme'] ?? '') }}" placeholder="Contoh: Pendidikan Multimedia">
                            </div>
                        </div>
                    </div>

                    <div class="conditional-section hidden" id="staffFields">
                        <div class="field">
                            <label>Nombor pekerja</label>
                            <div class="input-wrap">
                                <input type="text" id="staffNo" name="staff_no" value="{{ old('staff_no', $profile['staff_no'] ?? '') }}" placeholder="Nombor pekerja">
                            </div>
                        </div>

                        <div class="field">
                            <label>PTJ</label>
                            <div class="input-wrap">
                                <input type="text" id="ptj" name="ptj" value="{{ old('ptj', $profile['ptj'] ?? '') }}" placeholder="Pusat Tanggungjawab">
                            </div>
                        </div>
                    </div>

                    <div class="field">
                        <label>Nombor telefon</label>
                        <div class="input-wrap">
                            <input type="text" id="phone" name="phone" value="{{ old('phone', $profile['phone'] ?? '') }}" placeholder="Nombor telefon" required>
                        </div>
                    </div>

                    <div class="field">
                        <label>Emel</label>
                        <div class="input-wrap">
                            <input type="email" id="email" name="email" value="{{ old('email', session('client_email', $profile['email'] ?? '')) }}" placeholder="Emel" required readonly>
                        </div>
                    </div>
                </div>

                <button type="submit" class="main-btn">Simpan Profil</button>
            </form>
        </section>
    </main>

    <script>
        const userType = document.getElementById('userType');
        const studentFields = document.getElementById('studentFields');
        const staffFields = document.getElementById('staffFields');

        function updateUserFields() {
            const selected = userType.value;

            studentFields.classList.add('hidden');
            staffFields.classList.add('hidden');

            if (selected === 'Pelajar') {
                studentFields.classList.remove('hidden');
            }

            if (selected === 'Staf') {
                staffFields.classList.remove('hidden');
            }
        }

        userType.addEventListener('change', updateUserFields);
        updateUserFields();

        document.getElementById('profileImage').addEventListener('change', function (event) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('avatarPreview').src = e.target.result;
                document.getElementById('avatarPreview').style.display = 'block';
                document.getElementById('avatarIcon').style.display = 'none';
            };
            reader.readAsDataURL(file);
        });

    </script>
</body>
</html>
