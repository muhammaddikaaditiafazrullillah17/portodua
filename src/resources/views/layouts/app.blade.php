<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="description"
        content="Website portfolio Laravel Livewire dengan admin panel Filament v3."
    >

    <title>{{ config('app.name', 'Portfolio') }}</title>

    @livewireStyles

    <style>
        :root {
            --bg-main: #020617;
            --bg-soft: #0f172a;
            --bg-card: #111827;
            --bg-card-soft: #1f2937;
            --text-main: #e5e7eb;
            --text-muted: #94a3b8;
            --primary: #38bdf8;
            --primary-hover: #7dd3fc;
            --primary-dark: #0369a1;
            --border: #334155;
            --success: #22c55e;
            --warning: #f59e0b;
            --danger: #ef4444;
            --radius: 22px;
            --shadow: 0 18px 60px rgba(0, 0, 0, 0.28);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background:
                radial-gradient(circle at top left, rgba(56, 189, 248, 0.16), transparent 34%),
                radial-gradient(circle at bottom right, rgba(59, 130, 246, 0.12), transparent 34%),
                linear-gradient(135deg, #020617, #0f172a);
            color: var(--text-main);
            line-height: 1.7;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input,
        textarea,
        select {
            font: inherit;
        }

        .container {
            width: min(1120px, 92%);
            margin: 0 auto;
        }

        .navbar {
            position: sticky;
            top: 0;
            z-index: 50;
            border-bottom: 1px solid rgba(51, 65, 85, 0.7);
            background: rgba(2, 6, 23, 0.84);
            backdrop-filter: blur(16px);
        }

        .navbar-inner {
            min-height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 22px;
            font-weight: 900;
            letter-spacing: -0.03em;
        }

        .brand-dot {
            width: 14px;
            height: 14px;
            border-radius: 999px;
            background: var(--primary);
            box-shadow: 0 0 24px rgba(56, 189, 248, 0.8);
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-link {
            padding: 10px 14px;
            border-radius: 999px;
            color: var(--text-muted);
            font-weight: 700;
            transition: 0.2s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            color: white;
            background: rgba(31, 41, 55, 0.95);
        }

        .main {
            min-height: calc(100vh - 150px);
            padding: 56px 0;
        }

        .hero {
            display: grid;
            grid-template-columns: 1.35fr 0.65fr;
            gap: 28px;
            align-items: center;
        }

        .hero-card {
            min-height: 100%;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            width: fit-content;
            padding: 7px 12px;
            border: 1px solid rgba(56, 189, 248, 0.28);
            border-radius: 999px;
            background: rgba(56, 189, 248, 0.08);
            color: var(--primary);
            font-size: 13px;
            font-weight: 800;
        }

        .badge-soft {
            border-color: var(--border);
            background: rgba(15, 23, 42, 0.85);
            color: var(--text-muted);
        }

        .title {
            margin: 18px 0;
            font-size: clamp(38px, 6vw, 68px);
            line-height: 1.05;
            letter-spacing: -0.07em;
        }

        .page-title {
            margin: 18px 0;
            font-size: clamp(34px, 5vw, 58px);
            line-height: 1.08;
            letter-spacing: -0.06em;
        }

        .subtitle {
            max-width: 760px;
            margin: 0 0 28px;
            color: var(--text-muted);
            font-size: 20px;
        }

        .section {
            margin-top: 64px;
        }

        .section-header {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 24px;
        }

        .section-title {
            margin: 0;
            font-size: 32px;
            line-height: 1.2;
            letter-spacing: -0.04em;
        }

        .section-desc {
            margin: 8px 0 0;
            color: var(--text-muted);
        }

        .card {
            border: 1px solid rgba(51, 65, 85, 0.86);
            border-radius: var(--radius);
            background: rgba(17, 24, 39, 0.88);
            box-shadow: var(--shadow);
            padding: 24px;
        }

        .card h1,
        .card h2,
        .card h3 {
            letter-spacing: -0.035em;
        }

        .grid {
            display: grid;
            gap: 20px;
        }

        .grid-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .grid-3 {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .btn-group {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 46px;
            padding: 12px 18px;
            border: 0;
            border-radius: 14px;
            background: var(--primary);
            color: #082f49;
            font-weight: 900;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .btn:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
        }

        .btn-outline {
            border: 1px solid var(--border);
            background: transparent;
            color: var(--text-main);
        }

        .btn-outline:hover {
            background: var(--bg-card-soft);
            color: white;
        }

        .btn-danger {
            background: rgba(239, 68, 68, 0.15);
            color: #fecaca;
            border: 1px solid rgba(239, 68, 68, 0.4);
        }

        .text-muted {
            color: var(--text-muted);
        }

        .mt-auto {
            margin-top: auto;
        }

        .info-list {
            display: grid;
            gap: 16px;
            margin-top: 18px;
        }

        .info-item {
            display: grid;
            gap: 4px;
        }

        .info-label {
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .info-value {
            margin: 0;
            font-weight: 800;
        }

        .skill-list {
            display: grid;
            gap: 15px;
        }

        .skill-item {
            display: grid;
            gap: 8px;
        }

        .skill-top {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            font-size: 14px;
        }

        .progress {
            width: 100%;
            height: 10px;
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 999px;
            background: #020617;
        }

        .progress-bar {
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--primary), #60a5fa);
        }

        .project-card {
            display: flex;
            flex-direction: column;
            gap: 15px;
            min-height: 100%;
        }

        .project-title {
            margin: 0;
            font-size: 22px;
            line-height: 1.25;
        }

        .project-desc {
            margin: 0;
            color: var(--text-muted);
        }

        .tag-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .tag {
            display: inline-flex;
            align-items: center;
            padding: 6px 10px;
            border: 1px solid var(--border);
            border-radius: 999px;
            background: rgba(2, 6, 23, 0.7);
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 800;
        }

        .filter-row {
            display: grid;
            grid-template-columns: 1fr 230px auto;
            gap: 12px;
            margin-bottom: 24px;
        }

        .form-grid {
            display: grid;
            gap: 18px;
        }

        .form-group {
            display: grid;
            gap: 8px;
        }

        .form-label {
            color: var(--text-main);
            font-weight: 800;
        }

        .form-control {
            width: 100%;
            min-height: 48px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: rgba(2, 6, 23, 0.76);
            color: var(--text-main);
            outline: none;
            padding: 12px 14px;
            transition: 0.2s ease;
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.1);
        }

        .error {
            color: #fca5a5;
            font-size: 13px;
            font-weight: 700;
        }

        .alert-success {
            padding: 14px 16px;
            border: 1px solid rgba(34, 197, 94, 0.45);
            border-radius: 16px;
            background: rgba(34, 197, 94, 0.12);
            color: #bbf7d0;
            font-weight: 800;
        }

        .empty-state {
            padding: 44px 24px;
            text-align: center;
        }

        .article-content {
            color: var(--text-muted);
        }

        .article-content p {
            margin-top: 0;
        }

        .article-content strong {
            color: var(--text-main);
        }

        .pagination-wrapper {
            margin-top: 28px;
        }

        .footer {
            border-top: 1px solid rgba(51, 65, 85, 0.7);
            padding: 28px 0;
            color: var(--text-muted);
            text-align: center;
        }

        @media (max-width: 900px) {
            .hero,
            .grid-2,
            .grid-3,
            .filter-row {
                grid-template-columns: 1fr;
            }

            .navbar-inner {
                align-items: flex-start;
                flex-direction: column;
                padding: 18px 0;
            }

            .nav-menu {
                flex-wrap: wrap;
            }

            .section-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 520px) {
            .main {
                padding: 36px 0;
            }

            .card {
                padding: 20px;
            }

            .title,
            .page-title {
                letter-spacing: -0.045em;
            }

            .nav-link {
                padding: 9px 11px;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <div class="container navbar-inner">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-dot"></span>
                <span>Portfolio</span>
            </a>

            <div class="nav-menu">
                <a
                    href="{{ route('home') }}"
                    class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                >
                    Home
                </a>

                <a
                    href="{{ route('projects.index') }}"
                    class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}"
                >
                    Projects
                </a>

                <a
                    href="{{ route('contact') }}"
                    class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                >
                    Contact
                </a>

                <a
                    href="/admin"
                    class="nav-link"
                    target="_blank"
                >
                    Admin
                </a>
            </div>
        </div>
    </nav>

    <main class="main">
        <div class="container">
            {{ $slot }}
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            &copy; {{ date('Y') }} Portfolio Laravel Livewire. Built with Laravel, Filament v3, Livewire, Blade, MariaDB, Docker.
        </div>
    </footer>

    @livewireScripts
</body>
</html>