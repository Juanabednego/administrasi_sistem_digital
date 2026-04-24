<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nik'      => 'required|digits:16',
            'password' => 'required',
        ]);

        if (!Auth::attempt(['nik' => $request->nik, 'password' => $request->password], $request->remember)) {
            return back()->withErrors(['nik' => 'NIK atau password salah.'])->withInput();
        }

        $request->session()->regenerate();

        return redirect()->intended(
            Auth::user()->hasRole('admin') || Auth::user()->hasRole('kepala_desa')
                ? route('admin.dashboard')
                : route('warga.dashboard')
        );
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nik'               => 'required|digits:16|unique:users,nik',
            'nama'              => 'required|string|max:100',
            'email'             => 'nullable|email|unique:users,email',
            'no_hp'             => 'required|string|max:15',
            'tempat_lahir'      => 'required|string|max:50',
            'tanggal_lahir'     => 'required|date',
            'jenis_kelamin'     => 'required|in:L,P',
            'agama'             => 'required|string|max:20',
            'pekerjaan'         => 'required|string|max:50',
            'status_perkawinan' => 'required|in:belum_kawin,kawin,cerai_hidup,cerai_mati',
            'alamat'            => 'required|string',
            'rt'                => 'required|string|max:3',
            'rw'                => 'required|string|max:3',
            'no_kk'             => 'required|digits:16',
            'password'          => ['required', 'confirmed', Password::min(6)],
        ]);

        $user = User::create([
            ...$request->only([
                'nik', 'nama', 'email', 'no_hp', 'tempat_lahir', 'tanggal_lahir',
                'jenis_kelamin', 'agama', 'pekerjaan', 'status_perkawinan',
                'alamat', 'rt', 'rw', 'dusun', 'no_kk',
            ]),
            'password' => Hash::make($request->password),
        ]);

        $user->assignRole('warga');
        Auth::login($user);

        return redirect()->route('warga.dashboard')->with('success', 'Registrasi berhasil!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
