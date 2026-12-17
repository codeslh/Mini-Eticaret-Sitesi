<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\SiteUserModel;
use Exception;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class SiteRegisterController extends Controller
{
    public function getRegisterUser(Request $request)
    {
        $request->validate([
            "site_user_name" => "required|max:70|string",
            "site_user_mail" => "required|max:100|email|unique:site_user,user_mail",
            "site_user_pass" => "required|min:8|max:24",
        ], [
            "site_user_name.required" => "İsim alanı zorunludur.",
            "site_user_name.max" => "İsim alanı en fazla 70 karakter olabilir.",
            "site_user_name.string" => "İsim alanı geçerli bir metin olmalıdır.",
            "site_user_mail.required" => "Mail alanı zorunludur.",
            "site_user_mail.max" => "Mail alanı en fazla 100 karakter olabilir.",
            "site_user_mail.email" => "Geçerli bir mail adresi giriniz.",
            "site_user_mail.unique" => "Bu mail adresi zaten kullanılıyor.",
            "site_user_pass.required" => "Şifre alanı zorunludur.",
            "site_user_pass.min" => "Şifre en az 8 karakter olmalıdır.",
            "site_user_pass.max" => "Şifre en fazla 24 karakter olabilir.",
        ]);

        if ($request->input('site_user_pass') != $request->input('pass_confirm')) {
            return redirect()->back()->with('error', 'Şifreler birbiri ile uyuşmuyor');
        }

        try {

            SiteUserModel::create([
                "user_secret_id" => Str::random(16),
                "user_name" => $request->input('site_user_name'),
                "user_mail" => $request->input('site_user_mail'),
                "password" => Hash::make($request->input('site_user_pass')),
            ]);

        } catch (Exception $e) {

            return redirect()->back()->with('error', 'Kayıt sırasında bir hata oluştu.');

        }


        if (Auth::guard('site')->attempt([
            'user_mail' => $request->input('site_user_mail'),
            'password' => $request->input('site_user_pass'),
        ])) {

            $request->session()->regenerate();

            return redirect()->route('home')
                ->with('success', 'Kayıt başarı ile tamamlandı. Giriş yaptınız.');
        }

        return redirect()->back()
            ->with('error', 'Kayıt oldu ancak otomatik giriş yapılamadı.');
    }
}
