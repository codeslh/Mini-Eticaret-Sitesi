@extends('marketshop.layouts.app')

@section('title', 'Ürünler')

@section('content')
    <div class="container" style="padding-top: 20px; font-family: system-ui, -apple-system, sans-serif;">
        @if ($errors->any())
            <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 16px 20px; border-radius: 12px; margin-bottom: 20px;">
                <ul style="margin: 0; padding-left: 20px; font-weight: 500;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; padding: 16px 20px; border-radius: 12px; margin-bottom: 20px; font-weight: 500;">
                <i class="fa fa-check-circle" style="margin-right: 8px;"></i> {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div style="background: #fff7ed; border: 1px solid #fed7aa; color: #c2410c; padding: 16px 20px; border-radius: 12px; margin-bottom: 20px; font-weight: 500;">
                <i class="fa fa-exclamation-triangle" style="margin-right: 8px;"></i> {{ session('error') }}
            </div>
        @endif
    </div>
    <div class="container" style="padding: 20px 0 60px 0; min-height: 100vh; font-family: system-ui, -apple-system, sans-serif;">

        <div style="margin: 20px 0 40px 0;">
            <h3 style="font-weight: 800; margin-bottom: 20px; font-size: 20px; color: #111827;">Kategoriler</h3>
            <div class="row">
                @forelse($categories as $item)
                    <div class="col-md-3 col-sm-6">
                        <a href="{{route('product.category', ['slug' => Str::slug($item->category_name), 'category_secret_id' => $item->category_secret_id])}}" style="text-decoration: none;">
                            <div style="border: 1px solid #f1f5f9; border-radius: 10px; padding: 18px; background: #fff; text-align: center; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); transition: all 0.2s;" onmouseover="this.style.borderColor='#dc2626'" onmouseout="this.style.borderColor='#f1f5f9'">
                                <h4 style="margin: 0; font-size: 15px; font-weight: 700; color: #111827;">{{ $item->category_name }}</h4>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-md-12">
                        <p style="color: #9ca3af;">Henüz kategori eklenmedi.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div>
            <h3 style="font-weight: 800; margin-bottom: 20px; font-size: 20px; color: #111827;">{{$category->category_name}} Kategorisindeki Ürünler</h3>
            <div class="row">
                @forelse($products as $product)
                    <div class="col-md-3 col-sm-6">
                        <div style="border: 1px solid #f1f5f9; border-radius: 12px; padding: 16px; background: #fff; margin-bottom: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
                            <a href="{{ route('product', [
    'slug' => Str::slug($product->product_name),
    'product_secret_id' => $product->product_secret_id
]) }}" style="text-decoration: none; color: inherit;">
                                <div style="width: 100%; height: 220px; overflow: hidden; border-radius: 8px; margin-bottom: 15px; background: #fafafa;">
                                    <img src="{{ asset($product->product_image) }}" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>

                                <h4 style="font-size: 15px; margin: 10px 0; font-weight: 700; color: #111827; height: 40px; overflow: hidden; line-height: 1.4;">
                                    {{ $product->product_name }}</h4>
                                <p style="color: #dc2626; font-weight: 800; font-size: 18px; margin: 0;">
                                    ₺{{ number_format($product->product_price, 2, ',', '.') }}</p>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-md-12">
                        <p style="color: #9ca3af;">Henüz ürün eklenmedi.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection