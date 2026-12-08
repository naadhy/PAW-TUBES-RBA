@extends('layouts.app')

@section('content')
<div class="welcome-banner">
    <div>
        <div style="font-size: 12px; font-weight: 800; color: var(--brand); text-transform: uppercase;">Portal Wali Murid</div>
        <h1 class="page-title" style="margin-top: 2px;">Halo, {{ auth()->user()->name }} 👋</h1>
        <p class="page-sub" style="color: var(--text-body);">Pantau hasil penempatan kelas dan tagihan SPP khusus anak Anda.</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('wali.daftar') }}" class="btn btn-primary">+ Daftar Program Baru</a>
        <a href="{{ route('wali.tagihan') }}" class="btn btn-navy">Unggah Bukti Bayar</a>
    </div>
</div>

<h3 class="card-title" style="margin-bottom: 14px;">Data Anak & Jadwal Kelas Aktif</h3>
<div class="grid-3">
    @forelse($students as $s)
    <div class="card card-hover">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <span class="badge badge-aktif">{{ $s->jenjang }}</span>
            <span class="code-chip">{{ $s->nis }}</span>
        </div>
        <h4 style="font-size: 18px; font-weight: 800; color: var(--midnight); margin: 12px 0 3px;">{{ $s->nama_siswa }}</h4>
        <p style="font-size: 12.5px; color: var(--text-muted); margin-bottom: 14px;">Sekolah: {{ $s->asal_sekolah ?? 'Program Bimba' }}</p>

        <div style="border-top: 1px solid var(--border); padding-top: 12px;">
            <div style="font-size: 11px; font-weight: 800; text-transform: uppercase; color: var(--text-muted); margin-bottom: 8px;">Kelas Terdaftar</div>
            @forelse($s->enrollments as $enr)
                <div style="background: #FAF9FF; border: 1px solid var(--border); padding: 11px 13px; border-radius: 12px; margin-bottom: 8px;">
                    <div style="font-size: 13px; font-weight: 800; color: var(--brand);">{{ $enr->program->nama_program ?? '-' }}</div>
                    <div style="font-size: 13px; font-weight: 700; color: var(--midnight); margin-top: 2px;">{{ $enr->studyClass->nama_kelas ?? 'Menunggu Penempatan Pemilik' }}</div>
                    @if($enr->studyClass)
                        <div style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">{{ $enr->studyClass->hari }} · {{ $enr->studyClass->jadwal_sesi }} ({{ $enr->studyClass->nama_tentor }})</div>
                    @endif
                </div>
            @empty
                <p style="font-size: 12.5px; color: var(--text-muted);">Belum mendaftar program belajar.</p>
            @endforelse
        </div>
    </div>
    @empty
    <div class="card">Belum ada data anak yang tertaut ke akun Anda.</div>
    @endforelse
</div>

<h3 class="card-title" style="margin-bottom: 14px;">Ringkasan Tagihan SPP Anak</h3>
<div class="table-wrap">
    <table>
        <thead><tr><th>Kode</th><th>Nama Anak</th><th>Program</th><th>Periode</th><th>Total Tagihan</th><th>Status</th></tr></thead>
        <tbody>
            @forelse($billings as $b)
            <tr>
                <td><span class="code-chip">{{ $b->kode_tagihan }}</span></td>
                <td style="font-weight: 700; color: var(--midnight);">{{ $b->student->nama_siswa ?? '-' }}</td>
                <td>{{ $b->program->nama_program ?? '-' }}</td>
                <td>{{ $b->periode_bulan }}</td>
                <td class="tabular" style="font-weight: 800;">Rp {{ number_format($b->total_bayar, 0, ',', '.') }}</td>
                <td><span class="badge badge-{{ $b->status }}">{{ str_replace('_', ' ', $b->status) }}</span></td>
            </tr>
            @empty
            <tr><td colspan="6" class="empty-state">Belum ada tagihan SPP.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
