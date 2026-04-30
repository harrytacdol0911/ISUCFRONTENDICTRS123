<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Product Manager') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="welcome-container">
        <div class="welcome-content text-center px-3">
            <div class="mb-4">
                <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="url(#gradient)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <linearGradient id="gradient" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#4f46e5"/>
                        <stop offset="100%" stop-color="#7c3aed"/>
                    </linearGradient>
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                    <line x1="12" y1="22.08" x2="12" y2="12"></line>
                </svg>
            </div>
            <h1 class="display-3 fw-bold mb-3">{{ config('app.name', 'Product Manager') }}</h1>
            <p class="lead text-muted mb-5 mx-auto" style="max-width: 500px;">
                Effortlessly manage and explore your product catalogue with a clean, modern interface.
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