<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <h1 class="display-4 mb-4">🎓 Edu Platform</h1>
                <p class="lead mb-4">منصة التعليم الإلكتروني</p>
                
                @auth
                    <div class="alert alert-success">
                        <h4>مرحباً، {{ auth()->user()->fullName() }}!</h4>
                        <p>لديك حساب {{ auth()->user()->role }} في النظام</p>
                        <a href="{{ route('home') }}" class="btn btn-primary">لوحة التحكم</a>
                    </div>
                @else
                    <div class="row g-3">
                        <div class="col-md-6">
                            <a href="{{ route('login') }}" class="btn btn-primary w-100">
                                <i class="fas fa-sign-in-alt me-2"></i>تسجيل الدخول
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('register') }}" class="btn btn-outline-primary w-100">
                                <i class="fas fa-user-plus me-2"></i>إنشاء حساب
                            </a>
                        </div>
                    </div>
                @endauth
                
                <hr class="my-5">
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-users fa-3x text-primary mb-3"></i>
                                <h5>الطلاب والمعلمون</h5>
                                <p class="card-text">نظام متكامل للطلاب والمعلمين</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-book fa-3x text-success mb-3"></i>
                                <h5>إدارة الدورات</h5>
                                <p class="card-text">إضافة وإدارة الدورات التعليمية</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-comments fa-3x text-info mb-3"></i>
                                <h5>الدردشة المباشرة</h5>
                                <p class="card-text">تواصل فوري بين الطلاب والمعلمين</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>