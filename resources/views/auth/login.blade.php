<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Rumah Belajar Anakku (RBA)</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-rba.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/rba-style.css') }}?v=6">
</head>
<body>
<div class="login-shell">
    <div class="login-left">
        <a href="{{ route('beranda') }}" style="display: flex; align-items: center;">
            <img src="{{ asset('images/logo-rba.png') }}" alt="Logo Rumah Belajar Anakku" style="height: 54px; width: auto;">
        </a>

        <div style="text-align: center; margin: 16px 0;">
            <img src="{{ asset('images/login-illustration.svg') }}" alt="Ilustrasi Portal RBA" style="width: 100%; max-width: 390px; margin: 0 auto 20px;">
            <h1 style="font-size: 26px; font-weight: 900; color: var(--ink); letter-spacing: -0.02em; margin-bottom: 8px;">
                Satu Portal untuk Semua Urusan Bimbel.
            </h1>
            <p style="font-size: 14px; color: var(--ink-body); max-width: 400px; margin: 0 auto;">
                Kelola pendaftaran siswa, pantau kuota kelas, terbitkan tagihan SPP anti-ganda, dan verifikasi transfer lebih cepat.
            </p>
        </div>

        <div style="font-size: 12px; color: var(--ink-muted); text-align: center;">
            &copy; 2026 Rumah Belajar Anakku (RBA) &bull; Sawangan Permai, Depok
        </div>
    </div>

    <div class="login-right">
        <div class="login-box">
            <div style="margin-bottom: 18px;">
                <img src="{{ asset('images/logo-rba.png') }}" alt="Logo RBA" style="height: 46px; width: auto; margin-bottom: 14px;">
                <h2 style="font-size: 26px; font-weight: 900; color: var(--ink); margin-bottom: 6px;">Selamat Datang!</h2>
                <p style="font-size: 13.5px; color: var(--ink-muted);">Masuk menggunakan akun Pemilik, Staf Admin, atau Wali Murid.</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="form-group">
                    <label>Alamat Email</label>
                    <input type="email" id="emailInput" name="email" value="{{ old('email') }}" placeholder="contoh: pemilik@rba.com" required autofocus>
                </div>

                <div class="form-group">
                    <label>Kata Sandi</label>
                    <div style="position: relative;">
                        <input type="password" id="passInput" name="password" placeholder="Masukkan kata sandi" required style="padding-right: 76px;">
                        <button type="button" onclick="togglePass()" id="toggleBtn" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: var(--brand-soft); color: var(--brand); border: none; padding: 4px 10px; border-radius: 99px; font-size: 11.5px; font-weight: 700; cursor: pointer;">Lihat</button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; font-size: 14.5px; margin-top: 4px;">
                    Masuk Sekarang &rarr;
                </button>
            </form>

            <div style="margin-top: 24px; padding: 16px; background: var(--brand-soft); border-radius: 16px;">
                <div style="font-size: 11.5px; font-weight: 800; color: var(--ink-muted); text-transform: uppercase;">
                    ⚡ Isi Cepat Akun Demo (1 Klik):
                </div>
                <div class="demo-btn-grid">
                    <button type="button" class="demo-chip" onclick="fillDemo('pemilik@rba.com')">Pemilik</button>
                    <button type="button" class="demo-chip" onclick="fillDemo('staf@rba.com')">Staf Admin</button>
                    <button type="button" class="demo-chip" onclick="fillDemo('wali1@rba.com')">Wali Murid</button>
                </div>
                <div style="font-size: 11.5px; color: var(--ink-muted); margin-top: 8px; text-align: center;">
                    Password semua akun demo: <code>password123</code>
                </div>
            </div>

            <div style="text-align: center; margin-top: 18px;">
                <a href="{{ route('beranda') }}" style="font-size: 13px; font-weight: 700; color: var(--brand);">&larr; Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</div>

<script>
function fillDemo(email) {
    document.getElementById('emailInput').value = email;
    document.getElementById('passInput').value = 'password123';
}
function togglePass() {
    const p = document.getElementById('passInput');
    const b = document.getElementById('toggleBtn');
    if (p.type === 'password') { p.type = 'text'; b.textContent = 'Tutup'; }
    else { p.type = 'password'; b.textContent = 'Lihat'; }
}
</script>
</body>
</html>
