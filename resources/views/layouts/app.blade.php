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
</head>
<body class="text-on-surface">

    @if (!isset($hide_default_nav) || !$hide_default_nav)
        @include('layouts.navigation')
    @endif

    {{-- TopAppBar (solo cuando hay nav) --}}
    @if (!isset($hide_default_nav) || !$hide_default_nav)
    <header class="fixed top-0 right-0 h-20 bg-surface/80 backdrop-blur-xl z-40 flex items-center justify-between px-10 shadow-sm shadow-primary/5"
            style="left: 18rem;">
        <div>
            <h2 class="text-xl font-display font-black text-primary">@yield('titulo_panel', 'Panel Principal')</h2>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('profile.edit') }}" class="px-5 py-2 rounded-full border border-primary text-primary font-bold text-sm hover:bg-primary hover:text-white transition-all">
                <x-icon name="person" class="text-sm"></x-icon>
                {{ Auth::user()->name }}
            </a>
        </div>
    </header>
    @endif

    {{-- Main Content --}}
    <main class="min-h-screen pb-12" style="margin-left: 18rem; @if(isset($hide_default_nav) && $hide_default_nav) margin-left:0; @endif">
        <div class="pt-28 px-10 max-w-[1400px] mx-auto" style="@if(isset($hide_default_nav) && $hide_default_nav) padding-top:2rem; @endif">
            @yield('contenido')
            @yield('content')
        </div>
    </main>

    @stack('scripts')

    <script>
        document.querySelectorAll('button').forEach(btn => {
            btn.addEventListener('mousedown', () => btn.classList.add('scale-95'));
            btn.addEventListener('mouseup', () => btn.classList.remove('scale-95'));
            btn.addEventListener('mouseleave', () => btn.classList.remove('scale-95'));
        });
    </script>
</body>
</html>
