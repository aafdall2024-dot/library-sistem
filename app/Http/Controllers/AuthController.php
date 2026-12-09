<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $request->email)->first();

        // Cek password asli yang terenkripsi di database
        if ($user && Hash::check($request->password, $user->password)) {

            // Cek status aktif (opsional, jika kolom status ada di tabel users)
            if (isset($user->status) && $user->status === 'inactive') {
                return back()->withErrors([
                    'email' => 'Akun Anda berstatus nonaktif. Silakan hubungi Administrator.',
                ])->onlyInput('email');
            }

            Auth::login($user);
            $request->session()->regenerate();

            // Jika Admin (role_id == 1), masuk ke Dashboard Admin
            if ($user->role_id == 1) {
                return redirect()->intended('/dashboard/admin'); 
            }

            // Jika Anggota biasa (role_id != 1), arahkan ke dashboard/beranda anggota
            return redirect()->intended('/dashboard/anggota');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), 
            'role_id' => 2, // Role default untuk anggota biasa
            'status' => 'active',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function authenticate(Request $request)
    {
        // Method alternatif jika form login Anda mengarah ke sini
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if (isset($user->status) && $user->status === 'inactive') {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Akun Anda tidak aktif.',
                ])->onlyInput('email');
            }

            // Arahkan berdasarkan role
            if ($user->role_id == 1) {
                return redirect()->intended('/admin/dashboard');
            } else {
                return redirect()->intended('/dashboard');
            }
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan salah.',
        ])->onlyInput('email');
    }
}