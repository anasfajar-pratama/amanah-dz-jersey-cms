<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {!! SEOMeta::generate() !!}
    {!! OpenGraph::generate() !!}
    {!! TwitterCard::generate() !!}
    {!! JsonLd::generate() !!}

    <title>{{ $settings->meta_title ?? $settings->site_name }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,700;1,900&family=Barlow:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    @if($settings->favicon)
    <link rel="icon" type="image/x-icon" href="{{ asset('storage/' . $settings->favicon) }}">
    @endif

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --orange: #f97316; --orange-dark: #ea6c0a; --green: #22c55e;
            --bg: #0c0c0c; --bg2: #141414; --bg3: #1a1a1a;
            --border: #2a2a2a; --text: #ffffff; --text-muted: #a0a0a0;
        }
        html { scroll-behavior: smooth; }
        body { font-family: 'Barlow', sans-serif; background-color: var(--bg); color: var(--text); overflow-x: hidden; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg); }
        ::-webkit-scrollbar-thumb { background: var(--orange); border-radius: 3px; }
        .container { max-width: 1140px; margin: 0 auto; padding: 0 24px; }
        .section { padding: 100px 0; }
        .section-label {
            display: flex; align-items: center; gap: 12px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 12px; font-weight: 700; letter-spacing: 0.15em;
            text-transform: uppercase; color: var(--orange); margin-bottom: 20px;
        }
        .section-label::before { content: ''; display: block; width: 28px; height: 2px; background: var(--orange); }
        h1, h2, h3, h4 { font-family: 'Barlow Condensed', sans-serif; line-height: 1.0; }
        .btn {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 14px 24px; font-family: 'Barlow Condensed', sans-serif;
            font-size: 15px; font-weight: 700; letter-spacing: 0.04em;
            text-transform: uppercase; text-decoration: none;
            cursor: pointer; border: none; transition: all 0.2s;
        }
        .btn-orange { background: var(--orange); color: #fff; }
        .btn-orange:hover { background: var(--orange-dark); }
        .btn-green { background: var(--green); color: #fff; }
        .btn-green:hover { background: #16a34a; }
        .btn-outline { background: transparent; color: #fff; border: 2px solid rgba(255,255,255,0.5); }
        .btn-outline:hover { border-color: #fff; }
    </style>

    @stack('styles')
</head>
<body>
    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <script>
        // Mobile menu toggle
        document.addEventListener('DOMContentLoaded', function() {
            const hamburger = document.getElementById('hamburger');
            const mobileMenu = document.getElementById('mobile-menu');
            if (hamburger && mobileMenu) {
                hamburger.addEventListener('click', function() {
                    mobileMenu.classList.toggle('open');
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
