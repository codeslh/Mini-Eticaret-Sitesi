<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiteLogInOutController extends Controller
{
    public function getLogin(Request $request)
    {
        $request->validate([
            'site_user_email' => 'required|email|max:100',
            'site_user_pass' => 'required|min:8|max:24',
        ],
        [
            'site_user_email.required' => 'Mail alanı zorunludur.',
            'site_user_email.email' => 'Geçerli bir mail adresi giriniz.',
            'site_user_email.max' => 'Mail alanı en fazla 100 karakter olabilir.',
            'site_user_pass.required' => 'Şifre alanı zorunludur.',
            'site_user_pass.min' => 'Şifre en az 8 karakter olmalıdır.',
            'site_user_pass.max' => 'Şifre en fazla 24 karakter olabilir.',
        ]);

        if (Auth::guard('site')->attempt([
            'user_mail' => $request->site_user_email,
            'password' => $request->site_user_pass,
        ])) {

            $request->session()->regenerate();

            return redirect()->route('home')
                ->with('success', 'Başarıyla giriş yaptınız.');
        }
        return redirect()->route('login.user')
            ->with('error', 'Mail adresi veya şifre yanlış.');
    }

    public function getLogout(Request $request)
    {
        Auth::guard('site')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Başarıyla çıkış yaptınız.');
    }
}
