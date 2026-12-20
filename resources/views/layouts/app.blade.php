<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') - Warta Kampus</title>

    {{-- CSS bawaan proyek --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        body {
            background: #f8fafc;
            color: #0f172a;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            margin: 0;
        }

        .container {
            max-width: 1040px;
            margin: 0 auto;
            padding: 1.25rem 1.25rem 2.5rem;
        }

        .site-nav {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem 1.25rem;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 0.7rem 1.1rem;
            margin-bottom: 1.5rem;
        }

        .site-nav-left,
        .site-nav-right {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.4rem;
        }

        .nav-brand {
            font-size: 0.98rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: #0f172a;
            text-decoration: none;
            margin-right: 0.65rem;
            padding: 0.25rem 0;
        }

        .nav-link {
            font-size: 0.875rem;
            font-weight: 500;
            color: #475569;
            text-decoration: none;
            padding: 0.4rem 0.75rem;
            border-radius: 8px;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .nav-link:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        .nav-link.active {
            background: #0f172a;
            color: #ffffff;
        }

        .nav-btn-primary {
            font-size: 0.875rem;
            font-weight: 600;
            background: #0f172a;
            color: #ffffff;
            text-decoration: none;
            padding: 0.4rem 0.85rem;
            border-radius: 8px;
            border: 1px solid #0f172a;
            transition: opacity 0.15s ease;
        }

        .nav-btn-primary:hover {
            opacity: 0.88;
        }

        .nav-btn-logout {
            font-size: 0.84rem;
            font-weight: 500;
            background: transparent;
            color: #475569;
            border: 1px solid #cbd5e1;
            padding: 0.35rem 0.75rem;
            border-radius: 8px;
            cursor: pointer;
            transition: border-color 0.15s ease, color 0.15s ease, background 0.15s ease;
        }

        .nav-btn-logout:hover {
            border-color: #94a3b8;
            color: #0f172a;
            background: #f8fafc;
        }

        .nav-user {
            font-size: 0.84rem;
            color: #64748b;
            margin-right: 0.35rem;
        }

        .inline {
            display: inline;
            margin: 0;
        }

        .site-footer {
            margin-top: 2.5rem;
            padding-top: 1.25rem;
            border-top: 1px solid #e2e8f0;
            font-size: 0.82rem;
            color: #64748b;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        @include('partials.nav')

        <main>
            @yield('content')
        </main>

        <footer class="site-footer">
            &copy; {{ date('Y') }} Warta Kampus &middot; Portal Informasi &amp; Artikel
        </footer>
    </div>
</body>
</html>
