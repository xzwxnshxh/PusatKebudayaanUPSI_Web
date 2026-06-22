
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php($resetMode = $resetMode ?? false)
    <title>{{ $resetMode ? 'Tetapkan Kata Laluan Baharu' : 'Lupa Kata Laluan' }} | Sistem Sewaan Pusat Kebudayaan</title>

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
            padding: 32px 44px 36px;
            box-shadow: 0 28px 72px rgba(0, 0, 0, 0.42);
            border: 1px solid rgba(255, 255, 255, 0.80);
        }

        .logo-row {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 24px;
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

        .form-title {
            text-align: center;
            margin-bottom: 28px;
        }

        .form-title h1 {
            color: var(--text);
            font-size: 36px;
            font-weight: 900;
            letter-spacing: 3px;
        }

        .form-title p {
            margin: 12px auto 0;
            max-width: 520px;
            color: var(--muted);
            font-size: 16px;
            font-weight: 750;
            line-height: 1.5;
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
            margin-bottom: 18px;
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

        .main-btn:disabled {
            cursor: not-allowed;
            opacity: 0.65;
        }

        .alert-error,
        .alert-success {
            border-radius: 14px;
            padding: 13px 16px;
            margin-bottom: 18px;
            font-size: 14px;
            font-weight: 800;
            line-height: 1.45;
        }

        .alert-error {
            color: #9b1c1c;
            background: #fff1f1;
            border: 1px solid #fecaca;
        }

        .alert-success {
            color: #166534;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
        }

        .bottom-link {
            text-align: center;
            margin-top: 22px;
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
                padding: 28px 22px 30px;
            }

            .logo-box {
                width: 108px;
                height: 62px;
            }

            .form-title h1 {
                font-size: 30px;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <a class="back-btn" href="{{ url('/client/login') }}">‹</a>

        <section class="card">
            <div class="logo-row">
                <div class="logo-box"><img src="{{ asset('client/images/upsi_logo.png') }}" alt="UPSI Logo"></div>
                <div class="logo-box"><img src="{{ asset('client/images/puskeb_logo.png') }}" alt="PUSKEB Logo"></div>
            </div>

            <div class="form-title">
                <h1>{{ $resetMode ? 'Kata Laluan Baharu' : 'Lupa Kata Laluan' }}</h1>
                <p>
                    {{ $resetMode
                        ? 'Masukkan kata laluan baharu anda. Kata laluan lama tidak lagi boleh digunakan selepas perubahan ini.'
                        : 'Masukkan emel anda. Arahan tetapan semula kata laluan akan dihantar kepada emel tersebut.' }}
                </p>
            </div>

            @if ($resetMode)
                <div id="recoveryError" class="alert-error" hidden></div>
            @endif

            @if ($errors->any())
                <div class="alert-error">{{ $errors->first() }}</div>
            @endif

            @if (session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            @if ($resetMode)
                <form id="resetForm" method="POST" action="{{ route('client.reset-password.submit') }}">
                    @csrf
                    <input type="hidden" id="access_token" name="access_token" value="{{ old('access_token') }}">

                    <div class="input-wrap">
                        <span class="icon">&#128274;</span>
                        <input type="password" id="password" name="password" placeholder="Kata laluan baharu" minlength="6" required autocomplete="new-password">
                    </div>

                    <div class="input-wrap">
                        <span class="icon">&#128274;</span>
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Sahkan kata laluan baharu" minlength="6" required autocomplete="new-password">
                    </div>

                    <button id="resetButton" type="submit" class="main-btn">Simpan Kata Laluan Baharu</button>
                </form>
            @else
                <form id="forgotForm" method="POST" action="{{ route('client.forgot-password.submit') }}">
                    @csrf
                    <div class="input-wrap">
                        <span class="icon">✉</span>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Emel" required>
                    </div>

                    <button type="submit" class="main-btn">Hantar</button>
                </form>
            @endif

            <div class="bottom-link">
                Ingat kata laluan? <a href="{{ url('/client/login') }}">Log In</a>
            </div>
        </section>
    </main>

    @if ($resetMode)
        <script>
            (() => {
                const fragment = new URLSearchParams(window.location.hash.slice(1));
                const query = new URLSearchParams(window.location.search);
                const tokenInput = document.getElementById('access_token');
                const resetButton = document.getElementById('resetButton');
                const recoveryError = document.getElementById('recoveryError');
                const accessToken = fragment.get('access_token');
                const recoveryType = fragment.get('type');
                const errorMessage = fragment.get('error_description') || query.get('error_description');

                if (accessToken && (!recoveryType || recoveryType === 'recovery')) {
                    tokenInput.value = accessToken;
                    history.replaceState(null, '', window.location.pathname);
                }

                if (errorMessage || !tokenInput.value) {
                    recoveryError.textContent = errorMessage
                        ? errorMessage
                        : 'Pautan tetapan semula tidak sah atau telah tamat tempoh. Sila minta pautan baharu.';
                    recoveryError.hidden = false;
                    resetButton.disabled = true;
                }
            })();
        </script>
    @endif
</body>
</html>
