<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductModel;
use App\Models\VariationModel;
use App\Models\VariationTypeModel;
use App\Models\StockModel;
use Illuminate\Support\Str;
use App\Models\CategoryModel;

class ProductController extends Controller
{
    public function getManagementPage()
    {
        $products = ProductModel::with(['category', 'variations.stock'])->get();
        $categories = CategoryModel::all();

        $variations = VariationModel::all()->groupBy('variation_type_id');
        $variationTypes = VariationTypeModel::all();

        return view('adminlte.pages.products', compact('products', 'categories', 'variations', 'variationTypes'));
    }



    public function addProduct(Request $request)
    {
        $request->validate(
            [
                'product_name'        => 'required|string|max:255',
                'product_type'        => 'required|exists:categories,category_id',
                'product_price'       => 'required',
                'product_description' => 'nullable|string',
                'product_photo'       => 'nullable|image|mimes:jpeg,png|max:5120',
                'variations'          => 'required|array',
                'variations.*.id'     => 'required|exists:variation,variation_id',
                'variations.*.stock'  => 'required|integer|min:0',
            ],
            [
                "product_name.required" => "Ürün adı zorunludur.",
                "product_name.string"   => "Ürün adı metin olmalıdır.",
                "product_name.max"      => "Ürün adı en fazla 255 karakter olabilir.",
                "product_type.required" => "Ürün tipi zorunludur.",
                "product_type.exists"   => "Seçilen ürün tipi geçersiz.",
                "product_price.required" => "Ürün fiyatı zorunludur.",
                "product_photo.image"   => "Ürün fotoğrafı bir resim dosyası olmalıdır.",
                "product_photo.mimes"   => "Ürün fotoğrafı yalnızca jpeg veya png formatında olabilir.",
                "product_photo.max"     => "Ürün fotoğrafı en fazla 5MB olabilir.",
                "variations.required"   => "Ürün varyasyonları zorunludur.",
                "variations.array"      => "Ürün varyasyonları bir dizi olmalıdır.",
                "variations.*.id.required" => "Her varyasyon için bir ID gereklidir.",
                "variations.*.id.exists"   => "Seçilen varyasyon geçersiz.",
                "variations.*.stock.required" => "Her varyasyon için stok adedi gereklidir.",
                "variations.*.stock.integer"  => "Stok adedi bir tam sayı olmalıdır.",
                "variations.*.stock.min"      => "Stok adedi 0 veya daha büyük olmalıdır.",
            ]
        );

        $imagePath = null;
        if ($request->hasFile('product_photo')) {
            $file = $request->file('product_photo');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/products'), $fileName);
            $imagePath = 'uploads/products/' . $fileName;
        }

        try {
            $product = ProductModel::create([
                "product_secret_id"   => \Illuminate\Support\Str::random(16),
                "product_name"        => $request->input('product_name'),
                "product_price"       => $request->input('product_price'),
                "category_id"         => $request->input('product_type'),
                "product_description" => $request->input('product_description'),
                "product_image"       => $imagePath,
            ]);

            foreach ($request->input('variations') as $varData) {
                $variationId = $varData['id'];
                $stockAdet   = $varData['stock'];

                $variation = VariationModel::find($variationId);

                if ($variation) {

                    $newVariation = VariationModel::create([
                        'product_id'          => $product->product_secret_id,
                        'variation_value'     => $variation->variation_value,
                        'variation_secret_id' => Str::random(16),
                        'variation_type_id'   => $variation->variation_type_id,
                    ]);

                    StockModel::create([
                        "adet"         => $stockAdet,
                        "variation_id" => $newVariation->variation_id,
                    ]);
                }
            }
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Ürün eklenirken bir hata oluştu: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Ürün başarıyla eklendi.');
    }
    public function deleteProduct($product_secret_id)
    {
        $deletingProd = ProductModel::where('product_secret_id', $product_secret_id)->first();

        if (empty($deletingProd)) {
            return redirect()->back()->with('error', 'Ürün bulunamadı');
        }

        try {
            if (!empty($deletingProd->product_image)) {
                $fullPath = public_path($deletingProd->product_image);
                if (file_exists($fullPath)) {
                    unlink($fullPath);
                }
            }

            $deletingProd->delete();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Ürün silinirken bir hata oluştu: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Ürün başarıyla silindi.');
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('product_secret_ids');

        if (empty($ids)) {
            return redirect()->back()->with('error', 'Silinecek ürün seçilmedi.');
        }

        try {
            $products = ProductModel::whereIn('product_secret_id', $ids)->get();
            foreach ($products as $prod) {
                if (!empty($prod->product_image) && file_exists(public_path($prod->product_image))) {
                    unlink(public_path($prod->product_image));
                }
                $prod->delete();
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Toplu silme sırasında hata oluştu.');
        }

        return redirect()->back()->with('success', 'Seçilen ürünler başarıyla silindi.');
    }

    public function editProduct(Request $request, $product_secret_id)
    {
        $request->validate([
            "product_name"        => "required|string|max:255",
            "product_price"       => "required|numeric",
            "product_type"        => "required|exists:categories,category_id",
            "product_photo"       => "nullable|image|mimes:jpeg,png,jpg|max:5120",
            "product_description" => "nullable|string",
            'variations'          => 'nullable|array',
            'variations.*.id'     => 'required_with:variations|exists:variation,variation_id',
            'variations.*.stock'  => 'required_with:variations|integer|min:0',
        ],
        [
            "product_name.required" => "Ürün adı zorunludur.",
            "product_name.string"   => "Ürün adı metin olmalıdır.",
            "product_name.max"      => "Ürün adı en fazla 255 karakter olabilir.",
            "product_price.required" => "Ürün fiyatı zorunludur.",
            "product_price.numeric"  => "Ürün fiyatı sayısal bir değer olmalıdır.",
            "product_type.required" => "Ürün tipi zorunludur.",
            "product_type.exists"   => "Seçilen ürün tipi geçersiz.",
            "product_photo.image"   => "Ürün fotoğrafı bir resim dosyası olmalıdır.",
            "product_photo.mimes"   => "Ürün fotoğrafı yalnızca jpeg veya png formatında olabilir.",
            "product_photo.max"     => "Ürün fotoğrafı en fazla 5MB olabilir.",
            'variations.array'      => 'Varyasyonlar bir dizi olmalıdır.',
            'variations.*.id.required_with' => 'Her varyasyon için bir ID gereklidir.',
            'variations.*.id.exists'   => 'Seçilen varyasyon geçersiz.',
            'variations.*.stock.required_with' => 'Her varyasyon için stok adedi gereklidir.',
            'variations.*.stock.integer'  => 'Stok adedi bir tam sayı olmalıdır.',
            'variations.*.stock.min'      => 'Stok adedi 0 veya daha büyük olmalıdır.',
        ]
        );

        $updatingProd = ProductModel::where("product_secret_id", $product_secret_id)->first();

        if (!$updatingProd) {
            return redirect()->back()->with('error', 'Ürün bulunamadı.');
        }

        $data = $request->only(['product_name', 'product_description', 'product_price']);
        $data['category_id'] = $request->product_type;

        if ($request->hasFile('product_photo')) {
            $file = $request->file('product_photo');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/products'), $fileName);

            $newPath = 'uploads/products/' . $fileName;

            if ($updatingProd->product_image && file_exists(public_path($updatingProd->product_image))) {
                unlink(public_path($updatingProd->product_image));
            }

            $data['product_image'] = $newPath;
        }

        try {
            $updatingProd->update($data);

            $gelenIds = [];

            $targetProductId = $updatingProd->product_secret_id ?? $updatingProd->product_id;

            if ($request->has('variations') && is_array($request->input('variations'))) {
                foreach ($request->input('variations') as $varData) {
                    $variationId = $varData['id'];
                    $stockAdet   = $varData['stock'];

                    $originalVariation = VariationModel::find($variationId);

                    if ($originalVariation) {
                        $gelenIds[] = $originalVariation->variation_id;

                        $originalVariation->product_id = $targetProductId;
                        $originalVariation->save();

                        StockModel::updateOrCreate(
                            ['variation_id' => $originalVariation->variation_id],
                            ['adet'         => $stockAdet]
                        );
                    }
                }
            }

            $eskiVaryasyonlar = VariationModel::where('product_id', $targetProductId)
                ->orWhere('product_id', $updatingProd->product_id)
                ->get();

            foreach ($eskiVaryasyonlar as $eskiVar) {
                if (!in_array($eskiVar->variation_id, $gelenIds)) {

                    StockModel::where('variation_id', $eskiVar->variation_id)->delete();

                    $eskiVar->product_id = null;
                    $eskiVar->save();
                }
            }

        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Ürün güncellenirken bir hata oluştu: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Ürün başarıyla güncellendi.');
    }
}
