<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductModel;
use App\Models\SliderModel;
use App\Models\CategoryModel;


class SiteController extends Controller
{
    public function getSiteData()
    {
        $products = ProductModel::with('variations')->get();
        $sliders = SliderModel::all();
        $categories = CategoryModel::all();

        return view('marketshop.pages.index', compact('products', 'sliders', 'categories'));
    }

    public function showProdDetail($slug, $product_secret_id)
    {
        $product = ProductModel::where('product_secret_id', $product_secret_id)->first();

        $otherprod = ProductModel::inRandomOrder()->take(4)->get();


        if (empty($product)) {
            return view('marketshop.pages.error');
        }
        return view('marketshop.pages.product', compact('product', 'otherprod'));
    }

    public function showProdCategory($slug, $category_secret_id)
    {

        $product = ProductModel::first();

        $category = CategoryModel::where('category_secret_id', $category_secret_id)->first();

        $categories = CategoryModel::all();

        if (empty($product)) {
            return view('marketshop.pages.error');
        }
        $products = $category->products()->paginate(12);

        return view('marketshop.pages.categories', compact(
            'category',
            'products',
            'categories'
        ));
    }
}
