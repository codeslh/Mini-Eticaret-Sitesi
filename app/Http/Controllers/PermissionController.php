<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PermGroupModel;
use App\Models\PermsModel;
use App\Models\PageAuthModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Exception;

class PermissionController extends Controller
{
    public function PermissionsGetData()
    {
        $groups = PermGroupModel::with('permissions')->get();
        $data   = PermsModel::all();

        return view('adminlte.pages.permissions', compact('data', 'groups'));
    }


    public function addGroup(Request $request)
    {
        $request->validate(
            [
                "group_name" => "required|string|unique:permission_groups,group_name|max:50",
            ],
            [
                "group_name.max"      => "Grup adı en fazla 50 karakter olabilir.",
                "group_name.required" => "Grup adı zorunludur.",
                "group_name.string"   => "Grup adı metin olmalıdır.",
                "group_name.unique"   => "Bu grup adı zaten sistemde mevcut.",
            ]
        );

        try {
            PermGroupModel::create([
                "group_name"      => $request->input('group_name'),
                "group_secret_id" => Str::random(16),
            ]);
        } catch (Exception) {
            return redirect()->back()->with('error', 'Grup eklenirken bir hata oluştu.');
        }

        return redirect()->back()->with('success', 'Grup başarıyla eklendi.');
    }


    public function updateGroup(Request $request, $group_secret_id)
    {
        $group = PermGroupModel::where('group_secret_id', $group_secret_id)->firstOrFail();

        $request->validate(
            [
                "group_name" => ["required", "string", "max:50", Rule::unique('permission_groups', 'group_name')->ignore($group->id),],
            ],
            [
                "group_name.required" => "Grup adı zorunludur.",
                "group_name.string"   => "Grup adı metin olmalıdır.",
                "group_name.unique"   => "Bu grup adı zaten sistemde mevcut.",
                "group_name.max"      => "Grup adı en fazla 50 karakter olabilir.",
            ]
        );

        try {
            $group->update([
                "group_name" => $request->input('group_name'),
            ]);
        } catch (Exception) {
            return redirect()->back()->with('error', 'Grup güncellenirken bir hata oluştu.');
        }

        return redirect()->back()->with('success', 'Grup başarıyla güncellendi.');
    }


    public function deleteGroup($group_secret_id)
    {
        try {
            $group = PermGroupModel::where('group_secret_id', $group_secret_id)->first();
            if (empty($group)) {
                return redirect()->back()->with('error', 'Grup bulunamadı.');
            }

            DB::table('group_permissions')->where('group_secret_id', $group_secret_id)->delete();
            $group->delete();
        } catch (Exception) {
            return redirect()->back()->with('error', 'Grup silinirken bir hata oluştu.');
        }

        return redirect()->back()->with('success', 'Grup başarıyla silindi.');
    }


    public function bulkDeleteGroups(Request $request)
    {
        $secretIds = $request->input('group_secret_ids', []);

        if (empty($secretIds)) {
            return redirect()->back()->with('error', 'Lütfen silinecek en az bir grup seçin.');
        }

        try {
            DB::table('group_permissions')->whereIn('group_secret_id', $secretIds)->delete();
            PermGroupModel::whereIn('group_secret_id', $secretIds)->delete();
        } catch (Exception) {
            return redirect()->back()->with('error', 'Gruplar silinirken bir hata oluştu.');
        }

        return redirect()->back()->with('success', count($secretIds) . ' adet grup başarıyla silindi.');
    }


    public function addPerm(Request $request)
    {
        $request->validate(
            [
                "perm_name" => "required|string|unique:perms,perm_name|max:60",
            ],
            [
                "perm_name.required" => "Yetki adı zorunludur.",
                "perm_name.string"   => "Yetki adı metin olmalıdır.",
                "perm_name.unique"   => "Bu yetki adı sistemde mevcut.",
                "perm_name.max"      => "Yetki adı en fazla 60 karakter olabilir.",
            ]
        );

        try {
            PermsModel::create([
                "perm_name"      => $request->input('perm_name'),
                "perm_secret_id" => Str::random(16),
            ]);
        } catch (Exception) {
            return redirect()->back()->with('error', 'Yetki eklenirken bir hata oluştu.');
        }

        return redirect()->back()->with('success', 'Yetki başarıyla eklendi.');
    }


