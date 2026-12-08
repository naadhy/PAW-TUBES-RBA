<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\StudyClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EnrollmentController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::with(['student', 'program', 'studyClass'])->latest()->get();
        $classes = StudyClass::with('program')->where('sisa_kuota', '>', 0)->get();

        return view('pemilik.enrollments.index', compact('enrollments', 'classes'));
    }

    public function assignClass(Request $request, Enrollment $enrollment)
    {
        $request->validate([
            'study_class_id' => 'required|exists:study_classes,id',
        ], [
            'study_class_id.required' => 'Silakan pilih kelas tujuan.',
        ]);

        $targetClass = StudyClass::findOrFail($request->study_class_id);

        if ($targetClass->sisa_kuota <= 0) {
            return back()->with('error', 'Kuota kelas tujuan sudah penuh!');
        }

        DB::transaction(function () use ($enrollment, $targetClass) {
            if ($enrollment->study_class_id && $enrollment->study_class_id !== $targetClass->id) {
                $oldClass = StudyClass::find($enrollment->study_class_id);
                if ($oldClass) {
                    $oldClass->increment('sisa_kuota');
                }
            }

            if ($enrollment->study_class_id !== $targetClass->id) {
                $targetClass->decrement('sisa_kuota');
            }

            $enrollment->update([
                'study_class_id' => $targetClass->id,
                'status'         => 'aktif',
            ]);
        });

        return back()->with('success', "Siswa {$enrollment->student->nama_siswa} berhasil ditempatkan di kelas {$targetClass->nama_kelas}.");
    }
}
