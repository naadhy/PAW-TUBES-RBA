@extends('layouts.app')

@section('content')
<div class="page-header">
    <div><h1 class="page-title">Data Master Kelas & Kuota</h1><p class="page-sub">Kelola rombongan kelas, tentor pengampu, jadwal sesi, dan sisa kuota kursi.</p></div>
</div>

<details class="add-panel">
    <summary><span>+ Tambah Kelas Belajar Baru</span><span style="font-size: 12px; color: var(--text-muted); font-weight: 600;">Buka / Tutup</span></summary>
    <div class="add-panel-body">
        <form method="POST" action="{{ route('pemilik.classes.store') }}">
            @csrf
            <div class="form-grid">
                <div><label>Program Induk *</label><select name="program_id" required>@foreach($programs as $p)<option value="{{ $p->id }}">{{ $p->nama_program }}</option>@endforeach</select></div>
                <div><label>Nama Kelas *</label><input type="text" name="nama_kelas" required></div>
                <div><label>Nama Tentor *</label><input type="text" name="nama_tentor" required></div>
                <div><label>Jadwal Sesi *</label><select name="jadwal_sesi" required><option value="Pagi (09.30-12.00)">Pagi (09.30-12.00)</option><option value="Sore Sesi 1 (16.30-18.00)" selected>Sore Sesi 1 (16.30-18.00)</option><option value="Malam Sesi 2 (18.30-20.00)">Malam Sesi 2 (18.30-20.00)</option><option value="Fleksibel">Fleksibel</option></select></div>
                <div><label>Hari *</label><input type="text" name="hari" value="Senin & Kamis" required></div>
                <div><label>Kuota Maksimal *</label><input type="number" name="kuota_maks" value="5" min="1" max="50" required></div>
            </div>
            <button type="submit" class="btn btn-primary" style="margin-top: 14px;">Simpan Kelas</button>
        </form>
    </div>
</details>

<div class="table-wrap">
    <table>
        <thead><tr><th>Nama Kelas</th><th>Program</th><th>Tentor</th><th>Jadwal & Hari</th><th>Sisa Kuota</th><th>Aksi</th></tr></thead>
        <tbody>
            @foreach($classes as $c)
            <tr>
                <td style="font-weight: 700; color: var(--midnight);">{{ $c->nama_kelas }}</td>
                <td>{{ $c->program->nama_program ?? '-' }}</td>
                <td>{{ $c->nama_tentor }}</td>
                <td><div style="font-weight: 600;">{{ $c->jadwal_sesi }}</div><div style="font-size: 11.5px; color: var(--text-muted);">{{ $c->hari }}</div></td>
                <td><span class="badge {{ $c->sisa_kuota == 0 ? 'badge-menunggak' : 'badge-aktif' }}">{{ $c->sisa_kuota }} / {{ $c->kuota_maks }} Kursi</span></td>
                <td><form method="POST" action="{{ route('pemilik.classes.destroy', $c) }}" onsubmit="return confirm('Hapus kelas ini?')">@csrf @method('DELETE')<button type="submit" class="btn btn-danger btn-sm">Hapus</button></form></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
