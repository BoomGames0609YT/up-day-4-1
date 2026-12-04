<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller {
    public function showRegister() {
        return view('auth.register');
    }

    public function register(Request $request) {
        $request->validate([
            'login' => 'required|min:6|regex:/^[a-zA-Z0-9]+$/|unique:users',
            'password' => 'required|min:8',
            'fio' => 'required',
            'phone' => 'required',
            'email' => 'required|email',
        ]);

        User::create([
            'login' => $request->login,
            'password' => Hash::make($request->password),
            'fio' => $request->fio,
            'phone' => $request->phone,
            'email' => $request->email,
        ]);

        return redirect()->route('login')->with('success', 'Регистрация успешна');
    }

    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'login' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        return back()->withErrors(['login' => 'Неверный логин или пароль']);
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        return redirect()->route('login');
    }
}