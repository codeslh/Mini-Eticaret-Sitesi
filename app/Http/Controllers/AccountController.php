<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SiteUserModel;
use App\Models\ReturnOrderModel;
use App\Models\OrderModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class AccountController extends Controller
{
    public function getAccount(){

        $userinfo = SiteUserModel::where('user_id', auth()->id())->first();
        $returns = ReturnOrderModel::where('user_id', Auth::id())->with(['returnToBasket.basketsToOrder','RetOrderToState','RetOrderToReturn'])->latest()->take(2)->get();
        $orders = OrderModel::where('user_id', Auth::id())->with(['baskets', 'stateToOrder'])->latest()->take(2)->get();

        return view('marketshop.pages.account', compact('userinfo', 'returns', 'orders'));
    }

    public function userProfileUpdate(Request $request)
    {
        $request->validate([
            "user_phone" => "nullable|string|max:20",
            "user_mail"  => "nullable|email|max:100",
        ], [
            "user_mail.email"    => "Lütfen geçerli bir e-posta adresi giriniz.",
            "user_phone.max"     => "Telefon numarası en fazla 20 karakter olabilir.",
            "user_mail.max"      => "E-posta adresi en fazla 100 karakter olabilir.",
        ]);

        $existData = SiteUserModel::where('user_id', auth()->id())->first();

        if (!$existData) {
            return back()->with('error', 'Kullanıcı profili bulunamadı.');
        }

        try {
            $existData->update([
                "user_phone" => $request->filled('user_phone') ? $request->input('user_phone') : $existData->user_phone,
                "user_mail"  => $request->filled('user_mail')  ? $request->input('user_mail')  : $existData->user_mail,
            ]);

            return back()->with('success', 'Güncelleme başarıyla tamamlandı.');

        } catch (\Exception $e) {
            return back()->with('error', 'Güncelleme sırasında bir hata oluştu.');
        }
    }

    public function passwordUpdate(Request $request)
    {
        $request->validate([
            "password_old"   => "required|min:8|max:24",
            "password_new_1" => "required|min:8|max:24",
            "password_new_2" => "required|min:8|max:24|same:password_new_1",
        ], [
            "password_old.required"   => "Eski şifre zorunludur.",
            "password_old.min"        => "Eski şifre minimum 8 karakter olmalıdır.",
            "password_new_1.required" => "Yeni şifre zorunludur.",
            "password_new_1.min"      => "Yeni şifre minimum 8 karakter olmalıdır.",
            "password_new_2.required" => "Yeni şifre tekrarı zorunludur.",
            "password_new_2.min"      => "Yeni şifre tekrarı minimum 8 karakter olmalıdır.",
            "password_new_2.same"     => "Yeni şifreler birbiriyle eşleşmiyor.",
            "password_old.max"        => "Eski şifre maksimum 24 karakter olabilir.",
            "password_new_1.max"      => "Yeni şifre maksimum 24 karakter olabilir.",
            "password_new_2.max"      => "Yeni şifre tekrarı maksimum 24 karakter olabilir.",
        
        ]);

        $existData = SiteUserModel::where('user_id', auth()->id())->first();

        if (!$existData) {
            return back()->with('error', 'Kullanıcı verisi bulunamadı.');
        }

        if (!Hash::check($request->input('password_old'), $existData->password)) {
            return back()->with('error', 'Eski şifre hatalı.');
        }

        try {
            $existData->update([
                "password" => Hash::make($request->input('password_new_1')),
            ]);

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->with('success', 'Şifreniz başarıyla güncellendi.');

        } catch (\Exception $e) {
            return back()->with('error', 'Şifre değiştirme işlemi sırasında bir hata oluştu.');
        }
    }

    public function deleteAccount(Request $request){
        $request->validate([
           "user_pass" => "required|min:8|max:24",
        ],
        [
          "required" => "Bu alan zorunludur.",
          "min" => "Şifre en az 8 karakter olmalıdır.",
          "max" => "Şifre en fazla 24 karakter olabilir."
        ]);
        $user = SiteUserModel::where('user_id', auth()->id())->first();
        if (Hash::check($request->input('user_pass'), $user->password)) {
            try {
                $user->delete();

                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->with('success', 'İşlem başarı ile tamamlandı');
            }
            catch (Exception){
                return back()->with('error', 'İşlem sırasında bir hata oluştu.');
            }
        }
        return back()->with('error', 'Şifrenizi yanlış girdiniz.');
    }
}