    public function updatePerm(Request $request, $perm_secret_id)
    {
        $perm = PermsModel::where('perm_secret_id', $perm_secret_id)->firstOrFail();

        $request->validate(
            [
                "perm_name" => ["required", "string", "max:60", Rule::unique('perms', 'perm_name')->ignore($perm->id)],
            ],
            [
                "perm_name.required" => "Yetki adı zorunludur.",
                "perm_name.string"   => "Yetki adı metin olmalıdır.",
                "perm_name.unique"   => "Bu yetki adı sistemde mevcut.",
                "perm_name.max"      => "Yetki adı en fazla 60 karakter olabilir.",
            ]
        );

        try {
            $perm->update([
                "perm_name" => $request->input('perm_name'),
            ]);
        } catch (Exception) {
            return redirect()->with('error', 'Yetki güncellenirken bir hata oluştu.');
        }

        return redirect()->with('success', 'Yetki başarıyla güncellendi.');
    }


    public function deletePerm($perm_secret_id)
    {
        try {
            $delete = PermsModel::where('perm_secret_id', $perm_secret_id)->first();

            if (empty($delete)) {
                return redirect()->back()->with('error', 'Yetki bulunamadı.');
            }

            PageAuthModel::where('auth_id', $delete->perm_secret_id)
                ->update(['auth_id' => 1]);

            DB::table('group_permissions')->where('perm_secret_id', $perm_secret_id)->delete();
            $delete->delete();
        } catch (Exception) {
            return redirect()->back()->with('error', 'Yetki silinirken bir hata oluştu.');
        }

        return redirect()->back()->with('success', 'Yetki başarıyla silindi ve bağlı sayfalar varsayılana aktarıldı.');
    }

    public function bulkDeletePerms(Request $request)
    {
        $secretIds = $request->input('perm_secret_ids', []);

        if (empty($secretIds)) {
            return redirect()->back()->with('error', 'Lütfen silinecek en az bir yetki seçin.');
        }

        try {
            $permIds = PermsModel::whereIn('perm_secret_id', $secretIds)->pluck('perm_secret_id');

            PageAuthModel::whereIn('auth_id', $permIds)
                ->update(['auth_id' => 1]);

            DB::table('group_permissions')->whereIn('perm_secret_id', $secretIds)->delete();
            PermsModel::whereIn('perm_secret_id', $secretIds)->delete();
        } catch (Exception) {
            return redirect()->back()->with('error', 'Yetkiler silinirken bir hata oluştu.');
        }

        return redirect()->back()->with('success', count($secretIds) . ' adet yetki başarıyla silindi ve sayfalar varsayılana aktarıldı.');
    }

    public function assignBulkPermissions(Request $request)
    {
        $request->validate([
            'group_ids'      => 'required|array|min:1',
            'permission_ids' => 'required|array|min:1',
        ], [
            'group_ids.required'      => 'Lütfen en az bir grup seçin.',
            'group_ids.array'         => 'Grup verisi geçersiz formatta.',
            'permission_ids.required' => 'Lütfen en az bir yetki seçin.',
            'permission_ids.array'    => 'Yetki verisi geçersiz formatta.',
        ]);

        $groupSecretIds = $request->input('group_ids', []);
        $permSecretIds  = $request->input('permission_ids', []);

        try {
            $insertData = [];

            foreach ($groupSecretIds as $gSecretId) {
                foreach ($permSecretIds as $pSecretId) {
                    $exists = DB::table('group_permissions')
                        ->where('group_secret_id', $gSecretId)
                        ->where('perm_secret_id', $pSecretId)
                        ->exists();

                    if (!$exists) {
                        $insertData[] = [
                            'group_secret_id' => $gSecretId,
                            'perm_secret_id'  => $pSecretId,
                        ];
                    }
                }
            }

            if (!empty($insertData)) {
                DB::table('group_permissions')->insert($insertData);
            }
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Yetkiler bağlanırken bir hata oluştu: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Seçilen tüm yetkiler seçilen gruplara başarıyla bağlandı.');
    }

    public function detachPermissionFromGroup(Request $request)
    {
        $request->validate([
            'group_secret_id' => 'required|string',
            'perm_secret_id'  => 'required|string',
        ]);

        try {
            DB::table('group_permissions')
                ->where('group_secret_id', $request->input('group_secret_id'))
                ->where('perm_secret_id', $request->input('perm_secret_id'))
                ->delete();
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Yetki gruptan kaldırılırken bir hata oluştu: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Yetki gruptan başarıyla kaldırıldı.');
    }

    public function bulkDetachPermissions(Request $request)
{
    $request->validate([
        'group_secret_id' => 'required',
        'perm_secret_ids' => 'required|array',
    ]);

    $group = PermGroupModel::where('group_secret_id', $request->group_secret_id)->firstOrFail();

    $group->permissions()->detach($request->perm_secret_ids);

    return back()->with('success', 'Seçilen yetkiler gruptan başarıyla kaldırıldı.');
}
}
