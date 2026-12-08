@extends('layouts.app')

@section('content')
<div class="page-header">
    <div><h1 class="page-title">Data Master Program & Tarif</h1><p class="page-sub">Kelola katalog layanan yang tampil di Beranda Publik dan sistem penagihan.</p></div>
</div>

<details class="add-panel">
    <summary><span>+ Tambah Program Belajar Baru</span><span style="font-size: 12px; color: var(--text-muted); font-weight: 600;">Buka / Tutup</span></summary>
    <div class="add-panel-body">
        <form method="POST" action="{{ route('pemilik.programs.store') }}">
            @csrf
            <div class="form-grid">
                <div><label>Nama Program *</label><input type="text" name="nama_program" required></div>
                <div><label>Jenis Program *</label><select name="jenis_program" required><option value="Reguler">Reguler</option><option value="Private">Private</option><option value="Private Online">Private Online</option><option value="Home Visit">Home Visit</option><option value="Bimba">Bimba</option></select></div>
                <div><label>Tarif (Rp) *</label><input type="number" name="tarif" required min="0"></div>
                <div><label>Satuan Tarif *</label><select name="satuan_tarif" required><option value="per_bulan">Per Bulan</option><option value="per_pertemuan">Per Pertemuan</option></select></div>
                <div><label>Deskripsi</label><input type="text" name="deskripsi"></div>
            </div>
            <button type="submit" class="btn btn-primary" style="margin-top: 14px;">Simpan Program</button>
        </form>
    </div>
</details>

<div class="table-wrap">
    <table>
        <thead><tr><th>Nama Program</th><th>Jenis</th><th>Tarif Resmi</th><th>Deskripsi</th><th>Aksi</th></tr></thead>
        <tbody>
            @foreach($programs as $p)
            <tr>
                <td style="font-weight: 700; color: var(--midnight);">{{ $p->nama_program }}</td>
                <td><span class="badge badge-menunggu_verifikasi">{{ $p->jenis_program }}</span></td>
                <td class="tabular"><strong style="color: var(--brand);">Rp {{ number_format($p->tarif, 0, ',', '.') }}</strong> <span style="font-size: 12px; color: var(--text-muted);">/{{ str_replace('per_', '', $p->satuan_tarif) }}</span></td>
                <td style="max-width: 340px;">{{ $p->deskripsi ?? '-' }}</td>
                <td><form method="POST" action="{{ route('pemilik.programs.destroy', $p) }}" onsubmit="return confirm('Hapus program ini?')">@csrf @method('DELETE')<button type="submit" class="btn btn-danger btn-sm">Hapus</button></form></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
