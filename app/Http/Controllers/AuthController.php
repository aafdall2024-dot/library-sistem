<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    private const ROLE_ADMIN = 1;
    private const ROLE_PETUGAS = 2;
    private const ROLE_ANGGOTA = 3;

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'email' => 'Email atau kata sandi yang Anda masukkan salah.',
            ])->onlyInput('email');
        }

        if ($user->status === 'inactive') {
            return back()->withErrors([
                'email' => 'Akun Anda berstatus nonaktif. Silakan hubungi Administrator.',
            ])->onlyInput('email');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        $beranda = match ((int) $user->role_id) {
            self::ROLE_ADMIN   => '/dashboard/admin',
            self::ROLE_PETUGAS => '/dashboard/petugas',
            default            => '/dashboard/anggota',
        };

        return redirect()->intended($beranda);
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Akun (users) dan biodata (anggota) dibuat sekaligus
        $user = DB::transaction(function () use ($request) {
            $user = User::create([
                'name'     => $request->name,
                'email'    => strtolower($request->email),
                'password' => Hash::make($request->password),
                'role_id'  => self::ROLE_ANGGOTA,
                'status'   => 'active',
            ]);

            DB::table('anggota')->insert([
                'user_id'             => $user->id,
                'nomor_kartu_anggota' => $this->generateNomorKartu(),
                'maksimal_peminjaman' => 3,
                'created_at'          => now(),
                'updated_at'          => now(),
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/dashboard/anggota');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    private function generateNomorKartu(): string
    {
        $terbesar = DB::table('anggota')
            ->where('nomor_kartu_anggota', 'like', 'KRT-%')
            ->lockForUpdate()
            ->pluck('nomor_kartu_anggota')
            ->map(fn ($nomor) => preg_match('/(\d+)$/', $nomor, $m) ? (int) $m[1] : 0)
            ->max() ?? 0;

        return 'KRT-' . str_pad($terbesar + 1, 4, '0', STR_PAD_LEFT);
    }
}