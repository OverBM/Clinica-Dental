<!DOCTYPE html>
<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', config('app.name', 'Clinical Excellence'))</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        #bg-video {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1;
            filter: brightness(0.7);
            pointer-events: none;
        }
        body::after {
            content: "";
            position: fixed;
            inset: 0;
            z-index: 0;
            background: radial-gradient(closest-side, rgba(0,0,0,0.15), rgba(0,0,0,0.5));
            pointer-events: none;
        }
        .auth-layer {
            position: relative;
            z-index: 10;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 1.5rem;
            padding: 2rem 1rem;
        }
        .auth-card {
            backdrop-filter: blur(24px) saturate(120%);
            -webkit-backdrop-filter: blur(24px) saturate(120%);
            background: rgba(255, 255, 255, 0.8);
            border-radius: 1.5rem;
            box-shadow: 0px 20px 40px rgba(0, 29, 68, 0.06);
            padding: 2.5rem;
            width: 100%;
            max-width: 28rem;
        }
        .auth-card label {
            color: #191c1e;
            font-weight: 600;
            font-size: 0.875rem;
            display: block;
            margin-bottom: 0.25rem;
        }
        .auth-card input[type="email"],
        .auth-card input[type="password"],
        .auth-card input[type="text"] {
            width: 100%;
            padding: 0.75rem 1rem;
            border-radius: 0.75rem;
            border: 1px solid #e0e3e5;
            background: #f7f9fb;
            color: #191c1e;
            transition: all 0.2s ease;
        }
        .auth-card input:focus {
            border-color: #001d44;
            box-shadow: 0 0 0 3px rgba(0, 29, 68, 0.1);
            outline: none;
        }
        .auth-card input::placeholder {
            color: #737780;
        }
        .auth-card a {
            color: #004d99;
            text-decoration: underline;
        }
        .auth-card a:hover {
            color: #001d44;
        }
        .auth-card button[type="submit"] {
            background: linear-gradient(135deg, #001d44, #00326b);
            color: white;
            border-radius: 9999px;
            padding: 0.75rem 2rem;
            font-weight: 700;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .auth-card button[type="submit"]:hover {
            box-shadow: 0 4px 12px rgba(0, 29, 68, 0.3);
            transform: translateY(-1px);
        }
        .logo-auth {
            height: 120px;
            width: auto;
            filter: drop-shadow(0 0 14px rgba(0, 128, 128, 0.4));
            transition: transform 0.25s ease;
        }
        .logo-auth:hover {
            transform: scale(1.03);
        }
        @media (max-width: 640px) {
            .auth-card { padding: 1.5rem; }
            .logo-auth { height: 90px; }
        }
    </style>
</head>
<body class="font-body antialiased">

    <video id="bg-video" autoplay muted loop playsinline preload="metadata" poster="{{ asset('images/poster.jpg') }}">
        <source src="{{ asset('videos/fondo-login-1080p.webm') }}" type="video/webm">
        <source src="{{ asset('videos/fondo-login-1080p.mp4') }}" type="video/mp4">
    </video>

    <div class="auth-layer">
        <div class="flex justify-center">
            <img src="/images/logo.png" alt="Arte Dental" class="logo-auth" loading="lazy">
        </div>
        <div class="auth-card">
            {{ $slot }}
        </div>
    </div>

    @stack('scripts')
</body>
</html>
