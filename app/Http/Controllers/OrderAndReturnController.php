<?php

namespace App\Http\Controllers;

use App\Models\OrderModel;
use App\Models\OrderStateModel;
use App\Models\BasketModel;
use App\Models\ReturnOrderModel;
use App\Models\ReturnTypeModel;
use App\Models\SepetModel;
use App\Models\SiteUserModel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderAndReturnController extends Controller
{
    public function getDataCheckout()
    {
        $checkout = SepetModel::where('user_id', auth()->id())->with(['product', 'variation'])->get();

        $araToplam = $checkout->sum(function ($item) {
            return $item->sepet_sum * ($item->product->product_price ?? 0);
        });

        $kargoUcreti = ($araToplam >= 2000 || $araToplam == 0) ? 0 : 50;
        $genelToplam = $araToplam + $kargoUcreti;

        return view('marketshop.pages.checkout', compact('checkout', 'araToplam', 'genelToplam'));
    }

    public function postDataCheckout(Request $request)
    {
        $request->validate([
            "shipping_name"    => "required|string|max:70",
            "shipping_phone"   => "required|string|max:20",
            "shipping_address" => "required|string",
            "billing_title"    => "nullable|string|max:100",
            "billing_address"  => "nullable|string",
        ], [
            'shipping_name.required'    => 'Lütfen teslimat için ad ve soyadınızı giriniz.',
            'shipping_name.string'      => 'Ad soyad alanı sadece metin içerebilir.',
            'shipping_name.max'         => 'Ad soyad alanı en fazla 70 karakter olabilir.',
            'shipping_phone.required'   => 'Lütfen geçerli bir telefon numarası giriniz.',
            'shipping_phone.string'     => 'Telefon numarası geçersiz formatta.',
            'shipping_phone.max'        => 'Telefon numarası en fazla 20 karakter olabilir.',
            'shipping_address.required' => 'Lütfen teslimat adresinizi eksiksiz yazınız.',
            'shipping_address.string'   => 'Teslimat adresi geçersiz karakterler içeriyor.',
            'billing_title.required'    => 'Fatura ünvanı alanını doldurmanız gerekmektedir.',
            'billing_title.string'      => 'Fatura ünvanı metin formatında olmalıdır.',
            'billing_title.max'         => 'Fatura ünvanı en fazla 100 karakter olabilir.',
            'billing_address.required'  => 'Fatura adresini doldurmanız gerekmektedir.',
            'billing_address.string'    => 'Fatura adresi metin formatında olmalıdır.',
        ]);

        $cartItems = SepetModel::where('user_id', Auth::id())->with('product', 'variation')->get();

        $user = Auth::user();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Sepetinizde ürün bulunmamaktadır.');
        }

        $isSameAddress  = $request->boolean('same_as_shipping');
        $billingTitle   = $isSameAddress ? $request->input('shipping_name') : $request->input('billing_title');
        $billingAddress = $isSameAddress ? $request->input('shipping_address') : $request->input('billing_address');

        $nextId      = (OrderModel::max('order_id') ?? 0) + 1;
        $orderNumber = "SIP-" . date('Y') . "-00" . $nextId;

        $firstCartItem = $cartItems->first();

        $araToplam = $cartItems->sum(function ($item) {
            $price = $item->product->product_price ?? 0;
            $piece = $item->sepet_sum ?? 0;
            return $piece * $price;
        });

        $kargoUcreti = ($araToplam >= 2000 || $araToplam == 0) ? 0 : 50;
        $orderTotalPrice = $araToplam + $kargoUcreti;

        DB::beginTransaction();

        try {
            OrderModel::create([
                "user_id"           => Auth::id(),
                "order_secret_id"   => Str::random(16),
                "order_mail"        => $user->user_mail,
                "order_gsm"         => $request->input('shipping_phone'),
                "order_name"        => $request->input('shipping_name'),
                "order_address"     => $request->input('shipping_address'),
                "bill_name"         => $billingTitle,
                "state_id"          => 1,
                "bill_address"      => $billingAddress,
                "address_checkbox"  => $isSameAddress ? 1 : 0,
                "order_number"      => $orderNumber,
                "order_sepet_id"    => $firstCartItem->sepet_secret_id ?? Str::random(16),
                "order_total_price" => $orderTotalPrice,
            ]);

            foreach ($cartItems as $item) {
                $productPrice = $item->product->product_price ?? 0;
                $prodPiece = $item->sepet_sum ?? 1;

                $newPhotoName = $item->product->product_image ?? 'default.jpg';

                if (!empty($item->product->product_image)) {
                    $imagePath = ltrim($item->product->product_image, '/');
                    $oldPath = public_path($imagePath);

                    if (file_exists($oldPath)) {
                        $extension = pathinfo($oldPath, PATHINFO_EXTENSION);
                        $newPhotoName = 'order-' . $orderNumber . '-' . Str::random(8) . '.' . $extension;
                        $destinationDir = public_path('uploads/order-photos');

                        if (!file_exists($destinationDir)) {
                            mkdir($destinationDir, 0755, true);
                        }

                        copy($oldPath, $destinationDir . '/' . $newPhotoName);
                    }
                }

                BasketModel::create([
                    "basket_secret_id"    => Str::random(16),
                    "order_number"        => $orderNumber,
                    "basket_number"       => $orderNumber,
                    "user_id"             => (string) Auth::id(),
                    "prod_piece"          => (string) $prodPiece,
                    "product_name"        => $item->product->product_name,
                    "product_photo"       => $newPhotoName,
                    "product_price"       => (string) $productPrice,
                    "product_total_price" => (int) ($prodPiece * $productPrice),
                    "product_sum"         => (int) $prodPiece,
                    "product_description" => $item->product->product_description,
                    "product_category"    => $item->product->product_category ?? "sdsad",
                    "product_variation"   => $item->variation->variation_value ?? null,
                    "product_secret_id"   => $item->product->product_secret_id,
                ]);
            }

            SepetModel::where('user_id', Auth::id())->delete();

            DB::commit();

            return redirect()->route('orders')->with('success', 'Siparişiniz başarıyla oluşturuldu.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Sipariş oluşturulurken bir hata oluştu: ' . $e->getMessage());
        }
    }

    public function getDataOrder()
    {
        $orders = OrderModel::where('user_id', Auth::id())
            ->with(['baskets', 'stateToOrder'])
            ->latest()
            ->get();


        return view('marketshop.pages.orders', compact('orders'));
    }

    public function getDataOrderDetail($order_secret_id)
    {
        $orders = OrderModel::where('user_id', Auth::id())->where('order_secret_id', $order_secret_id)
            ->where('order_secret_id', $order_secret_id)
            ->first();

        $orderdetail = OrderModel::where('user_id', Auth::id())
            ->where('order_secret_id', $order_secret_id)
            ->with(['baskets', 'stateToOrder'])
            ->latest()
            ->first();

        return view('marketshop.pages.order-detail', compact('orderdetail', 'orders'));
    }

    public function getOrderDataPanel()
    {
        $orderdata = OrderModel::with(['OrderToSiteUser', 'stateToOrder'])->get();
        $returns = ReturnOrderModel::with(['returnToBasket.basketsToOrder', 'RetOrderToState', 'RetOrderToReturn'])->get();

        $states = OrderStateModel::all();

        return view('adminlte.pages.orders', compact('orderdata', 'states', 'returns'));
    }

    public function updateStatus(Request $request)
    {
        $request->validate(
            [
                'order_number' => 'required|string|max:40',
                'status' => 'required'
            ],
            [
                "order_number.required" => "Sipariş numarası zorunludur.",
                "order_number.string" => "Sipariş numarası geçersiz formatta.",
                "order_number.max" => "Sipariş numarası en fazla 40 karakter olabilir.",
                "status.required" => "Sipariş durumu zorunludur."
            ]
        );

        $order = OrderModel::where('order_number', $request->order_number)->first();

        if ($order) {
            $order->state_id = $request->input("status");
            $order->save();
        }

        return redirect()->back()->with('success', 'Sipariş durumu başarıyla güncellendi.');
    }


    public function getDataOrderDetailPanel($order_secret_id)
    {
        $orders = OrderModel::where('order_secret_id', $order_secret_id)->first();

        $orderbasket = OrderModel::where('order_secret_id', $order_secret_id)->with('baskets')->first();

        $toplam = $orders->order_total_price ?? 0;

        if ($toplam < 2000) {
            $toplam += 50;
        }

        return view('adminlte.pages.order_detail', compact('orders', 'orderbasket', 'toplam'));
    }

    public function goReturnSite(Request $request, $order_secret_id)
    {
        $getorder = OrderModel::where('order_secret_id', $order_secret_id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $order = OrderModel::with('baskets')
            ->where('order_number', $getorder->order_number)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $type = ReturnTypeModel::get();

        return view('marketshop.pages.returns', compact('getorder', 'order', 'type'));
    }

    public function postReturn(Request $request)
    {
        $lastReturn = ReturnOrderModel::latest('return_id')->first();
        $nextId = $lastReturn ? $lastReturn->return_id + 1 : 1;
        $returnNum = "#TALEP-" . $nextId;

        try {
            ReturnOrderModel::create([
                "return_secret_id"  => Str::random(16),
                "return_number"      => $returnNum,
                "type_id"       => $request->input("type"),
                "basket_id"     => $request->input("basket_prod"),
                "state_id"      => 1,
                "return_description" => $request->input("ret_desc"),
                "user_id"            => Auth::id(),
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Bir problem oluştu.' . $e);
        }
        return redirect()->back()->with('success', 'Talep başarıyla iletildi.');
    }

    public function getDataReturnDetailPanel($return_secret_id)
    {
        $return = ReturnOrderModel::where('return_secret_id', $return_secret_id)->with(['returnToBasket.basketsToOrder', 'RetOrderToState', 'RetOrderToReturn'])->first();
        return view('adminlte.pages.return-detail', compact('return'));
    }

    public function AcceptReturn(Request $request)
    {
        $return = ReturnOrderModel::where('return_secret_id', $request->input("return_secret_id"))->first();

        if (!$return) {
            return redirect()->back()->with('error', 'İade kaydı bulunamadı.');
        }

        try {
            $return->update([
                'state_id' => 2,
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Bir problem oluştu.');
        }

        return redirect()->back()->with('success', 'İşlem başarı ile gerçekleştirildi.');
    }

    public function RejectReturn(Request $request)
    {
        $return = ReturnOrderModel::where('return_secret_id', $request->input("return_secret_id"))->first();

        if (!$return) {
            return redirect()->back()->with('error', 'İade kaydı bulunamadı.');
        }

        try {
            $return->update([
                'state_id' => 3,
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Bir problem oluştu.');
        }

        return redirect()->back()->with('success', 'İşlem başarı ile gerçekleştirildi.');
    }

    public function getAllReturn()
    {
        $returns = ReturnOrderModel::with(['returnToBasket.basketsToOrder', 'RetOrderToState', 'RetOrderToState'])->where('user_id', auth()->id())->get();
        return view('marketshop.pages.all-returns', compact('returns'));
    }
}
