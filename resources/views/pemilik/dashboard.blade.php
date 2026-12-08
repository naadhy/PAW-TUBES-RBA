@extends('layouts.app')

@section('content')
<!-- Friendly Pastel Greeting Banner -->
<div class="welcome-banner">
    <div>
        <div style="font-size: 12.5px; font-weight: 800; color: var(--brand); text-transform: uppercase; letter-spacing: 0.05em;">
            Ringkasan Periode {{ now()->translatedFormat('F Y') }}
        </div>
        <h1 class="page-title" style="margin-top: 2px;">Halo, {{ auth()->user()->name }} 👋</h1>
        <p class="page-sub" style="color: var(--text-body);">Pantau pemasukan SPP, status tunggakan, dan sisa kuota kelas secara real-time.</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('pemilik.billings.create') }}" class="btn btn-primary">+ Buat Tagihan SPP</a>
        <a href="{{ route('pemilik.reports.csv') }}" class="btn btn-success">Export CSV</a>
    </div>
</div>

<!-- 4 Pastel KPI Cards -->
<div class="grid-4">
    <div class="kpi-card">
        <div class="kpi-top">
            <div>
                <div class="kpi-label">Pemasukan Bulan Ini</div>
                <div class="kpi-value text-green">Rp {{ number_format($pemasukanBulanIni, 0, ',', '.') }}</div>
            </div>
            <div class="kpi-icon green">
                <svg fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </div>
        </div>
        <div class="kpi-meta">Terverifikasi status Lunas</div>
    </div>

    <div class="kpi-card">
        <div class="kpi-top">
            <div>
                <div class="kpi-label">Total Tunggakan</div>
                <div class="kpi-value text-red">Rp {{ number_format($totalTunggakan, 0, ',', '.') }}</div>
            </div>
            <div class="kpi-icon red">
                <svg fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            </div>
        </div>
        <div class="kpi-meta">{{ $jumlahTagihanBelumLunas }} tagihan belum selesai</div>
    </div>

    <div class="kpi-card">
        <div class="kpi-top">
            <div>
                <div class="kpi-label">Siswa Aktif</div>
                <div class="kpi-value text-blue">{{ $totalSiswaAktif }} Siswa</div>
            </div>
            <div class="kpi-icon blue">
                <svg fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
        </div>
        <div class="kpi-meta">{{ $menungguVerifikasi }} bukti menunggu verifikasi staf</div>
    </div>

    <div class="kpi-card">
        <div class="kpi-top">
            <div>
                <div class="kpi-label">Sisa Kuota Kelas</div>
                <div class="kpi-value text-amber">{{ $totalSisaKuota }} Kursi</div>
            </div>
            <div class="kpi-icon amber">
                <svg fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
            </div>
        </div>
        <div class="kpi-meta">Dari {{ $classes->count() }} kelas belajar aktif</div>
    </div>
</div>

<!-- Grid Bawah -->
<div class="grid-2-1">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">5 Tagihan SPP Terbaru</h3>
            <a href="{{ route('pemilik.billings.index') }}" class="btn btn-soft btn-sm">Lihat Semua &rarr;</a>
        </div>
        <div class="table-wrap" style="border: none; box-shadow: none;">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Siswa</th>
                        <th>Program</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tagihanTerbaru as $t)
                    <tr>
                        <td><span class="code-chip">{{ $t->kode_tagihan }}</span></td>
                        <td>
                            <div class="cell-student">
                                <div class="mini-avatar">{{ strtoupper(substr($t->student->nama_siswa ?? 'S', 0, 1)) }}</div>
                                <div>
                                    <div style="font-weight: 700; color: var(--midnight);">{{ $t->student->nama_siswa ?? '-' }}</div>
                                    <div style="font-size: 11.5px; color: var(--text-muted);">{{ $t->periode_bulan }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $t->program->nama_program ?? '-' }}</td>
                        <td class="tabular" style="font-weight: 800; color: var(--midnight);">Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</td>
                        <td><span class="badge badge-{{ $t->status }}">{{ str_replace('_', ' ', $t->status) }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="empty-state"><strong>Belum ada tagihan SPP</strong>Klik tombol Buat Tagihan di atas untuk memulai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Kuota Kelas Aktif</h3>
            <a href="{{ route('pemilik.classes.index') }}" style="font-size: 12.5px; font-weight: 700; color: var(--brand);">Kelola &rarr;</a>
        </div>
        @forelse($classes as $c)
            @php
                $terisi = max(0, $c->kuota_maks - $c->sisa_kuota);
                $persen = $c->kuota_maks > 0 ? round(($terisi / $c->kuota_maks) * 100) : 0;
                $barClass = $persen >= 90 ? 'full' : ($persen >= 70 ? 'warn' : '');
            @endphp
            <div style="padding: 13px 15px; background: #FAF9FF; border: 1px solid var(--border); border-radius: 14px; margin-bottom: 12px;">
                <div style="display: flex; justify-content: space-between; align-items: center; font-size: 13px;">
                    <strong style="color: var(--midnight);">{{ $c->nama_kelas }}</strong>
                    <span class="tabular" style="font-size: 12px; font-weight: 700; color: var(--brand);">{{ $terisi }}/{{ $c->kuota_maks }}</span>
                </div>
                <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 2px;">{{ $c->nama_tentor }} · {{ $c->jadwal_sesi }}</div>
                <div class="progress-bg">
                    <div class="progress-fill {{ $barClass }}" style="width: {{ $persen }}%;"></div>
                </div>
            </div>
        @empty
            <div class="empty-state">Belum ada kelas belajar.</div>
        @endforelse
    </div>
</div>
@endsection
