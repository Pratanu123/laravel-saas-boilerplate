<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') · {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=ibm-plex-sans:400,500,600|ibm-plex-mono:400,500" rel="stylesheet" />
    <style>
        :root {
            --bg: #eef2ef;
            --bg-accent: #d9e4dc;
            --panel: #f7faf8;
            --ink: #14201a;
            --muted: #5c6b62;
            --line: #c5d2c9;
            --brand: #0f3d2e;
            --brand-soft: #1f6b4f;
            --warn: #8a4b12;
            --danger: #8b2430;
            --ok: #1f6b4f;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "IBM Plex Sans", sans-serif;
            color: var(--ink);
            background:
                radial-gradient(1200px 500px at 10% -10%, #cfe0d5 0%, transparent 55%),
                linear-gradient(180deg, var(--bg) 0%, #e7ece8 100%);
            min-height: 100vh;
        }
        a { color: var(--brand-soft); text-decoration: none; }
        a:hover { text-decoration: underline; }
        .shell { display: grid; grid-template-columns: 240px 1fr; min-height: 100vh; }
        .side {
            background: linear-gradient(180deg, #123628 0%, #0f3d2e 55%, #0b2f23 100%);
            color: #e8f2ec;
            padding: 1.5rem 1rem;
        }
        .brand {
            font-family: "IBM Plex Mono", monospace;
            font-weight: 500;
            letter-spacing: .04em;
            font-size: 1rem;
            margin: 0 0 1.5rem;
        }
        .nav a {
            display: block;
            color: #d7e8de;
            padding: .55rem .7rem;
            border-radius: .35rem;
            margin-bottom: .2rem;
            text-decoration: none;
        }
        .nav a:hover, .nav a.active { background: rgba(255,255,255,.08); color: #fff; }
        .main { padding: 1.5rem 2rem 2.5rem; }
        .top {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 1.25rem; gap: 1rem;
        }
        h1 { margin: 0; font-size: 1.55rem; letter-spacing: -.02em; }
        .muted { color: var(--muted); }
        .panel {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: .55rem;
            padding: 1rem 1.1rem;
        }
        .grid { display: grid; gap: 1rem; grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .stat strong { display: block; font-size: 1.6rem; margin-top: .35rem; font-family: "IBM Plex Mono", monospace; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: .65rem .4rem; border-bottom: 1px solid var(--line); font-size: .95rem; }
        th { color: var(--muted); font-weight: 500; font-size: .8rem; text-transform: uppercase; letter-spacing: .04em; }
        .btn {
            display: inline-block;
            border: 1px solid var(--brand);
            background: var(--brand);
            color: #fff;
            border-radius: .35rem;
            padding: .45rem .8rem;
            font-size: .9rem;
            cursor: pointer;
        }
        .btn.secondary { background: transparent; color: var(--brand); }
        .btn.warn { background: transparent; border-color: var(--warn); color: var(--warn); }
        .flash {
            background: #e5f3ea;
            border: 1px solid #b9d8c4;
            color: var(--ok);
            padding: .7rem .9rem;
            border-radius: .4rem;
            margin-bottom: 1rem;
        }
        .badge {
            display: inline-block;
            padding: .15rem .45rem;
            border-radius: .3rem;
            font-size: .75rem;
            font-family: "IBM Plex Mono", monospace;
            background: var(--bg-accent);
            color: var(--brand);
        }
        .badge.suspended { background: #f4e1e3; color: var(--danger); }
        .auth {
            min-height: 100vh; display: grid; place-items: center; padding: 1rem;
        }
        .auth-card {
            width: min(420px, 100%);
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: .65rem;
            padding: 1.5rem;
            box-shadow: 0 18px 40px rgba(20, 32, 26, .08);
        }
        label { display: block; font-size: .85rem; margin: .8rem 0 .3rem; color: var(--muted); }
        input[type=email], input[type=password], input[type=text] {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: .35rem;
            padding: .65rem .7rem;
            background: #fff;
            color: var(--ink);
        }
        .error { color: var(--danger); font-size: .85rem; margin-top: .75rem; }
        .pagination { margin-top: 1rem; display: flex; gap: .5rem; flex-wrap: wrap; }
        @media (max-width: 960px) {
            .shell { grid-template-columns: 1fr; }
            .side { padding: 1rem; }
            .nav { display: flex; flex-wrap: wrap; gap: .25rem; }
            .grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .main { padding: 1rem; }
        }
    </style>
</head>
<body>
@auth
<div class="shell">
    <aside class="side">
        <p class="brand">{{ config('app.name') }} / admin</p>
        <nav class="nav">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('admin.tenants.index') }}" class="{{ request()->routeIs('admin.tenants.*') ? 'active' : '' }}">Tenants</a>
            <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Users</a>
            <a href="{{ route('admin.billing.plans') }}" class="{{ request()->routeIs('admin.billing.plans') ? 'active' : '' }}">Plans</a>
            <a href="{{ route('admin.billing.subscriptions') }}" class="{{ request()->routeIs('admin.billing.subscriptions') ? 'active' : '' }}">Subscriptions</a>
            <a href="/docs/api" target="_blank" rel="noopener">API docs</a>
        </nav>
    </aside>
    <main class="main">
        <div class="top">
            <div>
                <h1>@yield('title')</h1>
                <div class="muted">@yield('subtitle')</div>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="btn secondary" type="submit">{{ auth()->user()->email }} · Sign out</button>
            </form>
        </div>
        @if (session('status'))
            <div class="flash">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>
</div>
@else
    @yield('content')
@endauth
</body>
</html>
