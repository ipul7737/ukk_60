<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    //halog
    public function showLogin()
    {
        return view('auth.login');
    }

    //prolog
    public function login(Request $request)
    {
        $request->validate([
            'nisn' => 'required',
            'password' => 'required',
        ]);

        $credentials = $request->only('nisn', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Selamat datang Admin!');
            }

            if (Auth::user()->role === 'murid') {
                return redirect()->route('murid.dashboard')
                    ->with('success', 'Login berhasil!');
            }

            return redirect('/')->with('success', 'Login berhasil!');
        }

        return back()->with('error', 'NISN atau Password salah!');
    }

    //logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Berhasil logout!');
    }

    //halreg
    public function showRegister()
    {
        return view('auth.register');
    }

//ini buat prolog
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'nisn' => 'required|numeric|unique:users,nisn',
            'password' => 'required|min:5|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'nisn' => $request->nisn,
            'password' => Hash::make($request->password),
            'role' => 'murid', // default register = murid
        ]);

        // lgsg login abis buat akun
        Auth::login($user);

        // dashbord sesuai role
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Registrasi berhasil, selamat datang Admin!');
        }

        return redirect()->route('murid.dashboard')
            ->with('success', 'Registrasi berhasil, selamat datang!');
    }

    //ganti pw
    public function showChangePassword()
    {
        return view('auth.change-password');
    }

    //proses ganti pw
    public function changePassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:5|confirmed'
        ]);

        Auth::user()->update([
            'password' => Hash::make($request->password)
        ]);

        return back()->with('success', 'Password berhasil diubah!');
    }
}
