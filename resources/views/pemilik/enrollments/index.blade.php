@extends('layouts.app')

@section('content')
<div class="page-header">
    <div><h1 class="page-title">Penempatan Siswa ke Kelas</h1><p class="page-sub">Tempatkan siswa ke kelas yang tersedia — kuota kursi otomatis terpotong saat disimpan.</p></div>
</div>

<div class="table-wrap">
    <table>
        <thead><tr><th>Kode Daftar</th><th>Siswa</th><th>Program</th><th>Kelas Saat Ini</th><th>Status</th><th>Atur Kelas</th></tr></thead>
        <tbody>
            @foreach($enrollments as $e)
            <tr>
                <td><span class="code-chip">{{ $e->kode_pendaftaran }}</span></td>
                <td><div style="font-weight: 700; color: var(--midnight);">{{ $e->student->nama_siswa ?? '-' }}</div><div style="font-size: 11.5px; color: var(--text-muted);">{{ $e->student->jenjang ?? '-' }} · {{ $e->catatan_wali ?? '-' }}</div></td>
                <td>{{ $e->program->nama_program ?? '-' }}</td>
                <td style="font-weight: 700;">{{ $e->studyClass->nama_kelas ?? 'Belum Ditempatkan' }}</td>
                <td><span class="badge badge-{{ $e->status }}">{{ str_replace('_', ' ', $e->status) }}</span></td>
                <td>
                    <form method="POST" action="{{ route('pemilik.enrollments.assign', $e) }}" style="display: flex; gap: 6px; align-items: center;">
                        @csrf
                        <select name="study_class_id" style="min-width: 195px; padding: 7px 10px; font-size: 12.5px;" required>
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($classes as $c)
                                <option value="{{ $c->id }}" {{ $e->study_class_id == $c->id ? 'selected' : '' }}>{{ $c->nama_kelas }} (Sisa: {{ $c->sisa_kuota }})</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
