<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DariTani.co.id')</title>
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="font-sans antialiased bg-[#FAFDF6] text-slate-800 selection:bg-brand-300 selection:text-white">
    <div class="min-h-screen grid lg:grid-cols-12">

        {{-- Left Panel: Visual & Brand Context (Desktop) --}}
        <aside class="hidden lg:flex lg:col-span-5 xl:col-span-6 lg:sticky lg:top-0 lg:h-screen relative overflow-hidden bg-brand-500 text-white flex-col justify-between p-10 xl:p-14" aria-label="Tentang DariTani">
            <img
                src="{{ asset('images/suasana_malino.jpg') }}"
                alt="Lahan kebun hortikultura di dataran tinggi Malino"
                width="1024"
                height="723"
                fetchpriority="high"
                decoding="async"
                class="absolute inset-0 w-full h-full object-cover object-center"
            >

            {{-- Dark botanical scrim for WCAG AA text readability over photo --}}
            <div class="absolute inset-0 bg-gradient-to-b from-brand-500/85 via-brand-500/75 to-[#162208]/95" aria-hidden="true"></div>

            {{-- Top brand bar --}}
            <div class="relative z-10 flex items-center justify-between gap-4">
                <a href="{{ route('home') }}"
                   class="inline-flex items-center rounded-lg focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand-100"
                   aria-label="Beranda DariTani">
                    <x-logo variant="full" class="h-9 w-auto text-white" />
                </a>
                <span class="text-xs font-medium text-white/85">
                    Malino, Kab. Gowa
                </span>
            </div>

            {{-- Middle brand copy --}}
            <div class="relative z-10 my-auto py-10 max-w-lg">
                <p class="text-sm font-medium text-brand-100 mb-3">
                    @yield('panel_eyebrow', 'Katalog Hasil Tani Digital')
                </p>
                <p class="text-3xl xl:text-4xl font-semibold leading-tight tracking-tight text-white mb-4">
                    @yield('panel_heading', 'Hasil Tani Segar Malino, Langsung dari Kebun.')
                </p>
                <p class="text-sm xl:text-base text-white/85 leading-relaxed mb-8">
                    @yield('panel_description', 'Menghubungkan petani hortikultura Malino langsung dengan pelaku usaha Horeka, pedagang, dan pembeli di Makassar tanpa perantara.')
                </p>

                {{-- Flat editorial points (no nested boxes) --}}
                <dl class="border-t border-white/20 pt-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <dt class="text-sm font-semibold text-white">Panen Langsung Petani</dt>
                        <dd class="mt-1 text-xs leading-relaxed text-white/80">
                            Kualitas terjaga dengan harga transparan langsung dari kebun.
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-semibold text-white">Satu Akun, Akses Mudah</dt>
                        <dd class="mt-1 text-xs leading-relaxed text-white/80">
                            Belanja hasil tani atau ajukan pendaftaran sebagai mitra petani.
                        </dd>
                    </div>
                </dl>
            </div>

            {{-- Footer --}}
            <div class="relative z-10 flex items-center justify-between text-xs text-white/80 pt-4 border-t border-white/15">
                <span>&copy; {{ date('Y') }} DariTani.co.id</span>
                <span>Hortikultura Malino &middot; Makassar</span>
            </div>
        </aside>

        {{-- Right Panel: Form Area --}}
        <div class="lg:col-span-7 xl:col-span-6 flex flex-col min-h-screen bg-white lg:bg-[#FAFDF6]">
            {{-- Top bar --}}
            <header class="w-full px-5 sm:px-8 pt-4 sm:pt-5 flex items-center justify-between gap-4">
                <a href="{{ route('home') }}"
                   class="lg:hidden inline-flex items-center min-h-[44px] rounded-lg focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-400"
                   aria-label="Beranda DariTani">
                    <x-logo variant="full" class="h-7 w-auto text-brand-500" />
                </a>

                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-2 min-h-[44px] rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 hover:border-brand-300 hover:text-brand-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-400 transition-colors">
                    <svg class="size-4 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6"/>
                    </svg>
                    <span>Kembali ke Beranda</span>
                </a>
            </header>

            {{-- Main Form Container --}}
            <main class="flex-1 flex items-center justify-center px-5 sm:px-8 py-4 sm:py-6">
                <div class="w-full max-w-[430px] lg:bg-white lg:rounded-2xl lg:border lg:border-slate-200/90 lg:shadow-sm lg:px-8 lg:py-7">
                    @yield('content')
                </div>
            </main>

            {{-- Mobile footer --}}
            <footer class="lg:hidden px-5 pb-6 text-center text-xs text-slate-600">
                &copy; {{ date('Y') }} DariTani.co.id &middot; Hasil Tani Segar Malino
            </footer>
        </div>
    </div>
</body>
</html>
