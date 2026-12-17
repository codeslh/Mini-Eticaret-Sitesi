<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserModel;
use App\Models\PermGroupModel;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Exception;

class UserController extends Controller
{
    public function getUsers()
    {
        $users  = UserModel::with('rolegr')->get();
        $groups = PermGroupModel::all();

        return view('adminlte.pages.users', compact('users', 'groups'));
    }

    public function addUser(Request $request)
    {
        $request->validate(
            [
                "user_name"  => "required|string|max:70|unique:users,user_name",
                "user_email" => "required|email|max:100|unique:users,user_mail",
                "role_id"    => "required|string",
                "password"   => "nullable|string|min:8|max:24",
            ],
            [
                "user_name.required"  => "Kullanıcı adı boş bırakılamaz.",
                "user_name.max"       => "Kullanıcı adı en fazla 70 karakter olabilir.",
                "user_name.unique"    => "Bu kullanıcı adı zaten alınmış.",
                "user_email.required" => "E-posta boş bırakılamaz.",
                "user_email.email"    => "Geçerli bir e-posta adresi giriniz.",
                "user_email.max"      => "E-posta adresi en fazla 100 karakter olabilir.",
                "user_email.unique"   => "Bu e-posta adresi zaten sistemde kayıtlı.",
                "role_id.required"    => "Lütfen bir yetki rolü seçiniz.",
                "password.min"        => "Şifre en az 8 karakter olmalıdır.",
                "password.max"        => "Şifre en fazla 24 karakter olabilir.",
            ]
        );

        try {
            UserModel::create([
                "user_secret_id" => Str::random(16),
                "user_mail"      => $request->input("user_email"),
                "user_name"      => $request->input("user_name"),
                "password"       => bcrypt($request->input("password", "12345678")),
                "role_id"        => $request->input("role_id"),
            ]);
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Kullanıcı eklenirken bir hata oluştu: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Kullanıcı başarıyla eklendi.');
    }

    public function updateUser(Request $request, $user_secret_id)
    {
        $updatingUser = UserModel::where("user_secret_id", $user_secret_id)->firstOrFail();

        $request->validate(
            [
                "user_name"  => ["required", "string", "max:70", Rule::unique('users', 'user_name')->ignore($updatingUser)],
                "user_email" => ["required", "email", "max:100", Rule::unique('users', 'user_mail')->ignore($updatingUser)],
                "role_id"    => ["required", "string"],
                "password"   => ["nullable", "string", "min:8", "max:23"],
            ],
            [
                "user_name.required"  => "Kullanıcı adı boş bırakılamaz.",
                "user_name.max"       => "Kullanıcı adı en fazla 70 karakter olabilir.",
                "user_name.unique"    => "Bu kullanıcı adı zaten başka bir kullanıcı tarafından kullanılıyor.",
                "user_email.required" => "E-posta adresi boş bırakılamaz.",
                "user_email.max"      => "E-posta adresi en fazla 100 karakter olabilir.",
                "user_email.email"    => "Geçerli bir e-posta adresi giriniz.",
                "user_email.unique"   => "Bu e-posta adresi zaten kullanımda.",
                "role_id.required"    => "Lütfen bir yetki rolü seçiniz.",
                "password.min"        => "Şifre en az 8 karakter olmalıdır.",
                "password.max"        => "Şifre en fazla 24 karakter olabilir.",
            ]
        );

        try {
            $data = [
                'user_mail' => $request->input('user_email'),
                'user_name' => $request->input('user_name'),
                'role_id'   => $request->input('role_id'),
            ];

            if ($request->filled('password')) {
                $data['password'] = bcrypt($request->input("password"));
            }

            $updatingUser->update($data);
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Kullanıcı güncellenirken bir hata oluştu.');
        }

        return redirect()->back()->with('success', 'Kullanıcı başarıyla güncellendi.');
    }

    public function deleteUser($user_secret_id)
    {
        try {
            $deletingUser = UserModel::where('user_secret_id', $user_secret_id)->first();
            if (!$deletingUser) {
                return redirect()->back()->with('error', 'Kullanıcı bulunamadı.');
            }
            $deletingUser->delete();
        } catch (Exception) {
            return redirect()->back()->with('error', 'Kullanıcı silinirken bir hata oluştu.');
        }

        return redirect()->back()->with('success', 'Kullanıcı başarıyla silindi.');
    }

    public function bulkDeleteUsers(Request $request)
    {
        $request->validate([
            'user_secret_ids' => 'required|array|min:1',
        ]);

        try {
            UserModel::whereIn('user_secret_id', $request->input('user_secret_ids'))->delete();
        } catch (Exception) {
            return redirect()->back()->with('error', 'Seçilen kullanıcılar silinirken bir hata oluştu.');
        }

        return redirect()->back()->with('success', 'Seçilen kullanıcılar başarıyla silindi.');
    }
}