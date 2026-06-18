<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In | Sistem Sewaan Pusat Kebudayaan</title>

    <style>
        :root {
            --navy: #071d35;
            --gold: #f4c95d;
            --cream: #fff1bd;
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
            padding: 30px 44px 34px;
            box-shadow: 0 28px 72px rgba(0, 0, 0, 0.42);
            border: 1px solid rgba(255, 255, 255, 0.80);
        }

        .logo-row {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 20px;
        }

        .logo-box {
            width: 124px;
            height: 68px;
            border-radius: 18px;
            background: white;
            padding: 10px 17px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 0 3px rgba(244, 201, 93, 0.25), 0 10px 23px rgba(0, 0, 0, 0.11);
        }

        .logo-box img {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
        }

        .system-title {
            text-align: center;
            margin-bottom: 18px;
        }

        .system-title h1 {
            font-family: Georgia, 'Times New Roman', serif;
            color: var(--text);
            font-size: 34px;
            line-height: 1.08;
            font-weight: 900;
        }

        .system-title p {
            margin-top: 8px;
            color: #123c70;
            font-size: 15px;
            font-weight: 900;
        }

        .divider {
            width: 70px;
            height: 4px;
            border-radius: 999px;
            background: linear-gradient(90deg, #fff4bd, var(--gold));
            margin: 0 auto 24px;
        }

        .form-title {
            text-align: center;
            margin-bottom: 22px;
        }

        .form-title h2 {
            color: var(--text);
            font-size: 34px;
            font-weight: 900;
            letter-spacing: 4px;
        }

        .form-title p {
            margin-top: 9px;
            color: var(--muted);
            font-size: 15px;
            font-weight: 700;
            line-height: 1.45;
        }

        .input-wrap {
            width: 100%;
            height: 55px;
            border-radius: 16px;
            background: var(--input);
            border: 1.4px solid #e1e7ef;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 18px;
            margin-bottom: 15px;
        }

        .input-wrap:focus-within {
            background: white;
            border-color: var(--gold);
            box-shadow: 0 0 0 4px rgba(244, 201, 93, 0.18);
        }

        .icon {
            width: 24px;
            color: #7b8492;
            font-size: 16px;
            text-align: center;
        }

        .input-wrap input {
            flex: 1;
            border: 0;
            outline: 0;
            background: transparent;
            color: var(--text);
            font-size: 16px;
            font-weight: 800;
        }

        .input-wrap input::placeholder {
            color: #7b8492;
            font-weight: 800;
        }

        .eye-btn {
            border: 0;
            background: transparent;
            color: #0b376c;
            font-size: 14px;
            font-weight: 900;
            cursor: pointer;
            padding: 5px;
        }

        .option-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 4px 0 22px;
            color: var(--text);
            font-size: 14px;
            font-weight: 800;
        }

        .option-row label {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .option-row a {
            color: #0b376c;
            text-decoration: none;
            font-weight: 900;
        }

        .main-btn {
            width: 100%;
            height: 58px;
            border: 0;
            border-radius: 999px;
            background: linear-gradient(135deg, #fff4bd, #f4c95d);
            color: var(--text);
            font-size: 20px;
            font-weight: 900;
            cursor: pointer;
            box-shadow: 0 15px 28px rgba(244, 201, 93, 0.24);
        }

        .bottom-link {
            text-align: center;
            margin-top: 20px;
            color: #596273;
            font-size: 14px;
            font-weight: 800;
        }

        .bottom-link a {
            color: #0b376c;
            text-decoration: none;
            font-weight: 900;
        }

        @media (max-width: 760px) {
            .card {
                width: min(560px, calc(100vw - 28px));
                padding: 26px 22px 28px;
            }

            .logo-box {
                width: 108px;
                height: 62px;
            }

            .system-title h1 {
                font-size: 28px;
            }

            .form-title h2 {
                font-size: 30px;
            }

            .option-row {
                gap: 10px;
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <a class="back-btn" href="{{ url('/') }}">‹</a>

        <section class="card">
            <div class="logo-row">
                <div class="logo-box"><img src="{{ asset('client/images/upsi_logo.png') }}" alt="UPSI Logo"></div>
                <div class="logo-box"><img src="{{ asset('client/images/puskeb_logo.png') }}" alt="PUSKEB Logo"></div>
            </div>

            <div class="system-title">
                <h1>Sistem Sewaan<br>Pusat Kebudayaan</h1>
                <p>Universiti Pendidikan Sultan Idris</p>
            </div>

            <div class="divider"></div>

            <div class="form-title">
                <h2>Log In</h2>
                <p>Masukkan emel dan kata laluan untuk meneruskan tempahan.</p>
            </div>

            @if ($errors->any())
                <div class="alert-error">{{ $errors->first() }}</div>
            @endif

            @if (session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            <form id="loginForm" method="POST" action="{{ route('client.login.submit') }}">
                @csrf
                <div class="input-wrap">
                    <span class="icon">✉</span>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Emel" required>
                </div>

                <div class="input-wrap">
                    <span class="icon">🔒</span>
                    <input type="password" id="password" name="password" placeholder="Kata laluan" required>
                    <button type="button" class="eye-btn" onclick="togglePassword()">Lihat</button>
                </div>

                <div class="option-row">
                    <label><input type="checkbox" name="remember" value="1"> Ingat saya</label>
                    <a href="{{ url('/client/forgot-password') }}">Lupa kata laluan?</a>
                </div>

                <button type="submit" class="main-btn">Log In</button>
            </form>

            <div class="bottom-link">
                Belum ada akaun? <a href="{{ url('/client/register') }}">Sign Up</a>
            </div>
        </section>
    </main>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const button = document.querySelector('.eye-btn');

            if (input.type === 'password') {
                input.type = 'text';
                button.textContent = 'Sembunyi';
            } else {
                input.type = 'password';
                button.textContent = 'Lihat';
            }
        }

    </script>
</body>
</html>

