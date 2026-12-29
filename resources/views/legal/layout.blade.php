<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index, follow">
    <title>@yield('title') - DariTani</title>
    <meta name="description" content="@yield('description')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
</head>
<body class="min-h-screen bg-[#FAFDF6] font-sans text-slate-800 antialiased">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-4xl flex-wrap items-center justify-between gap-3 px-5 py-4 sm:px-8">
            <a href="{{ route('home') }}" class="inline-flex items-center rounded-lg focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand-400" aria-label="Beranda DariTani">
                <x-logo variant="full" class="h-8 w-auto text-brand-500" />
            </a>
            <nav class="flex flex-wrap items-center gap-2 text-sm font-medium" aria-label="Dokumen legal">
                <a href="{{ route('privacy') }}" class="rounded-lg px-3 py-2 text-slate-700 hover:bg-brand-100 hover:text-brand-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-400">Kebijakan Privasi</a>
                <a href="{{ route('terms') }}" class="rounded-lg px-3 py-2 text-slate-700 hover:bg-brand-100 hover:text-brand-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-400">Syarat &amp; Ketentuan</a>
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-4xl px-5 py-10 sm:px-8 sm:py-14">
        <article class="rounded-2xl border border-slate-200 bg-white px-5 py-8 shadow-sm sm:px-10 sm:py-10">
            @yield('content')
        </article>
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-4xl flex-col gap-2 px-5 py-6 text-sm text-slate-600 sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <p>&copy; {{ date('Y') }} DariTani</p>
            <p>Kontak: <a class="font-medium text-brand-400 underline underline-offset-4 hover:text-brand-500" href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></p>
        </div>
    </footer>
</body>
</html>
