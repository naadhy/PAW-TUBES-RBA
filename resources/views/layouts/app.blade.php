<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rumah Belajar Anakku (RBA) — Portal Manajemen Bimbel</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-rba.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/rba-style.css') }}?v=6">
</head>
<body>
<div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar()"></div>

<div class="app-shell">
    <aside class="sidebar" id="mainSidebar">
        <div class="sidebar-brand">
            <a href="{{ route('beranda') }}" style="display: flex; align-items: center; gap: 10px;">
                <img src="{{ asset('images/logo-rba.png') }}" alt="Logo RBA" class="rba-logo-sidebar">
            </a>
        </div>

        <nav class="sidebar-nav">
            @auth
                @if(auth()->user()->isPemilik())
                    <div class="sidebar-section-label">Utama</div>
                    <a href="{{ route('pemilik.dashboard') }}" class="nav-link {{ request()->routeIs('pemilik.dashboard') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/></svg>
                        <span>Dashboard</span>
                    </a>

                    <div class="sidebar-section-label">Data Master</div>
                    <a href="{{ route('pemilik.students.index') }}" class="nav-link {{ request()->routeIs('pemilik.students.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        <span>Data Siswa</span>
                    </a>
                    <a href="{{ route('pemilik.programs.index') }}" class="nav-link {{ request()->routeIs('pemilik.programs.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                        <span>Program &amp; Tarif</span>
                    </a>
                    <a href="{{ route('pemilik.classes.index') }}" class="nav-link {{ request()->routeIs('pemilik.classes.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                        <span>Kelas &amp; Kuota</span>
                    </a>

                    <div class="sidebar-section-label">Transaksi &amp; Laporan</div>
                    <a href="{{ route('pemilik.enrollments.index') }}" class="nav-link {{ request()->routeIs('pemilik.enrollments.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/></svg>
                        <span>Penempatan Kelas</span>
                    </a>
                    <a href="{{ route('pemilik.billings.index') }}" class="nav-link {{ request()->routeIs('pemilik.billings.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                        <span>Tagihan Bulanan</span>
                    </a>
                    <a href="{{ route('pemilik.reports.index') }}" class="nav-link {{ request()->routeIs('pemilik.reports.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                        <span>Laporan Keuangan</span>
                    </a>

                    <div class="sidebar-section-label">Pengaturan</div>
                    <a href="{{ route('pemilik.users.index') }}" class="nav-link {{ request()->routeIs('pemilik.users.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.85 1 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                        <span>Kelola Akun</span>
                    </a>

                @elseif(auth()->user()->isStaf())
                    <div class="sidebar-section-label">Operasional Staf</div>
                    <a href="{{ route('staf.verifikasi') }}" class="nav-link {{ request()->routeIs('staf.verifikasi') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        <span>Verifikasi Pembayaran</span>
                    </a>

                @elseif(auth()->user()->isWali())
                    <div class="sidebar-section-label">Portal Wali Murid</div>
                    <a href="{{ route('wali.dashboard') }}" class="nav-link {{ request()->routeIs('wali.dashboard') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                        <span>Ringkasan Anak</span>
                    </a>
                    <a href="{{ route('wali.daftar') }}" class="nav-link {{ request()->routeIs('wali.daftar') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        <span>Daftar Program</span>
                    </a>
                    <a href="{{ route('wali.tagihan') }}" class="nav-link {{ request()->routeIs('wali.tagihan') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                        <span>Tagihan &amp; Bukti Bayar</span>
                    </a>
                @endif
            @endauth

            <div class="sidebar-section-label">Navigasi</div>
            <a href="{{ route('beranda') }}" class="nav-link">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                <span>Beranda Publik</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <strong style="color: var(--ink);">Rumah Belajar Anakku</strong><br>
            Sawangan Permai, Depok
        </div>
    </aside>

    <div class="main-area">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="menu-toggle" onclick="toggleSidebar()" aria-label="Menu">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>
                <div>
                    <div class="topbar-title">Rumah Belajar Anakku (RBA)</div>
                    <div class="topbar-loc">{{ now()->translatedFormat('l, d F Y') }} &bull; Sawangan, Depok</div>
                </div>
            </div>

            <div style="display: flex; align-items: center; gap: 10px;">
                @auth
                    <div class="user-pill">
                        <div class="avatar-circle">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                        <div style="line-height: 1.2;">
                            <div style="font-size: 12.5px; font-weight: 800; color: var(--ink);">{{ auth()->user()->name }}</div>
                            <div style="font-size: 10.5px; font-weight: 700; color: var(--brand); text-transform: uppercase;">{{ auth()->user()->role }}</div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-sm">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Masuk</a>
                @endauth
            </div>
        </header>

        <main class="content">
            @if(session('success'))
                <div class="alert alert-success"><span>✓</span> <span>{{ session('success') }}</span></div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger"><span>!</span> <span>{{ session('error') }}</span></div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul style="margin-left: 16px;">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
function toggleSidebar() {
    document.getElementById('mainSidebar').classList.toggle('open');
    document.getElementById('sidebarBackdrop').classList.toggle('show');
}
</script>
</body>
</html>
