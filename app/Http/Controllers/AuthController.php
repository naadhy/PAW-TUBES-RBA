<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function beranda()
    {
        $programs = Program::where('status_aktif', true)->with('studyClasses')->get();
        return view('beranda', compact('programs'));
    }

    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return $this->redirectByRole(Auth::user()->role);
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('beranda')->with('success', 'Anda telah keluar dari sistem.');
    }

    private function redirectByRole(string $role)
    {
        return match ($role) {
            'pemilik' => redirect()->route('pemilik.dashboard'),
            'staf'    => redirect()->route('staf.verifikasi'),
            'wali'    => redirect()->route('wali.dashboard'),
            default   => redirect()->route('beranda'),
        };
    }
}
