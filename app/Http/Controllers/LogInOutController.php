<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserModel;
use Illuminate\Support\Facades\Hash;

class LogInOutController extends Controller
{
    public function LoginFunction(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:100',
            'password' => 'required|min:8|max:24',
        ], [
            'email.max' => 'E-posta adresi en fazla 100 karakter olabilir.',
            'password.min' => 'Şifre en az 8 karakter olmalıdır.',
            'password.max' => 'Şifre en fazla 24 karakter olabilir.',
        ]);

        if (Auth::guard('web')->attempt(['user_mail' => $request->email, 'password' => $request->password])) {

            $request->session()->regenerate();
            return redirect()->route('admin.dashboard')->with('success', 'Hoş geldiniz!');
        }

        return back()->with('error', 'Mail adresi veya şifre yanlış.');
    }

    public function LogoutFunction(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Başarı ile çıkış yaptınız.');
    }

    public function getLoginData()
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('adminlte.pages.login');
    }
}
