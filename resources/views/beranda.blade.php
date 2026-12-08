<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda — Rumah Belajar Anakku (RBA)</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-rba.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/rba-style.css') }}?v=6">
</head>
<body style="background: #FFFFFF;">
    <!-- Navbar dengan Logo Asli RBA -->
    <nav class="public-nav">
        <div class="container public-nav-inner">
            <a href="{{ route('beranda') }}" style="display: flex; align-items: center;">
                <img src="{{ asset('images/logo-rba.png') }}" alt="Logo Rumah Belajar Anakku" class="rba-logo-nav">
            </a>

            <div class="public-links">
                <a href="#jenjang">Jenjang</a>
                <a href="#program">Program & Tarif</a>
                <a href="#jadwal">Jadwal</a>
                <a href="#testimoni">Testimoni</a>
            </div>

            <div style="display: flex; align-items: center; gap: 12px;">
                @auth
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Masuk Dashboard &rarr;</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Masuk</a>
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Mulai Belajar</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Lavender dengan Lengkungan Gelombang Halus -->
    <section class="hero-wave-wrap">
        <div class="container hero-grid">
            <div>
                <div class="hero-badge">
                    <span style="color: #F59E0B;">✨</span>
                    <span>Bimbel Terpercaya Sawangan Permai &bull; Sejak 2015</span>
                </div>

                <h1 class="hero-title">
                    Belajar Makin Seru,<br>
                    Raih <span class="highlight-underline">
                        Prestasi
                        <svg viewBox="0 0 220 18" fill="none" preserveAspectRatio="none">
                            <path d="M3 10 Q72 2 152 6 T217 9" stroke="#FEC051" stroke-width="5.5" stroke-linecap="round"/>
                            <path d="M18 14 Q95 8 188 12" stroke="#FFD782" stroke-width="3" stroke-linecap="round"/>
                        </svg>
                    </span><br>
                    Impian.
                </h1>

                <p class="hero-desc">
                    Pendampingan belajar ramah dan menyenangkan untuk jenjang <strong>Bimba, SD, SMP, dan SMA</strong>. Tanpa biaya pendaftaran awal, jadwal fleksibel, serta sistem pendaftaran dan pembayaran SPP bulanan yang transparan.
                </p>

                <div style="display: flex; gap: 14px; flex-wrap: wrap;">
                    <a href="#program" class="btn btn-primary">Jelajahi Program</a>
                    <a href="{{ route('login') }}" class="btn btn-outline">Hubungi / Masuk Portal</a>
                </div>
            </div>

            <div class="hero-visual">
                <img src="{{ asset('images/hero-rba.png') }}" alt="Ilustrasi Belajar di Rumah Belajar Anakku">
            </div>
        </div>

        <!-- Smooth Curved Bottom Wave -->
        <svg class="hero-wave-svg" viewBox="0 0 1440 72" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,0 Q720,96 1440,0 L1440,72 L0,72 Z" fill="#FFFFFF"/>
        </svg>
    </section>

    <!-- Jenjang Pendidikan (4 Kartu Warna Pastel Cerah Persis Mockup) -->
    <section id="jenjang" class="jenjang-section">
        <div class="container">
            <h2 class="section-heading-center">Jenjang Pendidikan</h2>

            <div class="jenjang-grid">
                <a href="#program" onclick="filterByTag('Bimba')" class="jenjang-card bimba">
                    <div class="jenjang-icon-circle">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="8"/>
                            <path d="M8 9.5 C9.5 7 14.5 7 16 9.5"/>
                            <circle cx="9.5" cy="12" r="0.8" fill="currentColor"/>
                            <circle cx="14.5" cy="12" r="0.8" fill="currentColor"/>
                            <path d="M9.5 15 C10.5 16.5 13.5 16.5 14.5 15"/>
                            <path d="M3.5 11.5 C2.8 11.5 2.8 13.5 4 13.5"/>
                            <path d="M20.5 11.5 C21.2 11.5 21.2 13.5 20 13.5"/>
                        </svg>
                    </div>
                    <div>
                        <h3>Bimba Pagi</h3>
                        <p>Calistung ceria usia dini (09.30–12.00)</p>
                    </div>
                </a>

                <a href="#program" onclick="filterByTag('Reguler')" class="jenjang-card sd">
                    <div class="jenjang-icon-circle">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12.5" r="7.5"/>
                            <path d="M6.5 10 C8 6 16 6 17.5 10"/>
                            <circle cx="9.5" cy="12.5" r="0.8" fill="currentColor"/>
                            <circle cx="14.5" cy="12.5" r="0.8" fill="currentColor"/>
                            <path d="M9.8 15.2 Q12 16.8 14.2 15.2"/>
                        </svg>
                    </div>
                    <div>
                        <h3>Sekolah<br>Dasar (SD)</h3>
                        <p>Matematika, IPA, B. Inggris & PR</p>
                    </div>
                </a>

                <a href="#program" onclick="filterByTag('Reguler')" class="jenjang-card smp">
                    <div class="jenjang-icon-circle">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="5" y="4" width="12" height="16" rx="2"/>
                            <line x1="8" y1="8" x2="14" y2="8"/>
                            <line x1="8" y1="12" x2="12" y2="12"/>
                            <path d="M15.5 14.5 L19.5 10.5 L21 12 L17 16 L15 16.5 Z"/>
                        </svg>
                    </div>
                    <div>
                        <h3>SMP / MTs</h3>
                        <p>Pendalaman konsep & latihan ujian</p>
                    </div>
                </a>

                <a href="#program" onclick="filterByTag('Private')" class="jenjang-card sma">
                    <div class="jenjang-icon-circle">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 10 L12 5 L2 10 L12 15 Z"/>
                            <path d="M6 12 V17 C9 19.5 15 19.5 18 17 V12"/>
                            <path d="M20 11 V17"/>
                        </svg>
                    </div>
                    <div>
                        <h3>SMA &amp;<br>UTBK/SNBT</h3>
                        <p>Target lolos UI, IPB, UGM & Telkom</p>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Program & Tarif Layanan -->
    <section id="program" style="padding: 64px 0; background: #FAF9FF; border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
        <div class="container">
            <div style="text-align: center; max-width: 600px; margin: 0 auto 28px;">
                <h2 style="font-size: 30px; font-weight: 900; color: var(--ink); letter-spacing: -0.025em;">Program &amp; Tarif Layanan</h2>
                <p style="font-size: 14.5px; color: var(--ink-muted); margin-top: 6px;">Pembayaran bulanan yang ringan tanpa biaya pendaftaran. Pilih kategori program sesuai kebutuhan anak.</p>
            </div>

            <div class="filter-pills">
                <button type="button" class="filter-pill-btn active" onclick="filterPrograms('all', this)">Semua Program</button>
                <button type="button" class="filter-pill-btn" onclick="filterPrograms('Reguler', this)">Reguler</button>
                <button type="button" class="filter-pill-btn" onclick="filterPrograms('Private', this)">Private</button>
                <button type="button" class="filter-pill-btn" onclick="filterPrograms('Private Online', this)">Online</button>
                <button type="button" class="filter-pill-btn" onclick="filterPrograms('Home Visit', this)">Home Visit</button>
                <button type="button" class="filter-pill-btn" onclick="filterPrograms('Bimba', this)">Bimba Pagi</button>
            </div>

            <div class="grid-3" id="programGrid">
                @foreach($programs as $p)
                @php
                    $thumb = match($p->jenis_program) {
                        'Reguler' => 'images/prog-reguler.svg',
                        'Private' => 'images/prog-private.svg',
                        'Private Online' => 'images/prog-online.svg',
                        'Home Visit' => 'images/prog-homevisit.svg',
                        'Bimba' => 'images/prog-bimba.svg',
                        default => 'images/prog-reguler.svg',
                    };
                @endphp
                <div class="program-card" data-jenis="{{ $p->jenis_program }}">
                    <div class="program-thumb">
                        <img src="{{ asset($thumb) }}" alt="{{ $p->nama_program }}">
                        <span class="program-tag-float">{{ $p->jenis_program }}</span>
                    </div>
                    <div class="program-body">
                        <div>
                            <div style="display: flex; justify-content: space-between; font-size: 12px; color: var(--ink-muted); margin-bottom: 6px;">
                                <span>8x Pertemuan / bulan</span>
                                <span style="color: #F59E0B; font-weight: 700;">★ 4.9</span>
                            </div>
                            <h3 style="font-size: 17.5px; font-weight: 800; color: var(--ink); margin-bottom: 8px;">{{ $p->nama_program }}</h3>
                            <p style="font-size: 13px; color: var(--ink-body); margin-bottom: 18px;">{{ $p->deskripsi }}</p>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 14px; border-top: 1px solid var(--border);">
                            <div class="tabular">
                                <span style="font-size: 20px; font-weight: 900; color: var(--brand);">Rp {{ number_format($p->tarif, 0, ',', '.') }}</span>
                                <span style="font-size: 11.5px; color: var(--ink-muted);">/{{ str_replace('per_', '', $p->satuan_tarif) }}</span>
                            </div>
                            <a href="{{ route('login') }}" class="btn btn-soft btn-sm">Daftar &rarr;</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Stats Strip -->
            <div class="stats-strip" style="margin-top: 44px;">
                <div class="stats-item">
                    <div class="stats-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
                    <div><div style="font-size: 24px; font-weight: 900;">11+ Tahun</div><div style="font-size: 12.5px; color: #C4B5FD;">Berdiri Sejak 2015</div></div>
                </div>
                <div class="stats-item">
                    <div class="stats-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
                    <div><div style="font-size: 24px; font-weight: 900;">69+ Siswa</div><div style="font-size: 12.5px; color: #C4B5FD;">Aktif SD–SMA &amp; Bimba</div></div>
                </div>
                <div class="stats-item">
                    <div class="stats-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg></div>
                    <div><div style="font-size: 24px; font-weight: 900;">19 Tentor</div><div style="font-size: 12.5px; color: #C4B5FD;">Ramah &amp; Spesialis</div></div>
                </div>
                <div class="stats-item">
                    <div class="stats-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg></div>
                    <div><div style="font-size: 24px; font-weight: 900;">Rp 0</div><div style="font-size: 12.5px; color: #C4B5FD;">Biaya Pendaftaran</div></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Jadwal & Testimoni -->
    <section id="jadwal" style="padding: 60px 0; background: #FFFFFF;">
        <div class="container">
            <h2 class="section-heading-center" style="margin-bottom: 10px;">Jadwal Sesi Belajar</h2>
            <p style="text-align: center; font-size: 14px; color: var(--ink-muted); margin-bottom: 32px;">Senin – Jumat · Durasi 1,5 jam per sesi (2x pertemuan per minggu).</p>

            <div class="grid-3" style="margin-bottom: 58px;">
                <div class="card card-hover" style="background: #FFF2F3; border-color: #FFD5D9;">
                    <span class="badge badge-batal" style="background: #FFF;">Sesi Pagi</span>
                    <h4 style="font-size: 19px; font-weight: 800; margin: 12px 0 6px;">09.30 – 12.00 WIB</h4>
                    <p style="font-size: 13.5px; color: var(--ink-body);">Program Bimba (baca, tulis, hitung anak usia dini) bersama Ibu Zul.</p>
                </div>
                <div class="card card-hover" style="background: #EDF9F7; border-color: #C7ECE6;">
                    <span class="badge badge-aktif" style="background: #FFF;">Sore · Sesi 1</span>
                    <h4 style="font-size: 19px; font-weight: 800; margin: 12px 0 6px;">16.30 – 18.00 WIB</h4>
                    <p style="font-size: 13.5px; color: var(--ink-body);">Kelas Reguler (3–5 siswa) &amp; Private 1-on-1 untuk jenjang SD, SMP, SMA.</p>
                </div>
                <div class="card card-hover" style="background: #F4F1FD; border-color: #DFD8FA;">
                    <span class="badge badge-menunggu_verifikasi" style="background: #FFF;">Malam · Sesi 2</span>
                    <h4 style="font-size: 19px; font-weight: 800; margin: 12px 0 6px;">18.30 – 20.00 WIB</h4>
                    <p style="font-size: 13.5px; color: var(--ink-body);">Kelas Reguler SMP–SMA &amp; bimbingan intensif persiapan UTBK PTN.</p>
                </div>
            </div>

            <div id="testimoni">
                <h2 class="section-heading-center" style="margin-bottom: 28px;">Kata Orang Tua &amp; Alumni</h2>
                <div class="grid-3" style="margin-bottom: 0;">
                    <div class="card">
                        <div style="color: #F59E0B; margin-bottom: 10px;">★★★★★</div>
                        <p style="font-size: 13.5px; color: var(--ink-body); margin-bottom: 16px;">"Anak saya jadi makin percaya diri di Matematika. Pembayaran bulanan sangat membantu dan sekarang mudah pantau tagihan lewat portal."</p>
                        <div class="cell-student">
                            <div class="mini-avatar" style="background: #FFE6E9; color: #C93242;">RS</div>
                            <div><div style="font-size: 13px; font-weight: 800;">Ibu Ratna Sari</div><div style="font-size: 11.5px; color: var(--ink-muted);">Wali Murid SMPN 10 Depok</div></div>
                        </div>
                    </div>
                    <div class="card">
                        <div style="color: #F59E0B; margin-bottom: 10px;">★★★★★</div>
                        <p style="font-size: 13.5px; color: var(--ink-body); margin-bottom: 16px;">"Tentornya ramah dan sabar banget jelasin materi UTBK. Alhamdulillah berhasil lolos masuk Universitas Indonesia."</p>
                        <div class="cell-student">
                            <div class="mini-avatar" style="background: #E3F5F2; color: #2D7A72;">AL</div>
                            <div><div style="font-size: 13px; font-weight: 800;">Alumni RBA</div><div style="font-size: 11.5px; color: var(--ink-muted);">Mahasiswa UI · Eks Kelas Private</div></div>
                        </div>
                    </div>
                    <div class="card">
                        <div style="color: #F59E0B; margin-bottom: 10px;">★★★★★</div>
                        <p style="font-size: 13.5px; color: var(--ink-body); margin-bottom: 16px;">"Program Bimba pagi bersama Ibu Zul seru sekali, anak senang berangkat belajar dan cepat lancar membaca."</p>
                        <div class="cell-student">
                            <div class="mini-avatar" style="background: #FFF4D8; color: #B87200;">RM</div>
                            <div><div style="font-size: 13px; font-weight: 800;">Ibu Rina Marlina</div><div style="font-size: 11.5px; color: var(--ink-muted);">Wali Murid Program Bimba</div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer dengan Logo Asli RBA -->
    <footer style="background: var(--ink); color: #C4B5FD; padding: 36px 0; font-size: 13px;">
        <div class="container" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
            <div style="display: flex; align-items: center; gap: 14px;">
                <img src="{{ asset('images/logo-rba.png') }}" alt="Logo RBA" class="rba-logo-footer">
                <div>
                    <div style="color: #FFF; font-weight: 800; font-size: 15px;">Rumah Belajar Anakku (RBA)</div>
                    <div style="font-size: 12px;">Ruko Perumahan Sawangan Permai, Kota Depok &bull; Berdiri Sejak 2015</div>
                </div>
            </div>
            <div>Sistem Manajemen Pendaftaran &amp; SPP &bull; Tugas Besar PAW 2026</div>
        </div>
    </footer>

    <script>
        function filterPrograms(jenis, btn) {
            document.querySelectorAll('.filter-pill-btn').forEach(b => b.classList.remove('active'));
            if (btn) btn.classList.add('active');
            document.querySelectorAll('#programGrid .program-card').forEach(card => {
                card.style.display = (jenis === 'all' || card.dataset.jenis === jenis) ? 'flex' : 'none';
            });
        }
        function filterByTag(jenis) {
            const btn = Array.from(document.querySelectorAll('.filter-pill-btn')).find(b => b.textContent.includes(jenis));
            filterPrograms(jenis, btn);
        }
    </script>
</body>
</html>
