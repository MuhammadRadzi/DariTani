<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#23330E">
    <title>@yield('title') — DariTani</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            background: #F5FAEE;
            color: #1e293b;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }
        main {
            width: min(100%, 560px);
            padding: 40px 32px;
            text-align: center;
            background: #fff;
            border: 1px solid #dbe7c8;
            border-radius: 24px;
            box-shadow: 0 20px 45px rgba(35, 51, 14, .10);
        }
        .brand {
            color: #527820;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: .14em;
            text-transform: uppercase;
        }
        .code {
            margin: 18px 0 4px;
            color: #6EA12B;
            font-size: clamp(64px, 16vw, 96px);
            font-weight: 900;
            line-height: 1;
        }
        h1 { margin: 8px 0 12px; color: #23330E; font-size: clamp(26px, 6vw, 36px); }
        p { margin: 0 auto 28px; max-width: 44ch; color: #475569; line-height: 1.65; }
        .actions { display: flex; flex-wrap: wrap; gap: 12px; justify-content: center; }
        a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 46px;
            padding: 0 22px;
            border-radius: 999px;
            font-weight: 700;
            text-decoration: none;
        }
        .primary { background: #527820; color: #fff; }
        .primary:hover { background: #23330E; }
        .secondary { border: 1px solid #b7d18d; color: #527820; background: #fff; }
        .secondary:hover { background: #F5FAEE; }
    </style>
</head>
<body>
    <main>
        <div class="brand">DariTani</div>
        <div class="code">@yield('code')</div>
        <h1>@yield('heading')</h1>
        <p>@yield('message')</p>
        <div class="actions">
            @yield('actions')
        </div>
    </main>
</body>
</html>
