<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\RouteModel;
use Illuminate\Support\Facades\DB;

class CheckPermission
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $currentRouteName = $request->route()->getName();

        if (!$currentRouteName) {
            return $next($request);
        }

        $route = RouteModel::with('pages')->where('route_name', $currentRouteName)->first();

        if (!$route || $route->pages->isEmpty()) {
            return $next($request);
        }

        $requiredAuthIds = $route->pages->pluck('auth_id')->toArray();


        if (in_array(1, $requiredAuthIds) || in_array('1', $requiredAuthIds)) {
            return $next($request);
        }

        $userRoleId = Auth::user()->role_id;

        $hasPermission = DB::table('group_permissions')
            ->where('group_secret_id', $userRoleId)
            ->whereIn('perm_secret_id', $requiredAuthIds)
            ->exists();

        if (!$hasPermission) {
            return response()->view('adminlte.pages.error', [], 403);
        }

        return $next($request);
    }
}