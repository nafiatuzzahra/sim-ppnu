<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('pondok.nama_lengkap', 'Pondok Pesantren Nadhrotul Ulum'))</title>
    <meta name="description" content="{{ config('pondok.tagline') }} - {{ config('pondok.nama_lengkap') }}">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}" onerror="this.onerror=null;this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🕌</text></svg>'">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --color-primary: {{ config('pondok.warna_tema.primary', '#14532d') }};
            --color-primary-hover: {{ config('pondok.warna_tema.primary_hover', '#166534') }};
            --color-accent: {{ config('pondok.warna_tema.accent', '#b45309') }};
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    @include('public.partials.navbar')

    <main class="flex-grow">
        @yield('content')
    </main>

    @include('public.partials.footer')

    @stack('scripts')
</body>
</html>

