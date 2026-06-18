<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Sistem Sewaan Pusat Kebudayaan' }}</title>
    <link rel="stylesheet" href="{{ asset('css/client-web.css') }}">
</head>
<body>
    <header class="client-header">
        <div class="header-inner">
            <a href="{{ route('client.home') }}" class="brand-card" aria-label="Sistem Sewaan Pusat Kebudayaan">
                <div class="brand-logos">
                    <div class="logo-box">
                        <img src="{{ asset('client/images/upsi_logo.png') }}" alt="UPSI" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <span class="logo-fallback">UPSI</span>
                    </div>
                    <div class="logo-box">
                        <img src="{{ asset('client/images/puskeb_logo.png') }}" alt="Pusat Kebudayaan" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <span class="logo-fallback">Pusat<br>Kebudayaan</span>
                    </div>
                </div>
                <div class="brand-title">
                    <h1><span>SISTEM SEWAAN</span><span>PUSAT KEBUDAYAAN</span></h1>
                    <p>Universiti Pendidikan Sultan Idris</p>
                </div>
            </a>

            <nav class="nav-pills" aria-label="Navigasi Client">
                <a class="{{ ($active ?? '') === 'home' ? 'active' : '' }}" href="{{ route('client.home') }}">Utama</a>
                <a class="{{ ($active ?? '') === 'items' ? 'active' : '' }}" href="{{ route('client.items') }}">Barangan</a>
                <a class="{{ ($active ?? '') === 'status' ? 'active' : '' }}" href="{{ route('client.status') }}">Status</a>
                <a class="{{ ($active ?? '') === 'records' ? 'active' : '' }}" href="{{ route('client.records') }}">Rekod</a>
                <a class="{{ ($active ?? '') === 'cart' ? 'active' : '' }}" href="{{ route('client.cart') }}"><span>🛒</span> Troli</a>
            </nav>

            <a href="{{ route('client.profile') }}" class="profile-pill" aria-label="Profil Client">
                <div class="profile-icon">👤</div>
                <div class="profile-info">
                    <strong>{{ strtoupper($clientName ?? 'PENGGUNA') }}</strong>
                    <span>{{ $clientEmail ?? '' }}</span>
                </div>
            </a>
        </div>
    </header>

    @if(session('success'))
        <div class="flash success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="flash error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="flash error">{{ $errors->first() }}</div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="client-footer">
        <div class="footer-inner">
            <div>
                <h3>Sistem Sewaan Pusat Kebudayaan</h3>
                <p>Platform digital untuk tempahan barangan kebudayaan, semakan status temu janji, rekod sewaan dan peringatan pemulangan.</p>
            </div>
            <div class="footer-links">
                <a href="{{ route('client.home') }}">Utama</a>
                <a href="{{ route('client.items') }}">Barangan</a>
                <a href="{{ route('client.status') }}">Status</a>
                <a href="{{ route('client.records') }}">Rekod</a>
            </div>
            <div class="footer-copy">
                © {{ date('Y') }} Pusat Kebudayaan UPSI
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
