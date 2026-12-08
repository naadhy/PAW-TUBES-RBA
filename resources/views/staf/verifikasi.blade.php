@extends('layouts.app')

@section('content')
<div class="welcome-banner">
    <div>
        <div style="font-size: 12px; font-weight: 800; color: var(--brand); text-transform: uppercase;">Portal Staf Administrasi</div>
        <h1 class="page-title" style="margin-top: 2px;">Verifikasi Pembayaran SPP ✓</h1>
        <p class="page-sub" style="color: var(--text-body);">Periksa foto bukti transfer dari Wali Murid, lalu Terima (Lunas) atau Tolak.</p>
    </div>
</div>

<form method="GET" action="{{ route('staf.verifikasi') }}" class="card" style="margin-bottom: 20px; display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
    <select name="status" style="max-width: 280px;">
        <option value="">Semua Status Tagihan</option>
        <option value="menunggu_verifikasi" {{ request('status') == 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
        <option value="belum_lunas" {{ request('status') == 'belum_lunas' ? 'selected' : '' }}>Belum Lunas</option>
        <option value="lunas" {{ request('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
        <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
    </select>
    <button type="submit" class="btn btn-navy">Filter</button>
    <a href="{{ route('staf.verifikasi') }}" class="btn btn-outline">Reset</a>
</form>

<div class="table-wrap">
    <table>
        <thead><tr><th>Kode</th><th>Siswa & Program</th><th>Periode</th><th>Total</th><th>Bukti Transfer</th><th>Status</th><th>Aksi Verifikasi</th></tr></thead>
        <tbody>
            @forelse($billings as $b)
            <tr>
                <td><span class="code-chip">{{ $b->kode_tagihan }}</span></td>
                <td><div style="font-weight: 700; color: var(--midnight);">{{ $b->student->nama_siswa ?? '-' }}</div><div style="font-size: 11.5px; color: var(--text-muted);">{{ $b->program->nama_program ?? '-' }}</div></td>
                <td>{{ $b->periode_bulan }}</td>
                <td class="tabular" style="font-weight: 800;">Rp {{ number_format($b->total_bayar, 0, ',', '.') }}</td>
                <td>
                    @if($b->bukti_transfer)
                        <a href="{{ asset('storage/' . $b->bukti_transfer) }}" target="_blank" class="btn btn-soft btn-sm">Lihat Foto Bukti</a>
                    @else
                        <span style="font-size: 12px; color: var(--text-muted);">Belum diunggah</span>
                    @endif
                </td>
                <td><span class="badge badge-{{ $b->status }}">{{ str_replace('_', ' ', $b->status) }}</span></td>
                <td>
                    @if($b->status !== 'lunas')
                        <form method="POST" action="{{ route('staf.verifikasi.proses', $b) }}" style="display: flex; gap: 6px; flex-wrap: wrap; align-items: center;">
                            @csrf
                            <input type="text" name="catatan" placeholder="Catatan staf..." style="width: 145px; padding: 6px 10px; font-size: 12px;">
                            <button type="submit" name="aksi" value="terima" class="btn btn-success btn-sm">Terima</button>
                            <button type="submit" name="aksi" value="tolak" class="btn btn-danger btn-sm">Tolak</button>
                        </form>
                    @else
                        <span style="font-size: 12px; font-weight: 700; color: var(--mint-ink);">Lunas ({{ $b->tanggal_bayar?->format('d/m/Y') }})</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="empty-state">Tidak ada tagihan pada filter ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
