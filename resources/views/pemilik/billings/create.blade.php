@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Buat Tagihan SPP Bulanan</h1>
        <p class="page-sub">Tarif terhitung otomatis sesuai program dan sistem mencegah tagihan ganda di bulan yang sama.</p>
    </div>
    <a href="{{ route('pemilik.billings.index') }}" class="btn btn-outline">&larr; Kembali</a>
</div>

<div class="card" style="max-width: 660px;">
    <form method="POST" action="{{ route('pemilik.billings.store') }}">
        @csrf
        <div class="form-group">
            <label>Pilih Siswa Aktif *</label>
            <select name="student_id" required>
                <option value="">-- Pilih Siswa --</option>
                @foreach($students as $s)
                    <option value="{{ $s->id }}" {{ old('student_id') == $s->id ? 'selected' : '' }}>
                        {{ $s->nis }} — {{ $s->nama_siswa }} ({{ $s->jenjang }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Pilih Program Belajar *</label>
            <select id="program_select" name="program_id" required>
                <option value="" data-tarif="0">-- Pilih Program & Tarif --</option>
                @foreach($programs as $p)
                    <option value="{{ $p->id }}" data-tarif="{{ $p->tarif }}" {{ old('program_id') == $p->id ? 'selected' : '' }}>
                        {{ $p->nama_program }} — Rp {{ number_format($p->tarif, 0, ',', '.') }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Periode Bulan Tagihan *</label>
            <input type="month" name="periode_bulan" value="{{ old('periode_bulan', now()->format('Y-m')) }}" required>
        </div>

        <div class="grid-2" style="margin-bottom: 0;">
            <div class="form-group">
                <label>Biaya Modul Tambahan (Rp)</label>
                <input type="number" id="biaya_modul" name="biaya_modul" value="{{ old('biaya_modul', 0) }}" min="0">
            </div>
            <div class="form-group">
                <label>Potongan / Diskon (Rp)</label>
                <input type="number" id="diskon" name="diskon" value="{{ old('diskon', 0) }}" min="0">
            </div>
        </div>

        <div style="background: linear-gradient(120deg, #EFEBFF 0%, #E6FAF2 100%); border: 1px solid var(--brand-border); padding: 18px 22px; border-radius: 16px; margin-bottom: 18px; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <div style="font-size: 11.5px; font-weight: 800; color: var(--brand); text-transform: uppercase;">Perhitungan Otomatis</div>
                <div style="font-size: 13px; color: var(--text-body);">Tarif Program + Modul - Diskon</div>
            </div>
            <strong id="preview_total" class="tabular" style="font-size: 24px; color: var(--brand);">Rp 0</strong>
        </div>

        <div class="form-group">
            <label>Catatan Tagihan (Opsional)</label>
            <textarea name="catatan" rows="2" placeholder="Contoh: Termasuk modul Matematika">{{ old('catatan') }}</textarea>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 10px;">
            <a href="{{ route('pemilik.billings.index') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan & Terbitkan Tagihan</button>
        </div>
    </form>
</div>

<script>
    const prog = document.getElementById('program_select');
    const modul = document.getElementById('biaya_modul');
    const diskon = document.getElementById('diskon');
    const out = document.getElementById('preview_total');
    function updateTotal() {
        const tarif = parseInt(prog.options[prog.selectedIndex]?.getAttribute('data-tarif')) || 0;
        const m = parseInt(modul.value) || 0;
        const d = parseInt(diskon.value) || 0;
        out.textContent = 'Rp ' + Math.max(0, (tarif + m) - d).toLocaleString('id-ID');
    }
    prog.addEventListener('change', updateTotal);
    modul.addEventListener('input', updateTotal);
    diskon.addEventListener('input', updateTotal);
    updateTotal();
</script>
@endsection
