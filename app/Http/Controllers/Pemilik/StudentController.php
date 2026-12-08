<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with('wali');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nama_siswa', 'like', "%{$s}%")
                  ->orWhere('nis', 'like', "%{$s}%")
                  ->orWhere('nama_ortu', 'like', "%{$s}%");
            });
        }

        if ($request->filled('jenjang')) {
            $query->where('jenjang', $request->jenjang);
        }

        $students = $query->latest()->get();
        $walis = User::where('role', 'wali')->orderBy('name')->get();

        return view('pemilik.students.index', compact('students', 'walis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'             => 'nullable|exists:users,id',
            'nama_siswa'          => 'required|string|max:255',
            'jenjang'             => 'required|in:Bimba,SD,SMP,SMA',
            'asal_sekolah'        => 'nullable|string|max:255',
            'nama_ortu'           => 'required|string|max:255',
            'no_wa_ortu'          => 'required|string|max:20',
            'tanggal_gajian_ortu' => 'required|in:25,28,1,5',
            'alamat'              => 'nullable|string',
        ], [
            'nama_siswa.required' => 'Nama siswa wajib diisi.',
            'nama_ortu.required'  => 'Nama orang tua wajib diisi.',
            'no_wa_ortu.required' => 'Nomor WhatsApp orang tua wajib diisi.',
        ]);

        $urutan = Student::count() + 1;
        $validated['nis'] = 'RBA-' . date('Y') . '-' . str_pad($urutan, 3, '0', STR_PAD_LEFT);
        $validated['status_aktif'] = true;

        Student::create($validated);

        return back()->with('success', 'Data siswa baru berhasil ditambahkan.');
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'user_id'             => 'nullable|exists:users,id',
            'nama_siswa'          => 'required|string|max:255',
            'jenjang'             => 'required|in:Bimba,SD,SMP,SMA',
            'asal_sekolah'        => 'nullable|string|max:255',
            'nama_ortu'           => 'required|string|max:255',
            'no_wa_ortu'          => 'required|string|max:20',
            'tanggal_gajian_ortu' => 'required|in:25,28,1,5',
            'alamat'              => 'nullable|string',
            'status_aktif'        => 'required|boolean',
        ]);

        $student->update($validated);

        return back()->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        if ($student->billings()->exists()) {
            return back()->with('error', 'Siswa tidak dapat dihapus karena sudah memiliki riwayat tagihan.');
        }
        $student->delete();
        return back()->with('success', 'Data siswa berhasil dihapus.');
    }
}
