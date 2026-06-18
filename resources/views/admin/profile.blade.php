<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Admin</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #eef3fb;
            color: #111827;
            padding: 35px;
        }

        .profile-card {
            max-width: 900px;
            background: white;
            margin: 0 auto;
            border-radius: 20px;
            padding: 35px 45px;
            border-top: 6px solid #123f84;
            box-shadow: 0 8px 25px rgba(15,23,42,0.08);
        }

        .profile-icon {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 42px;
            margin: 0 auto 18px;
        }

        h1 {
            text-align: center;
            color: #123f84;
            font-size: 36px;
            margin: 0 0 28px;
        }

        label {
            display: block;
            font-weight: bold;
            font-size: 17px;
            margin-bottom: 9px;
            color: #111827;
        }

        .form-group {
            margin-bottom: 22px;
        }

        input {
            width: 100%;
            padding: 15px 16px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            font-size: 16px;
            outline: none;
        }

        input:focus {
            border-color: #174894;
            box-shadow: 0 0 0 3px rgba(23,72,148,0.12);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 55px;
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            cursor: pointer;
            font-size: 20px;
            padding: 5px;
        }

        .note {
            margin-top: 7px;
            color: #64748b;
            font-size: 14px;
            line-height: 1.5;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .error ul {
            margin: 8px 0 0;
            padding-left: 20px;
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            background: #d8aa2b;
            border: none;
            border-radius: 12px;
            font-weight: bold;
            font-size: 17px;
            cursor: pointer;
            margin-top: 10px;
        }

        .submit-btn:hover {
            background: #c99a20;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #123f84;
            font-weight: bold;
            text-decoration: none;
            font-size: 17px;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        @media(max-width: 700px) {
            body {
                padding: 18px;
            }

            .profile-card {
                padding: 28px 22px;
            }

            h1 {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>

<div class="profile-card">

    <div class="profile-icon">
        👨‍💼
    </div>

    <h1>Profile Admin</h1>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error">
            Sila semak maklumat berikut:
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-group">
        <label>Nama Admin</label>
        <input type="text" value="{{ $adminName ?? 'ADMIN' }}" readonly>
    </div>

    <div class="form-group">
        <label>Emel Supabase</label>
        <input type="email" value="{{ $adminEmail ?? '-' }}" readonly>
    </div>

    <div class="form-group">
        <label>Status / Role Supabase</label>
        <input
            type="text"
            value="{{ $adminRole ?? 'admin' }}"
            readonly
        >
        <div class="note">
            Kata laluan dan akses admin dikawal di Supabase Auth metadata. Profile client mungkin masih memaparkan kategori seperti Pelajar/Staf kerana table profiles digunakan untuk maklumat pelanggan.
        </div>
    </div>

    <a href="/admin/dashboard" class="back-link">
        ← Kembali ke Dashboard
    </a>

</div>

<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        if (input.type === 'password') {
            input.type = 'text';
            icon.textContent = '🙈';
        } else {
            input.type = 'password';
            icon.textContent = '👁️';
        }
    }
</script>

</body>
</html>
