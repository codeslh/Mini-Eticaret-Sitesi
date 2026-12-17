@extends('marketshop.layouts.app')

@section('title', 'Giriş Yap')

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
    <div class="container" style="padding: 50px 0; min-height: 80vh; font-family: system-ui, -apple-system, sans-serif;">
        <div style="max-width: 440px; margin: 0 auto; background: #fff; border-radius: 14px; border: 1px solid #f1f5f9; box-shadow: 0 4px 20px rgba(0,0,0,0.03); padding: 35px;">

            <div style="text-align: center; margin-bottom: 28px;">
                <div style="width: 50px; height: 50px; background: #fef2f2; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 12px;">
                    <i class="fa fa-user" style="color: #dc2626; font-size: 20px;"></i>
                </div>
                <h2 style="margin: 0; font-weight: 800; color: #111827; font-size: 22px;">Giriş Yap</h2>
            </div>

            <form action="{{ route('logged.user') }}" method="POST">
                @csrf
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="font-weight: 600; color: #374151; font-size: 13px; margin-bottom: 6px; display: block;">E-posta Adresi</label>
                    <input class="form-control" name="site_user_email" maxlength="100" value="{{old('site_user_email')}}" type="email" placeholder="ornek@mail.com" style="border-radius: 8px; padding: 11px 14px; height: auto; border: 1px solid #e5e7eb; font-size: 14px;">
                </div>

                <div class="form-group" style="margin-bottom: 25px;">
                    <label style="font-weight: 600; color: #374151; font-size: 13px; margin-bottom: 6px; display: block;">Şifre</label>
                    <input class="form-control" name="site_user_pass" maxlength="24" type="password" placeholder="********" style="border-radius: 8px; padding: 11px 14px; height: auto; border: 1px solid #e5e7eb; font-size: 14px;">
                </div>

                <button class="btn btn-block" style="padding: 13px; font-weight: 700; border-radius: 8px; border: none; background: #dc2626; color: #fff; margin-bottom: 12px; font-size: 14px; transition: background 0.2s;">
                    Giriş Yap
                </button>

                <div style="text-align: center; margin-top: 18px;">
                    <a href="{{ route('register') }}" style="color: #111827; font-size: 13px; font-weight: 600; text-decoration: none;">
                        Hesabın yok mu? <span style="color: #dc2626;">Kayıt ol</span>
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection