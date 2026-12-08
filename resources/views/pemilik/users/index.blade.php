@extends('layouts.app')

@section('content')
<div class="page-header">
    <div><h1 class="page-title">Kelola Akun Pengguna</h1><p class="page-sub">Tambah atau hapus akun akses untuk Pemilik, Staf Admin, dan Wali Murid.</p></div>
</div>

<details class="add-panel">
    <summary><span>+ Tambah Akun Pengguna Baru</span><span style="font-size: 12px; color: var(--text-muted); font-weight: 600;">Buka / Tutup</span></summary>
    <div class="add-panel-body">
        <form method="POST" action="{{ route('pemilik.users.store') }}">
            @csrf
            <div class="form-grid">
                <div><label>Nama Lengkap *</label><input type="text" name="name" required></div>
                <div><label>Email Login *</label><input type="email" name="email" required></div>
                <div><label>Password *</label><input type="password" name="password" required minlength="6"></div>
                <div><label>Peran *</label><select name="role" required><option value="wali">Wali Murid</option><option value="staf">Staf Admin</option><option value="pemilik">Pemilik</option></select></div>
                <div><label>No. HP / WA</label><input type="text" name="no_hp"></div>
            </div>
            <button type="submit" class="btn btn-primary" style="margin-top: 14px;">Buat Akun</button>
        </form>
    </div>
</details>

<div class="table-wrap">
    <table>
        <thead><tr><th>Pengguna</th><th>Email</th><th>Peran</th><th>No. HP</th><th>Aksi</th></tr></thead>
        <tbody>
            @foreach($users as $u)
            <tr>
                <td><div class="cell-student"><div class="mini-avatar">{{ strtoupper(substr($u->name, 0, 1)) }}</div><strong style="color: var(--midnight);">{{ $u->name }}</strong></div></td>
                <td>{{ $u->email }}</td>
                <td><span class="badge {{ $u->role === 'pemilik' ? 'badge-menunggu_verifikasi' : ($u->role === 'staf' ? 'badge-belum_lunas' : 'badge-aktif') }}">{{ strtoupper($u->role) }}</span></td>
                <td>{{ $u->no_hp ?? '-' }}</td>
                <td>
                    @if($u->id !== auth()->id())
                        <form method="POST" action="{{ route('pemilik.users.destroy', $u) }}" onsubmit="return confirm('Hapus akun ini?')">@csrf @method('DELETE')<button type="submit" class="btn btn-danger btn-sm">Hapus</button></form>
                    @else
                        <span style="font-size: 12px; color: var(--text-muted); font-weight: 700;">Sedang Login</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
