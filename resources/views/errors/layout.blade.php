<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Error') - IJIMDS</title>
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            background: #f6f7f9;
            color: #222;
            font-family: 'Segoe UI', 'Inter', Arial, sans-serif;
        }
        .error-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f6f7f9;
        }
        .error-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.07);
            padding: 2.5rem 2.5rem 2rem 2.5rem;
            max-width: 400px;
            width: 100%;
            text-align: center;
            border: 1px solid #e5e7eb;
        }
        .error-code {
            font-size: 4rem;
            font-weight: 700;
            color: #888;
            margin-bottom: 0.5rem;
            letter-spacing: 2px;
        }
        .error-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
        }
        .error-message {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 1.5rem;
        }
        .error-actions {
            margin-top: 1.5rem;
        }
        .error-btn {
            display: inline-block;
            padding: 0.5rem 1.5rem;
            background: #e5e7eb;
            color: #222;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            text-decoration: none;
            transition: background 0.2s;
        }
        .error-btn:hover {
            background: #d1d5db;
        }
        @media (max-width: 500px) {
            .error-card { padding: 1.5rem 0.5rem; }
            .error-code { font-size: 2.5rem; }
        }
    </style>
</head>
<body>
<div class="error-container">
    <div class="error-card">
        <div class="error-code">@yield('code', 'Error')</div>
        <div class="error-title">@yield('title', 'Something went wrong')</div>
        <div class="error-message">@yield('message', 'An unexpected error occurred.')</div>
        <div class="error-actions">
            <a href="/" class="error-btn">Go to Homepage</a>
        </div>
    </div>
</div>
</body>
</html>
