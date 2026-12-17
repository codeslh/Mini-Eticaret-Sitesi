<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RouteModel;
use App\Models\PermsModel;
use App\Models\PageAuthModel;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Route;
use Exception;

class PageAuthController extends Controller
{
    public function pagePermData()
    {
        $data  = RouteModel::with(['pages.perms'])->get();
        $perms = PermsModel::all();

        return view('adminlte.pages.page_auth', compact('data', 'perms'));
    }

    public function activePage($route_secret_id)
    {
        PageAuthModel::firstOrCreate(
            ['route_id' => $route_secret_id],
            [
                'auth_id'        => 1,
                'page_name'      => 'İsimsiz Sayfa',
                'page_secret_id' => Str::random(16)
            ]
        );

        return redirect()->route('admin.page.auth')->with('success', 'Sayfa başarıyla eşleştirildi.');
    }

    public function activeAllPages()
    {
        $routes = RouteModel::all();

        if ($routes->isEmpty()) {
            return redirect()->back()->with('error', 'Sistemde eşleştirilecek rota bulunamadı.');
        }

        foreach ($routes as $route) {
            PageAuthModel::firstOrCreate(
                ['route_id' => $route->route_secret_id],
                [
                    'auth_id'        => 1,
                    'page_name'      => 'İsimsiz Sayfa',
                    'page_secret_id' => Str::random(16)
                ]
            );
        }

        return redirect()->route('admin.page.auth')->with('success', 'Tüm rotalar başarıyla eşleştirildi.');
    }

    public function updatePageAuth(Request $request, $page_secret_id)
    {
        $request->validate([
            'auth_id'   => 'required',
            'page_name' => 'required|string|max:60',
        ], [
            'auth_id.required'   => 'Yetki alanı zorunludur.',
            'page_name.required' => 'Sayfa adı zorunludur.',
            'page_name.string'   => 'Sayfa adı geçerli bir metin olmalıdır.',
            'page_name.max'      => 'Sayfa adı en fazla 60 karakter olabilir.',
        ]);
        $data = PageAuthModel::where('page_secret_id', $page_secret_id)->firstOrFail();

        try {
            $data->update([
                "auth_id"   => $request->input('auth_id', 1),
                "page_name" => $request->input('page_name', $data->page_name),
            ]);
        } catch (Exception) {
            return redirect()->back()->with('error', 'Sayfa yetkilendirmesi sırasında hata oluştu.');
        }

        return redirect()->back()->with('success', 'Sayfa başarıyla güncellendi.');
    }

    public function getRouteNames()
    {
        $routes = Route::getRoutes();

        foreach ($routes as $route) {
            $routeName = $route->getName();

            if ($routeName && str_starts_with($routeName, 'admin.')) {

                $routeModel = RouteModel::firstOrCreate(
                    ['route_name' => $routeName],
                    ['route_secret_id' => Str::random(16)]
                );

                $pageAuth = PageAuthModel::where('route_id', $routeModel->route_secret_id)->first();

                if (!$pageAuth) {
                    PageAuthModel::create([
                        'route_id'       => $routeModel->route_secret_id,
                        'page_secret_id' => Str::random(16),
                        'page_name'      => 'İsimsiz Sayfa',
                        'auth_id'        => 1
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Tüm rotalar ve eksik sayfalar başarıyla senkronize edildi.');
    }
}