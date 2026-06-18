<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Sewaan Pusat Kebudayaan UPSI</title>

    <style>
        :root {
            --navy: #061a2f;
            --deep: #020b18;
            --gold: #f4c95d;
            --cream: #fff1bd;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            min-height: 100vh;
            background: var(--deep);
            overflow-x: hidden;
        }

        .welcome-page {
            min-height: 100vh;
            width: 100%;
            position: relative;
            background-image: url("{{ asset('client/images/culture_bg.png') }}");
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 20px;
            overflow: hidden;
        }

        .welcome-page::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(
                    to bottom,
                    rgba(3, 16, 31, 0.16) 0%,
                    rgba(3, 16, 31, 0.34) 42%,
                    rgba(2, 10, 22, 0.82) 82%,
                    rgba(2, 10, 22, 0.98) 100%
                ),
                radial-gradient(
                    circle at center,
                    rgba(0, 0, 0, 0.05) 0%,
                    rgba(0, 0, 0, 0.35) 100%
                );
            z-index: 1;
        }

        .admin-login {
            position: absolute;
            top: 30px;
            right: 42px;
            z-index: 5;
            text-decoration: none;
            color: var(--cream);
            font-size: 14px;
            font-weight: 900;
            padding: 12px 26px;
            border-radius: 999px;
            border: 1.5px solid rgba(244, 201, 93, 0.72);
            background: rgba(4, 14, 28, 0.35);
            backdrop-filter: blur(10px);
        }

        .hero {
            position: relative;
            z-index: 2;
            width: min(980px, 94vw);
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .logo-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 18px;
            margin-bottom: 18px;
        }

        .logo-box {
            width: 128px;
            height: 70px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.97);
            padding: 10px 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 14px 28px rgba(0, 0, 0, 0.25), 0 0 0 3px rgba(244, 201, 93, 0.26);
        }

        .logo-box img {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
        }

        .tag {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 330px;
            padding: 9px 28px;
            border-radius: 999px;
            color: var(--cream);
            background: rgba(38, 28, 10, 0.45);
            border: 1.4px solid rgba(244, 201, 93, 0.58);
            font-size: 14px;
            font-weight: 900;
            letter-spacing: 5px;
            text-transform: uppercase;
            margin-bottom: 18px;
        }

        .title {
            color: var(--white);
            font-family: Georgia, 'Times New Roman', serif;
            font-size: clamp(46px, 6vw, 82px);
            font-weight: 900;
            line-height: 0.98;
            letter-spacing: 0.5px;
            text-shadow: 0 7px 18px rgba(0, 0, 0, 0.62);
        }

        .subtitle {
            margin-top: 20px;
            color: var(--gold);
            font-size: clamp(18px, 2vw, 28px);
            font-weight: 900;
            letter-spacing: 1px;
            text-shadow: 0 4px 12px rgba(0, 0, 0, 0.50);
        }

        .description {
            margin-top: 14px;
            color: rgba(255, 255, 255, 0.92);
            font-size: clamp(15px, 1.35vw, 20px);
            line-height: 1.45;
            font-weight: 700;
            max-width: 650px;
            text-shadow: 0 4px 12px rgba(0, 0, 0, 0.55);
        }

        .button-area {
            margin-top: 36px;
            width: min(460px, 90vw);
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .btn {
            width: 100%;
            height: 58px;
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            text-decoration: none;
            font-size: 20px;
            font-weight: 900;
            letter-spacing: 0.2px;
            transition: 0.22s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-signup {
            color: #071a33;
            background: linear-gradient(135deg, #fffdf2, #ffe18b);
            box-shadow: 0 16px 32px rgba(0, 0, 0, 0.32);
        }

        .btn-login {
            color: var(--white);
            background: rgba(12, 27, 47, 0.66);
            border: 1.3px solid rgba(255, 255, 255, 0.34);
            backdrop-filter: blur(10px);
            box-shadow: 0 14px 28px rgba(0, 0, 0, 0.24);
        }

        .footer {
            margin-top: 24px;
            color: rgba(255, 255, 255, 0.92);
            font-size: 15px;
            line-height: 1.45;
            font-weight: 700;
            text-shadow: 0 4px 12px rgba(0, 0, 0, 0.55);
        }

        .footer strong {
            color: var(--gold);
            font-weight: 900;
        }

        @media (max-width: 700px) {
            .admin-login {
                top: 18px;
                right: 18px;
                font-size: 12px;
                padding: 9px 15px;
            }

            .logo-row {
                margin-top: 40px;
            }

            .logo-box {
                width: 108px;
                height: 62px;
                padding: 9px 14px;
            }

            .tag {
                min-width: auto;
                font-size: 11px;
                letter-spacing: 2.8px;
                padding: 8px 18px;
            }

            .title {
                font-size: clamp(38px, 11vw, 54px);
            }

            .button-area {
                margin-top: 28px;
            }
        }
    </style>
</head>
<body>
    <main class="welcome-page">
        <a href="{{ url('/admin/login') }}" class="admin-login">Log In as Admin</a>

        <section class="hero">
            <div class="logo-row">
                <div class="logo-box">
                    <img src="{{ asset('client/images/upsi_logo.png') }}" alt="UPSI Logo">
                </div>
                <div class="logo-box">
                    <img src="{{ asset('client/images/puskeb_logo.png') }}" alt="Pusat Kebudayaan Logo">
                </div>
            </div>

            <div class="tag">Pusat Kebudayaan UPSI</div>

            <h1 class="title">Sistem Sewaan<br>Pusat Kebudayaan</h1>

            <div class="subtitle">Universiti Pendidikan Sultan Idris</div>

            <p class="description">
                Semak barangan, buat tempahan temu janji dan<br>
                urus rekod sewaan secara digital.
            </p>

            <div class="button-area">
                <a href="{{ url('/client/register') }}" class="btn btn-signup">Sign Up <span>›</span></a>
                <a href="{{ url('/client/login') }}" class="btn btn-login">Log In <span>›</span></a>
            </div>

        </section>
    </main>
</body>
</html>
