<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Product Management') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="welcome-container">
        <div class="welcome-content text-center px-3">
        
            <h1 class="display-3 fw-bold mb-3">{{ config('app.name', 'Product Management') }}</h1>
            <p class="lead text-muted mb-5 mx-auto" style="max-width: 500px;">
                Effortlessly manage and explore your products with a clean, modern interface.
            </p>

            <div class="d-flex flex-wrap gap-3 justify-content-center">
                @auth
                    <a href="{{ url('/products') }}" class="btn btn-primary btn-lg px-4 py-3">
                        <i class="bi bi-grid-fill me-2"></i>Go to Products
                    </a>
                @else
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg px-4 py-3">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Log in
                        </a>
                    @endif
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4 py-3">
                            <i class="bi bi-person-plus me-2"></i>Register
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</body>
</html>