<?php

namespace App\Http\Controllers;

use App\Models\User; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; 

class AuthController extends Controller
{
    // --- LOGIN ---
    public function showLogin() {
        return view('login'); // Langsung memanggil resources/views/login.blade.php
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/beranda')->with('pesan', 'Selamat datang kembali!');
        }

        return back()->withErrors(['loginError' => 'Username atau password salah.']);
    }

    // --- REGISTER ---
    public function showRegister() {
        return view('register'); // Langsung memanggil resources/views/register.blade.php
    }

    public function register(Request $request) {
        $request->validate([
            'username' => 'required|unique:users,username',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:5',
        ]);

        // Simpan ke Database SQL
        User::create([
            'username' => $request->username,
            'name'     => $request->username, // Menyamakan 'name' dengan 'username' agar database tidak error
            'email'    => $request->email,
            'password' => Hash::make($request->password), 
        ]);

        return redirect('/login')->with('pesan', 'Pendaftaran berhasil, silakan login!');
    }

    // --- LOGOUT ---
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}