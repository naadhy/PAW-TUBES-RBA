@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Laporan Keuangan & Tunggakan</h1>
        <p class="page-sub">Filter berdasarkan periode lalu unduh laporan dalam format CSV atau PDF.</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('pemilik.reports.csv', request()->query()) }}" class="btn btn-success">Export CSV</a>
        <a href="{{ route('pemilik.reports.pdf', request()->query()) }}" class="btn btn-danger">Export PDF</a>
    </div>
</div>

<form method="GET" action="{{ route('pemilik.reports.index') }}" class="card" style="margin-bottom: 20px;">
    <div class="form-grid">
        <div><label>Tanggal Mulai</label><input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}"></div>
        <div><label>Tanggal Selesai</label><input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}"></div>
        <div>
            <label>Status Pembayaran</label>
            <select name="status">
                <option value="">Semua Status</option>
                <option value="lunas" {{ request('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                <option value="belum_lunas" {{ request('status') == 'belum_lunas' ? 'selected' : '' }}>Belum Lunas</option>
                <option value="menunggak" {{ request('status') == 'menunggak' ? 'selected' : '' }}>Menunggak</option>
            </select>
        </div>
        <div style="display: flex; align-items: flex-end; gap: 8px;">
            <button type="submit" class="btn btn-navy" style="flex: 1;">Tampilkan</button>
            <a href="{{ route('pemilik.reports.index') }}" class="btn btn-outline">Reset</a>
        </div>
    </div>
</form>

<div class="grid-3">
    <div class="kpi-card">
        <div class="kpi-label">Total Tagihan Terbit</div>
        <div class="kpi-value">Rp {{ number_format($totalSemua, 0, ',', '.') }}</div>
        <div class="kpi-meta">{{ $billings->count() }} transaksi</div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Total Pemasukan (Lunas)</div>
        <div class="kpi-value text-green">Rp {{ number_format($totalLunas, 0, ',', '.') }}</div>
        <div class="kpi-meta">Terverifikasi masuk</div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Total Piutang / Tunggakan</div>
        <div class="kpi-value text-red">Rp {{ number_format($totalBelumLunas, 0, ',', '.') }}</div>
        <div class="kpi-meta">Menunggu pelunasan</div>
    </div>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Tanggal Terbit</th>
                <th>Nama Siswa</th>
                <th>Program</th>
                <th>Periode</th>
                <th>Total Bayar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($billings as $r)
            <tr>
                <td><span class="code-chip">{{ $r->kode_tagihan }}</span></td>
                <td>{{ $r->tanggal_terbit?->format('d M Y') }}</td>
                <td style="font-weight: 700; color: var(--midnight);">{{ $r->student->nama_siswa ?? '-' }}</td>
                <td>{{ $r->program->nama_program ?? '-' }}</td>
                <td>{{ $r->periode_bulan }}</td>
                <td class="tabular" style="font-weight: 800;">Rp {{ number_format($r->total_bayar, 0, ',', '.') }}</td>
                <td><span class="badge badge-{{ $r->status }}">{{ str_replace('_', ' ', $r->status) }}</span></td>
            </tr>
            @empty
            <tr><td colspan="7" class="empty-state">Tidak ada data pada rentang tanggal ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
