<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | Sistem Sewaan Pusat Kebudayaan</title>

    <style>
        :root {
            --navy: #071d35;
            --gold: #f4c95d;
            --text: #0b1d35;
            --muted: #667085;
            --input: #f8fafc;
            --danger: #dc2626;
            --success: #16a34a;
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
            padding: 28px 42px 30px;
            box-shadow: 0 28px 72px rgba(0, 0, 0, 0.42);
            border: 1px solid rgba(255, 255, 255, 0.80);
        }

        .logo-row {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 18px;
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
            margin-bottom: 16px;
        }

        .system-title h1 {
            font-family: Georgia, 'Times New Roman', serif;
            color: var(--text);
            font-size: 32px;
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
            margin: 0 auto 22px;
        }

        .form-title {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-title h2 {
            color: var(--text);
            font-size: 32px;
            font-weight: 900;
            letter-spacing: 4px;
        }

        .form-title p {
            margin-top: 8px;
            color: var(--muted);
            font-size: 15px;
            font-weight: 700;
            line-height: 1.45;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px 14px;
        }

        .full {
            grid-column: 1 / -1;
        }

        .field {
            min-width: 0;
        }

        .input-wrap {
            width: 100%;
            height: 54px;
            border-radius: 16px;
            background: var(--input);
            border: 1.4px solid #e1e7ef;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 18px;
        }

        .input-wrap:focus-within {
            background: white;
            border-color: var(--gold);
            box-shadow: 0 0 0 4px rgba(244, 201, 93, 0.18);
        }

        .icon {
            width: 22px;
            color: #7b8492;
            font-size: 16px;
            text-align: center;
            flex: 0 0 22px;
        }

        .input-wrap input {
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

        .eye-btn {
            border: 0;
            background: transparent;
            color: #0b376c;
            font-size: 14px;
            font-weight: 900;
            cursor: pointer;
            padding: 5px;
            white-space: nowrap;
        }

        .hint {
            display: none;
            margin-top: 6px;
            font-size: 12px;
            font-weight: 800;
            line-height: 1.35;
        }

        .hint.bad {
            display: block;
            color: var(--danger);
        }

        .hint.good {
            display: block;
            color: var(--success);
        }

        .main-btn {
            width: 100%;
            height: 58px;
            border: 0;
            border-radius: 999px;
            margin-top: 18px;
            background: linear-gradient(135deg, #fff4bd, #f4c95d);
            color: var(--text);
            font-size: 20px;
            font-weight: 900;
            cursor: pointer;
            box-shadow: 0 15px 28px rgba(244, 201, 93, 0.24);
        }

        .bottom-link {
            text-align: center;
            margin-top: 18px;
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

            .form-grid {
                grid-template-columns: 1fr;
            }

            .logo-box {
                width: 108px;
                height: 62px;
            }

            .system-title h1 {
                font-size: 27px;
            }

            .form-title h2 {
                font-size: 30px;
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
                <h2>Sign Up</h2>
                <p>Lengkapkan maklumat di bawah untuk mendaftar akaun.</p>
            </div>

            @if ($errors->any())
                <div class="alert-error">{{ $errors->first() }}</div>
            @endif

            @if (session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            <form id="registerForm" method="POST" action="{{ route('client.register.submit') }}">
                @csrf
                <div class="form-grid">
                    <div class="field full">
                        <div class="input-wrap">
                            <span class="icon">✉</span>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Emel" required>
                        </div>
                        <div id="emailHint" class="hint"></div>
                    </div>

                    <div class="field">
                        <div class="input-wrap">
                            <span class="icon">☎</span>
                            <input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="Nombor telefon" required>
                        </div>
                    </div>

                    <div class="field">
                        <div class="input-wrap">
                            <span class="icon">▣</span>
                            <input type="text" id="ic" name="ic" value="{{ old('ic') }}" placeholder="Nombor kad pengenalan" required>
                        </div>
                    </div>

                    <div class="field">
                        <div class="input-wrap">
                            <span class="icon">🔒</span>
                            <input type="password" id="password" name="password" placeholder="Kata laluan" required>
                            <button type="button" class="eye-btn" onclick="togglePassword('password', this)">Lihat</button>
                        </div>
                        <div id="passwordHint" class="hint"></div>
                    </div>

                    <div class="field">
                        <div class="input-wrap">
                            <span class="icon">↻</span>
                            <input type="password" id="confirmPassword" name="password_confirmation" placeholder="Sahkan kata laluan" required>
                            <button type="button" class="eye-btn" onclick="togglePassword('confirmPassword', this)">Lihat</button>
                        </div>
                        <div id="confirmHint" class="hint"></div>
                    </div>
                </div>

                <button type="submit" class="main-btn">Sign Up</button>
            </form>

            <div class="bottom-link">
                Sudah mempunyai akaun? <a href="{{ url('/client/login') }}">Log In</a>
            </div>
        </section>
    </main>

    <script>
        const email = document.getElementById('email');
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirmPassword');
        const emailHint = document.getElementById('emailHint');
        const passwordHint = document.getElementById('passwordHint');
        const confirmHint = document.getElementById('confirmHint');

        function setHint(element, message, status) {
            element.textContent = message;
            element.className = 'hint ' + status;
        }

        email.addEventListener('input', function () {
            if (email.value.length === 0) {
                emailHint.className = 'hint';
                emailHint.textContent = '';
                return;
            }

            if (!email.value.includes('@')) {
                setHint(emailHint, 'Emel mesti mengandungi simbol @.', 'bad');
            } else {
                setHint(emailHint, 'Format emel kelihatan betul.', 'good');
            }
        });

        password.addEventListener('input', function () {
            const value = password.value;

            if (value.length === 0) {
                passwordHint.className = 'hint';
                passwordHint.textContent = '';
                return;
            }

            const strong = value.length >= 6 && /[A-Z]/.test(value) && /[0-9]/.test(value) && /[^A-Za-z0-9]/.test(value);

            if (!strong) {
                setHint(passwordHint, 'Minimum 6 aksara, huruf besar, nombor dan simbol khas.', 'bad');
            } else {
                setHint(passwordHint, 'Kata laluan kuat.', 'good');
            }

            checkConfirmPassword();
        });

        confirmPassword.addEventListener('input', checkConfirmPassword);

        function checkConfirmPassword() {
            if (confirmPassword.value.length === 0) {
                confirmHint.className = 'hint';
                confirmHint.textContent = '';
                return;
            }

            if (confirmPassword.value !== password.value) {
                setHint(confirmHint, 'Sahkan kata laluan tidak sama.', 'bad');
            } else {
                setHint(confirmHint, 'Kata laluan sepadan.', 'good');
            }
        }

        function togglePassword(id, button) {
            const input = document.getElementById(id);

            if (input.type === 'password') {
                input.type = 'text';
                button.textContent = 'Sembunyi';
            } else {
                input.type = 'password';
                button.textContent = 'Lihat';
            }
        }

        document.getElementById('registerForm').addEventListener('submit', function (event) {
            if (!email.value.includes('@')) {
                event.preventDefault();
                alert('Sila masukkan emel yang sah.');
                return;
            }

            if (password.value !== confirmPassword.value) {
                event.preventDefault();
                alert('Kata laluan dan sahkan kata laluan tidak sama.');
            }
        });
    </script>
</body>
</html>

