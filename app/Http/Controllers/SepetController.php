<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\SepetModel;
use App\Models\ProductModel;
use App\Models\VariationModel;

class SepetController extends Controller
{
    public function addSepet(Request $request)
    {
        $product = ProductModel::where('product_secret_id', $request->product_id)->first();
        $variation = VariationModel::where('variation_secret_id', $request->variation_id)
            ->with('stock')
            ->first();

        if (!$product || !$variation) {
            return redirect()->back()->with('error', 'Geçersiz ürün veya beden.');
        }

        $eklenecekAdet = $request->filled('adet_input') && $request->adet_input > 0
            ? (int)$request->adet_input
            : 1;

        $stockadet = $variation->stock->first()?->adet ?? 0;

        if ($stockadet < $eklenecekAdet) {
            return redirect()->back()->with('error', 'Yeterli stok bulunmamaktadır.');
        }
        if(auth()->check()){
            $cartItem = SepetModel::where('user_id', auth()->id())
                ->where('product_id', $product->product_id)
                ->where('variation_id', $variation->variation_id)
                ->first();

            if ($cartItem) {
                $cartItem->increment('sepet_sum', $eklenecekAdet);

                $cartItem->update([
                    'product_total_price' => $cartItem->sepet_sum * $product->product_price
                ]);
            } else {
                SepetModel::create([
                    'user_id'             => auth()->id(),
                    'product_id'          => $product->product_id,
                    'variation_id'        => $variation->variation_id,
                    'sepet_secret_id'     => Str::random(16),
                    'sepet_sum'           => $eklenecekAdet,
                    'product_total_price' => $eklenecekAdet * $product->product_price,
                ]);
            }
        }



        return redirect()->back()->with('success', 'Ürün sepete eklendi!');
    }

    public function getDataSepet()
    {
        $sepet = SepetModel::where('user_id', auth()->id())->with(['product', 'variation'])->get();

        $sepetim = SepetModel::where('user_id', auth()->id())->with('product')->get();



        $genelToplam = $sepetim->sum(function ($item) {
            return $item->sepet_sum * $item->product->product_price;
        });

        return view('marketshop.pages.cart', compact('sepet', 'genelToplam'));
    }

    public function deleteSepet(Request $request)
    {
        $secretId = $request->input('sepet_secret_id');

        $item = SepetModel::where('user_id', auth()->id())
            ->where('sepet_secret_id', $secretId)
            ->with('product')
            ->first();

        if ($item) {
            if ($item->sepet_sum > 1) {
                $item->decrement('sepet_sum');

                $item->update([
                    'product_total_price' => $item->sepet_sum * $item->product->product_price
                ]);
            } else {
                $item->delete();
            }
        }

        return redirect()->back()->with('success', 'İşlem başarılı.');
    }

    public function raiseProd(Request $request)
    {
        $SecretId = $request->input('sepet_secret_id');

        $item = SepetModel::where('user_id', auth()->id())
            ->where('sepet_secret_id', $SecretId)
            ->with(['product', 'variation.stock'])
            ->first();

        if (!$item || !$item->product || !$item->variation) {
            return redirect()->back()->with('error', 'Ürün bulunamadı.');
        }

        $yeniAdet = $item->sepet_sum + 1;
        $stokKaydi = $item->variation->stock->first();
        $stokMiktari = $stokKaydi ? $stokKaydi->adet : 0;
        if ($stokMiktari >= $yeniAdet) {
            $item->sepet_sum = $yeniAdet;
            $item->product_total_price = $yeniAdet * $item->product->product_price;
            $item->save();

            return redirect()->back()->with('success', 'İşlem başarılı.');
        }

        return redirect()->back()->with('error', 'Yeterli stok bulunmuyor.');
    }

    public function deleteAll(Request $request)
    {
        $secretId = $request->input('sepet_secret_id');

        $deletedCount = SepetModel::where('user_id', auth()->id())
            ->where('sepet_secret_id', $secretId)
            ->delete();

        if ($deletedCount > 0) {
            return redirect()->back()->with('success', 'İşlem başarılı.');
        }

        return redirect()->back()->with('error', 'Silinecek bir öğe bulunamadı.');
    }
}
