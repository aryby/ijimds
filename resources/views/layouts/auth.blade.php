<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'IJIMDS') }} - @yield('title', 'Authentication')</title>

        <!-- CSS -->
        <link rel="stylesheet" href="{{ asset('css/landing.css') }}?v={{ time() }}">
        
        <!-- Global Styles -->
        <link rel="stylesheet" href="{{ asset('css/global-styles.css') }}">
        
        <!-- JS -->
        <script src="{{ asset('js/app.js') }}" type="module"></script>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
            <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Axios -->
    <script src="https://cdn.jsdelivr.net/npm/axios@1.6.0/dist/axios.min.js"></script>
    <script>
        window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    </script>
        
        <style>
            body, html {
                height: 100%;
                margin: 0;
                font-family: 'Segoe UI', 'Figtree', Arial, sans-serif;
            }
            .auth-split-container {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                background: none;
            }
            .auth-split-card {
                display: flex;
                width: 900px;
                max-width: 98vw;
                min-height: 540px;
                box-shadow: 0 20px 60px rgba(30,58,138,0.18);
                border-radius: 24px;
                overflow: hidden;
                background: white;
            }
            .auth-split-left {
                background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
                color: #fff;
                width: 44%;
                min-width: 320px;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 3rem 2rem;
                position: relative;
            }
            .auth-split-left .ijimds-logo {
                width: 80px;
                height: 80px;
                margin-bottom: 2rem;
                display: flex;
                align-items: center;
                justify-content: center;
                background: rgba(255,255,255,0.08);
                border-radius: 50%;
            }
            .auth-split-left h2 {
                font-size: 2.1rem;
                font-weight: 700;
                margin-bottom: 0.5rem;
                letter-spacing: 1px;
            }
            .auth-split-left p {
                font-size: 1.1rem;
                opacity: 0.95;
                margin-bottom: 0;
            }
            .auth-split-right {
                background: #fff;
                color: #1e3a8a;
                width: 56%;
                min-width: 320px;
                display: flex;
                flex-direction: column;
                justify-content: center;
                padding: 3rem 2.5rem;
            }
            @media (max-width: 900px) {
                .auth-split-card { flex-direction: column; min-height: unset; width: 98vw; }
                .auth-split-left, .auth-split-right { width: 100%; min-width: 0; padding: 2rem 1.2rem; }
                .auth-split-left { border-radius: 24px 24px 0 0; }
                .auth-split-right { border-radius: 0 0 24px 24px; }
            }
            @media (max-width: 600px) {
                .auth-split-card { border-radius: 0; }
                .auth-split-left, .auth-split-right { padding: 1.2rem 0.5rem; }
            }
        </style>
    </head>
    <body>
        {{ $slot }}
    </body>
</html> 