<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - DariTani.co.id')</title>
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600&display=swap">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.2/src/regular/style.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="font-sans antialiased bg-white text-slate-900">
    <div class="max-w-md mx-auto min-h-screen relative pb-24">

        {{-- Top Navbar --}}
        <header class="sticky top-0 z-20 bg-white/95 backdrop-blur-md border-b border-slate-100 flex items-center justify-between gap-3 px-4 py-3"
                x-data="{ confirmLogout: false }">
            <div class="flex items-center gap-2.5 min-w-0">
                <x-logo variant="full" class="h-7 w-auto text-brand-500 shrink-0" />
                <span class="text-[11px] font-semibold uppercase tracking-wide px-2 py-0.5 rounded-full bg-brand-400/10 text-brand-400 shrink-0">
                    Admin
                </span>
            </div>

            <button
                type="button"
                @click="confirmLogout = true"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-600 hover:bg-red-50 px-3 py-1.5 rounded-full transition"
            >
                <i class="ph ph-sign-out text-base"></i>
                <span>Keluar</span>
            </button>

            {{-- Dialog konfirmasi logout --}}
            <div
                x-show="confirmLogout"
                x-cloak
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/45 px-6"
            >
                <div @click.outside="confirmLogout = false" class="w-full max-w-xs bg-white rounded-3xl shadow-xl p-5 text-center">
                    <p class="text-sm font-semibold text-slate-900 mb-1">Yakin mau keluar?</p>
                    <p class="text-xs text-slate-500 mb-4">Kamu perlu login lagi untuk membuka panel admin.</p>
                    <div class="flex gap-2">
                        <button
                            type="button"
                            @click="confirmLogout = false"
                            class="flex-1 h-10 text-xs font-semibold rounded-full border border-slate-200 text-slate-700 hover:bg-slate-50 transition"
                        >
                            Batal
                        </button>
                        <form method="POST" action="{{ route('logout') }}" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full h-10 text-xs font-semibold rounded-full bg-red-600 hover:bg-red-700 text-white transition">
                                Ya, Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        {{-- Konten halaman --}}
        <main class="px-4 pt-4">
            @yield('content')
        </main>

        {{-- Bottom nav admin (seirama dengan customer & farmer) --}}
        <nav aria-label="Navigasi Admin"
             class="fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-md bg-white/95 backdrop-blur-md border-t border-slate-200/80 shadow-[0_-2px_10px_rgba(15,23,42,0.06)] flex items-center justify-around px-6 py-2 z-20">
            <a href="{{ route('admin.categories.index') }}"
               class="flex flex-col items-center gap-0.5 py-1 px-4 rounded-2xl transition {{ request()->routeIs('admin.categories.*') ? 'text-brand-400 font-semibold' : 'text-slate-500 hover:text-slate-800' }}">
                <i class="ph ph-squares-four text-xl"></i>
                <span class="text-[11px]">Kategori</span>
            </a>

            <a href="{{ route('admin.pengajuan-petani.index') }}"
               class="flex flex-col items-center gap-0.5 py-1 px-4 rounded-2xl transition {{ request()->routeIs('admin.pengajuan-petani.*') ? 'text-brand-400 font-semibold' : 'text-slate-500 hover:text-slate-800' }}">
                <i class="ph ph-plant text-xl"></i>
                <span class="text-[11px]">Pengajuan</span>
            </a>
        </nav>
    </div>
</body>
</html>
