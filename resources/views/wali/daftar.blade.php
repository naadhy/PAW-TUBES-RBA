@extends('layouts.app')

@section('content')
<div class="page-header">
    <div><h1 class="page-title">Formulir Pendaftaran Program</h1><p class="page-sub">Pilih anak dan program belajar yang diinginkan di Rumah Belajar Anakku.</p></div>
    <a href="{{ route('wali.dashboard') }}" class="btn btn-outline">&larr; Kembali</a>
</div>

<div class="card" style="max-width: 600px;">
    <form method="POST" action="{{ route('wali.daftar.store') }}">
        @csrf
        <div class="form-group">
            <label>Pilih Nama Anak *</label>
            <select name="student_id" required>@foreach($students as $s)<option value="{{ $s->id }}">{{ $s->nama_siswa }} ({{ $s->jenjang }})</option>@endforeach</select>
        </div>
        <div class="form-group">
            <label>Pilih Program & Tarif *</label>
            <select name="program_id" required>@foreach($programs as $p)<option value="{{ $p->id }}">{{ $p->nama_program }} — Rp {{ number_format($p->tarif, 0, ',', '.') }} / {{ str_replace('per_', '', $p->satuan_tarif) }}</option>@endforeach</select>
        </div>
        <div class="form-group">
            <label>Catatan / Preferensi Jadwal</label>
            <textarea name="catatan_wali" rows="3" placeholder="Contoh: Mohon sesi sore hari Senin & Kamis"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Kirim Pendaftaran Program</button>
    </form>
</div>
@endsection
