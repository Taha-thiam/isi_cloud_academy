<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ISI Cloud Academy')</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
    <style>
        :root {
            --bg: #f5f7ff;
            --bg2: #ffffff;
            --bg3: #eef1fb;
            --card: #ffffff;
            --border: rgba(0,0,0,0.07);
            --border2: rgba(0,0,0,0.12);
            --text: #0d1225;
            --text2: #4a526e;
            --text3: #8a93b8;
            --uahb: #1e40af;
            --uahb2: #1a37a0;
            --orange: #f97316;
            --blue: #2563eb;
            --green: #16a34a;
            --red: #dc2626;
            --amber: #d97706;
            --purple: #7c3aed;
            --shadow: 0 1px 3px rgba(0,0,0,0.07), 0 1px 2px rgba(0,0,0,0.04);
            --shadow-md: 0 4px 6px rgba(0,0,0,0.06);
            --r: 14px;
            --rs: 9px;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            font-size: 14.5px;
            line-height: 1.6;
        }
        #app {
            display: flex;
            min-height: 100vh;
        }
        .main {
            margin-left: 245px;
            flex: 1;
        }
        .screen {
            padding: 1.75rem;
            animation: fadeUp .2s ease;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .card {
            background: #fff;
            border: 1.5px solid var(--border);
            border-radius: var(--r);
            padding: 1.25rem;
            box-shadow: var(--shadow);
        }
        .card-title {
            font-size: 11px;
            font-weight: 700;
            color: var(--text2);
            text-transform: uppercase;
            letter-spacing: 1.2px;
            margin-bottom: 1rem;
        }
        .sec-title {
            font-size: 22px;
            font-weight: 800;
            margin-bottom: .3rem;
            letter-spacing: -.3px;
        }
        .sec-sub {
            font-size: 13px;
            color: var(--text2);
            margin-bottom: 1.5rem;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.25rem;
            margin-bottom: 1.25rem;
        }
        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
        }
        .grid-4 {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .btn {
            padding: 9px 18px;
            border-radius: var(--rs);
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            border: 1.5px solid transparent;
            transition: all .15s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }
        .btn-primary {
            background: linear-gradient(135deg, #1e40af, #f97316);
            color: #fff;
            border: none;
            box-shadow: 0 2px 8px rgba(30,64,175,0.25);
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #1a37a0, #ea580c);
            transform: translateY(-1px);
        }
        .btn-secondary {
            background: #fff;
            border-color: var(--border2);
            color: var(--text);
            box-shadow: var(--shadow);
        }
        .btn-secondary:hover {
            background: var(--bg3);
            border-color: #8a93b8;
        }
        .btn-danger {
            background: #fff5f5;
            border-color: #fca5a5;
            color: var(--red);
        }
        .btn-sm {
            padding: 5px 12px;
            font-size: 12px;
        }
        .empty {
            text-align: center;
            padding: 3rem;
            color: var(--text3);
        }
        .empty-ico {
            font-size: 36px;
            margin-bottom: .75rem;
        }
        .empty-txt {
            font-size: 13px;
            line-height: 1.6;
        }
        @media (max-width: 900px) {
            .main { margin-left: 0; }
            .grid-4 { grid-template-columns: 1fr 1fr; }
            .grid-3 { grid-template-columns: 1fr; }
            .grid-2 { grid-template-columns: 1fr; }
        }
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-thumb { background: #c5cce8; border-radius: 3px; }
    </style>
    @stack('styles')
</head>
<body>
<div id="app">
    @include('components.sidebar')

    <main class="main">
        @include('components.topbar')

        @include('components.alert')

        <div class="screen">
            @yield('content')
        </div>
    </main>
</div>

@stack('scripts')
</body>
</html>
