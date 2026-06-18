<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Sistem Sewaan Pusat Kebudayaan UPSI</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            background: linear-gradient(rgba(255,255,255,0.78), rgba(255,255,255,0.78)),
                        url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
        }

        .wrapper {
            width: 100%;
            max-width: 1180px;
            min-height: 620px;
            display: flex;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 18px 45px rgba(0,0,0,0.18);
            background: rgba(255,255,255,0.96);
        }

        .left-panel {
            width: 42%;
            background: linear-gradient(160deg, #174894, #2f67c1);
            color: white;
            padding: 42px 35px;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .left-panel::before {
            content: "";
            position: absolute;
            width: 135px;
            height: 135px;
            background: rgba(255,255,255,0.10);
            border-radius: 50%;
            top: 35px;
            right: 35px;
        }

        .left-panel::after {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            border: 2px solid rgba(255,255,255,0.18);
            border-radius: 50%;
            bottom: -80px;
            right: -80px;
        }

        .left-panel h1 {
            font-size: 42px;
            line-height: 1.1;
            margin: 0 0 22px;
            font-weight: bold;
        }

        .left-panel p {
            font-size: 16px;
            line-height: 1.7;
            margin: 0 0 28px;
            color: rgba(255,255,255,0.95);
            text-align: justify;
            max-width: 430px;
        }

        .feature-box {
            background: rgba(255,255,255,0.10);
            border: 1px solid rgba(255,255,255,0.18);
            border-radius: 18px;
            padding: 16px 20px;
            margin-top: 12px;
            max-width: 445px;
        }

        .feature-box ul {
            margin: 0;
            padding-left: 22px;
        }

        .feature-box li {
            margin-bottom: 12px;
            line-height: 1.55;
            font-size: 15px;
            text-align: justify;
        }

        .right-panel {
            width: 58%;
            padding: 32px 38px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #f8fbff;
        }

        .login-card {
            background: white;
            border-radius: 22px;
            padding: 28px 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            border-top: 7px solid #174894;
            max-width: 580px;
            width: 100%;
            margin: 0 auto;
        }

        .logo-row {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 18px;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }

        .logo-upsi {
            height: 72px;
            object-fit: contain;
        }

        .logo-pk {
            height: 88px;
            object-fit: contain;
        }

        .system-title {
            text-align: center;
            margin-bottom: 10px;
        }

        .system-title h2 {
            margin: 0;
            font-size: 31px;
            color: #174894;
            line-height: 1.25;
            font-weight: 800;
        }

        .system-title p {
            margin: 8px 0 0;
            font-size: 16px;
            color: #666;
        }

        .divider {
            width: 90px;
            height: 4px;
            background: #d6a62e;
            border-radius: 999px;
            margin: 18px auto 26px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 18px;
            text-align: center;
            font-size: 14px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            margin-top: 16px;
            font-weight: bold;
            color: #111;
            font-size: 15px;
        }

        .input-group {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #5f6b7a;
            font-size: 17px;
            z-index: 2;
        }

        .input-group input {
            width: 100%;
            padding: 13px 14px 13px 42px;
            border: 1px solid #cfd6e0;
            border-radius: 14px;
            font-size: 15px;
            outline: none;
            transition: 0.2s ease;
            background: #fcfdff;
        }

        .input-group input.password-input {
            padding-right: 52px;
        }

        .input-group input:focus {
            border-color: #2f67c1;
            box-shadow: 0 0 0 3px rgba(47,103,193,0.14);
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            cursor: pointer;
            font-size: 17px;
            color: #5f6b7a;
            padding: 0;
        }

        .toggle-password:hover {
            color: #174894;
        }

        .login-btn {
            width: 100%;
            margin-top: 26px;
            padding: 13px;
            background: linear-gradient(90deg, #d7ab31, #e1b741);
            color: #111;
            border: none;
            border-radius: 14px;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .login-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(216,170,43,0.28);
        }

        .bottom-note {
            margin-top: 18px;
            text-align: center;
            color: #666;
            font-size: 14px;
            line-height: 1.6;
        }

        .copyright {
            text-align: center;
            margin-top: 18px;
            font-size: 12px;
            color: #777;
        }

        @media (max-width: 1000px) {
            .wrapper {
                flex-direction: column;
                max-width: 700px;
            }

            .left-panel,
            .right-panel {
                width: 100%;
            }

            .left-panel {
                padding: 35px 28px;
            }

            .right-panel {
                padding: 28px;
            }

            .left-panel h1 {
                font-size: 36px;
            }

            .system-title h2 {
                font-size: 27px;
            }

            .logo-upsi {
                height: 65px;
            }

            .logo-pk {
                height: 78px;
            }
        }
    </style>
</head>

<body>

    <div class="wrapper">

        <div class="left-panel">
            <h1>Selamat Datang</h1>

            <p>
                Portal ini digunakan untuk mengurus sewaan barangan Pusat Kebudayaan UPSI
                secara lebih teratur, cepat dan sistematik.
            </p>

            <div class="feature-box">
                <ul>
                    <li>Mengurus maklumat barangan sewaan dengan lebih mudah dan teratur.</li>
                    <li>Mengemaskini status barangan dengan cepat mengikut keperluan semasa.</li>
                    <li>Memantau rekod sewaan dengan lebih sistematik dan efisien.</li>
                </ul>
            </div>
        </div>

        <div class="right-panel">
            <div class="login-card">

                <div class="logo-row">
                    <img 
                        class="logo-upsi" 
                        src="https://www.upsi.edu.my/wp-content/uploads/2025/07/Logo-UPSI-2018-Confirm-With-Stroke.png" 
                        alt="Logo UPSI"
                    >

                    <img 
                        class="logo-pk" 
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTvepRLtDkSHtW0ux-gdT7C6cDR8Pu5dY_8lg&s" 
                        alt="Logo Pusat Kebudayaan"
                    >
                </div>

                <div class="system-title">
                    <h2>
                        Sistem Sewaan<br>Pusat Kebudayaan UPSI
                    </h2>
                    <p>Admin Portal</p>
                </div>

                <div class="divider"></div>

                @if(session('error'))
                    <div class="error">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="/admin/login" method="POST">
                    @csrf

                    <label>Emel Admin Supabase</label>
                    <div class="input-group">
                        <span class="input-icon">👤</span>
                        <input 
                            type="email" 
                            name="email" 
                            value="{{ old('email') }}"
                            placeholder="Masukkan emel admin" 
                            required
                        >
                    </div>

                    <label>Kata Laluan</label>
                    <div class="input-group">
                        <span class="input-icon">🔒</span>
                        <input 
                            id="password" 
                            class="password-input" 
                            type="password" 
                            name="password" 
                            placeholder="Masukkan kata laluan" 
                            required
                        >
                        <button type="button" class="toggle-password" onclick="togglePassword()">👁</button>
                    </div>

                    <button type="submit" class="login-btn">LOG MASUK</button>
                </form>

                <div class="bottom-note">
                    Sila log masuk menggunakan akaun admin yang didaftarkan di Supabase Auth.
                </div>

                <div class="copyright">
                    © {{ date('Y') }} Pusat Kebudayaan UPSI. Semua hak cipta terpelihara.
                </div>

            </div>
        </div>

    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleBtn = document.querySelector('.toggle-password');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleBtn.textContent = '🙈';
            } else {
                passwordInput.type = 'password';
                toggleBtn.textContent = '👁';
            }
        }
    </script>

</body>
</html>
