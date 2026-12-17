<?php

namespace App\Http\Controllers;

use App\Models\ProductModel;
use App\Models\UserModel;
use App\Models\SliderModel;

class IndexController extends Controller
{
    public function IndexFunction()
    {
        $products    = ProductModel::count();
        $sliders     = SliderModel::count();
        $users       = UserModel::count();

        $recentUsers = UserModel::orderBy('user_secret_id', 'desc')->take(5)->get();

        return view('adminlte.pages.index', compact('products', 'sliders', 'users', 'recentUsers'));
    }
}