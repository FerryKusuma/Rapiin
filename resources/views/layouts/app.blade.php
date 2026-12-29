<div>
    <!-- Breathing in, I calm body and mind. Breathing out, I smile. - Thich Nhat Hanh -->
</div>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#050608">
    <title>@yield('title', $title.' · Rapiin')</title>
    <link rel="stylesheet" href="{{ asset('css/rapiin-app.css') }}">
</head>
<body>
    <div class="app-shell">
        <div class="sidebar-backdrop" data-sidebar-close></div>
        <aside class="sidebar" id="app-sidebar">
            <a class="brand" href="{{ route('home') }}" aria-label="Rapiin, halaman utama">
                <span class="brand-mark" aria-hidden="true">r</span>
                <span>rapiin</span>
            </a>

            <div class="workspace-label">WORKSPACE PRIBADI</div>
            <nav class="side-nav" aria-label="Navigasi utama">
                <a class="nav-link{{ request()->routeIs('dashboard') ? ' active' : '' }}" href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>
                    <x-icon name="dashboard" class="nav-icon" /><span>Dashboard</span>
                </a>
                <div class="nav-caption">KELOLA KESEHARIAN</div>
                <a class="nav-link{{ request()->routeIs('keuangan') ? ' active' : '' }}" href="{{ route('keuangan') }}" @if(request()->routeIs('keuangan')) aria-current="page" @endif>
                    <x-icon name="wallet" class="nav-icon" /><span>Keuangan</span>
                </a>
                <a class="nav-link{{ request()->routeIs('tugas') ? ' active' : '' }}" href="{{ route('tugas') }}" @if(request()->routeIs('tugas')) aria-current="page" @endif>
                    <x-icon name="tasks" class="nav-icon" /><span>Tugas</span><span class="nav-count">4</span>
                </a>
                <a class="nav-link{{ request()->routeIs('catatan') ? ' active' : '' }}" href="{{ route('catatan') }}" @if(request()->routeIs('catatan')) aria-current="page" @endif>
                    <x-icon name="notes" class="nav-icon" /><span>Catatan</span>
                </a>
                <a class="nav-link{{ request()->routeIs('kalender') ? ' active' : '' }}" href="{{ route('kalender') }}" @if(request()->routeIs('kalender')) aria-current="page" @endif>
                    <x-icon name="calendar" class="nav-icon" /><span>Kalender</span>
                </a>
                <div class="nav-caption">TUMBUH SETIAP HARI</div>
                <a class="nav-link{{ request()->routeIs('goals') ? ' active' : '' }}" href="{{ route('goals') }}" @if(request()->routeIs('goals')) aria-current="page" @endif>
                    <x-icon name="target" class="nav-icon" /><span>Goals</span>
                </a>
                <a class="nav-link{{ request()->routeIs('habits') ? ' active' : '' }}" href="{{ route('habits') }}" @if(request()->routeIs('habits')) aria-current="page" @endif>
                    <x-icon name="clock" class="nav-icon" /><span>Habits</span>
                </a>
                <a class="nav-link{{ request()->routeIs('analytics') ? ' active' : '' }}" href="{{ route('analytics') }}" @if(request()->routeIs('analytics')) aria-current="page" @endif>
                    <x-icon name="chart" class="nav-icon" /><span>Analytics</span>
                </a>
                <div class="nav-caption">AKUN</div>
                <a class="nav-link{{ request()->routeIs('langganan') ? ' active' : '' }}" href="{{ route('langganan') }}" @if(request()->routeIs('langganan')) aria-current="page" @endif>
                    <x-icon name="sparkles" class="nav-icon" /><span>Langganan</span>
                </a>
                <a class="nav-link{{ request()->routeIs('admin') ? ' active' : '' }}" href="{{ route('admin') }}" @if(request()->routeIs('admin')) aria-current="page" @endif>
                    <x-icon name="settings" class="nav-icon" /><span>Admin</span>
                </a>
            </nav>

            <div class="sidebar-bottom">
                <div class="plan-mini">
                    <span class="plan-mini-icon"><x-icon name="sparkles" /></span>
                    <div><strong>Paket Free</strong><small>Ruang untuk mulai</small></div>
                    <a href="{{ route('langganan') }}" aria-label="Lihat paket langganan">→</a>
                </div>
                <div class="profile-mini">
                    <span class="avatar">NS</span>
                    <span><strong>Nadia Saputri</strong><small>Ruang pribadi</small></span>
                    <span class="profile-more" aria-hidden="true">···</span>
                </div>
            </div>
        </aside>

        <main class="main-panel">
            <header class="topbar">
                <div class="topbar-left">
                    <button class="icon-button mobile-menu" type="button" aria-label="Buka navigasi" aria-controls="app-sidebar" aria-expanded="false" data-sidebar-toggle><x-icon name="menu" /></button>
                    <div class="breadcrumb"><a href="{{ route('home') }}">Rapiin</a><span>/</span><strong>{{ $title }}</strong></div>
                </div>
                <div class="topbar-actions">
                    <label class="search-box">
                        <x-icon name="search" />
                        <input type="search" placeholder="Cari di halaman ini..." aria-label="Cari di halaman ini" data-page-search>
                        <kbd>Ctrl K</kbd>
                    </label>
                    <button class="icon-button notification-button" type="button" aria-label="Notifikasi pratinjau" data-demo-action><x-icon name="bell" /><span class="notification-dot"></span></button>
                    <span class="topbar-avatar" aria-label="Profil Nadia Saputri">NS</span>
                </div>
            </header>

            <div class="page-content">
                <div class="demo-banner" role="note">
                    <span class="demo-banner-icon"><x-icon name="info" /></span>
                    <span><strong>Pratinjau antarmuka.</strong> Informasi pada halaman ini adalah contoh tampilan, belum tersimpan ke database.</span>
                </div>
                @yield('content')
                <footer class="app-footer">
                    <span>© {{ date('Y') }} Rapiin</span>
                    <span>Hidup lebih teratur, semua dalam satu tempat.</span>
                </footer>
            </div>
        </main>
    </div>

    <div class="toast-message" role="status" aria-live="polite" data-demo-toast hidden>
        Ini masih pratinjau. Aksi akan tersedia setelah modul dihubungkan ke database.
    </div>
    <script src="{{ asset('js/rapiin-app.js') }}" defer></script>
</body>
</html>
