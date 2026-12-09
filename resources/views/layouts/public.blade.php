{{-- Layout halaman publik. Variabel: $title (opsional), $transparentNav (default false). --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title.' — '.$brand['name'] : $brand['name'] }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    <meta name="theme-color" content="#000000">
    @fonts
    <script>document.documentElement.classList.add('reveal-ready');window.__revealTimer=setTimeout(function(){document.documentElement.classList.remove('reveal-ready')},4000);</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col">
    <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-sm focus:bg-black-soft focus:px-4 focus:py-2 focus:text-white">Lewati ke konten</a>
    <x-web.navbar :transparent="$transparentNav ?? false" />
    <main id="konten" class="flex-1">
        @yield('content')
    </main>
    <x-web.footer />
</body>
</html>
