<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DariTani.co.id — Katalog Hasil Tani Malino untuk Pelaku Usaha Makassar</title>
    <meta name="description" content="DariTani.co.id mempertemukan petani hortikultura Malino, Kabupaten Gowa langsung dengan pelaku usaha Horeka dan pedagang di Makassar melalui katalog digital & informasi kontak langsung — tanpa perantara, gratis untuk petani.">
    <meta name="keywords" content="DariTani, DariTani.co.id, petani Malino, sayur Malino, kentang Malino, katalog hasil tani, Horeka Makassar, pedagang sayur Makassar">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <meta name="theme-color" content="#23330E">
    @php
        $canonicalUrl = rtrim((string) config('app.url', 'http://localhost'), '/') . '/';
        $socialImageUrl = rtrim((string) config('app.url', 'http://localhost'), '/') . '/images/Petani1.jpg';
        $pageTitle = 'DariTani.co.id — Katalog Hasil Tani Malino untuk Pelaku Usaha Makassar';
        $pageDescription = 'DariTani.co.id mempertemukan petani hortikultura Malino, Kabupaten Gowa langsung dengan pelaku usaha Horeka dan pedagang di Makassar melalui katalog digital & informasi kontak langsung — tanpa perantara, gratis untuk petani.';
    @endphp
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="DariTani">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $socialImageUrl }}">
    <meta property="og:image:width" content="720">
    <meta property="og:image:height" content="509">
    <meta property="og:image:alt" content="Petani memanen hasil pertanian di lahan dataran tinggi Malino">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $socialImageUrl }}">
    <meta name="twitter:image:alt" content="Petani memanen hasil pertanian di lahan dataran tinggi Malino">

    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'WebSite',
                    '@id' => $canonicalUrl . '#website',
                    'url' => $canonicalUrl,
                    'name' => 'DariTani',
                    'description' => $pageDescription,
                    'inLanguage' => 'id-ID',
                ],
                [
                    '@type' => 'WebPage',
                    '@id' => $canonicalUrl . '#webpage',
                    'url' => $canonicalUrl,
                    'name' => $pageTitle,
                    'description' => $pageDescription,
                    'isPartOf' => ['@id' => $canonicalUrl . '#website'],
                    'primaryImageOfPage' => [
                        '@type' => 'ImageObject',
                        'url' => $socialImageUrl,
                        'width' => 720,
                        'height' => 509,
                    ],
                    'inLanguage' => 'id-ID',
                ],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>

    <!-- Font Awesome / CDN Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
        .glass-card {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #6EA12B; border-radius: 4px; }
        .reveal {
            opacity: 0;
            transform: translateY(32px);
            transition: opacity 650ms cubic-bezier(0.22, 1, 0.36, 1), transform 650ms cubic-bezier(0.22, 1, 0.36, 1);
        }
        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
        .reveal-delay-1 { transition-delay: 120ms; }
    </style>
</head>
<body class="font-sans text-slate-800 bg-white antialiased selection:bg-brand-300 selection:text-white">

    <div class="bg-gradient-to-b from-[#F5FAEE] via-[#F5FAEE] to-white pt-4">
    <!-- Main Navigation Bar -->
    <header x-data="{ hidden: false, hovering: false, lastY: 0, mobileOpen: false }"
            @scroll.window="const y = window.scrollY; hidden = y > 90 && y > lastY && !hovering && !mobileOpen; lastY = y;"
            @mousemove.window="if ($event.clientY < 80) hidden = false;"
            @mouseenter="hovering = true; hidden = false;"
            @mouseleave="hovering = false; if (window.scrollY > 90 && !mobileOpen) hidden = true;"
            @click.outside="mobileOpen = false"
            :class="hidden ? '-translate-y-24 opacity-0 pointer-events-none' : 'translate-y-0 opacity-100'"
            class="fixed top-4 inset-x-0 flex flex-wrap md:justify-start md:flex-nowrap z-50 w-full transition-all duration-300 ease-out before:absolute before:inset-0 before:max-w-5xl before:mx-2 lg:before:mx-auto before:rounded-[26px] before:bg-white/95 before:backdrop-blur-md before:border before:border-slate-200/80 before:shadow-sm">
        <nav class="relative max-w-5xl w-full flex flex-wrap md:flex-nowrap basis-full items-center justify-between py-2 ps-5 pe-2.5 md:py-1 mx-2 lg:mx-auto"
             aria-label="Navigasi utama">
            <div class="flex items-center">
                <a href="#beranda" class="flex-none rounded-md text-xl inline-block font-semibold focus:outline-none focus:opacity-80" aria-label="DariTani">
                    <x-logo variant="full" class="h-8 w-auto text-brand-500" />
                </a>
            </div>

            <!-- Right Button Group -->
            <div class="flex items-center gap-2 md:order-3">
                @auth
                    <a href="{{ Auth::user()->role === 'farmer' ? route('kebun-saya.index') : (Auth::user()->role === 'admin' ? route('admin.categories.index') : route('user.index')) }}"
                       class="hidden sm:inline-flex py-2 px-3 items-center text-sm font-medium text-slate-700 hover:text-brand-400 focus:outline-none transition-colors">
                        {{ Auth::user()->role === 'farmer' ? 'Kebun Saya' : 'Portal Saya' }}
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="hidden sm:inline-flex py-2 px-3 items-center text-sm font-medium text-slate-700 hover:text-brand-400 focus:outline-none transition-colors">
                        Masuk
                    </a>
                @endauth

                <a href="#katalog"
                   class="py-2 px-4 inline-flex items-center gap-x-2 text-sm font-medium text-nowrap rounded-full bg-brand-400 text-white hover:bg-brand-500 focus:outline-none focus:bg-brand-500 transition-colors">
                    Lihat Katalog
                </a>

                <div class="md:hidden">
                    <button type="button"
                            @click="mobileOpen = !mobileOpen"
                            :aria-expanded="mobileOpen.toString()"
                            aria-controls="floating-navbar-collapse"
                            aria-label="Toggle navigasi"
                            class="size-9 flex justify-center items-center text-sm font-semibold rounded-full bg-white border border-slate-200 text-slate-800 hover:bg-slate-100 focus:outline-none">
                        <svg x-show="!mobileOpen" class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="3" x2="21" y1="6" y2="6" />
                            <line x1="3" x2="21" y1="12" y2="12" />
                            <line x1="3" x2="21" y1="18" y2="18" />
                        </svg>
                        <svg x-show="mobileOpen" x-cloak class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Collapsible Nav Links -->
            <div id="floating-navbar-collapse"
                 x-show="mobileOpen"
                 x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="basis-full grow md:!block md:w-auto md:basis-auto md:order-2 md:pe-4">
                <div class="py-3 md:py-0 pe-2.5 md:pe-0 flex flex-col md:flex-row md:items-center md:justify-end gap-y-1 md:gap-y-0 md:gap-x-6 mt-2 md:mt-0 border-t border-slate-200/80 md:border-t-0">
                    <a href="#beranda" @click="mobileOpen = false" class="py-2 md:py-4 text-sm text-slate-700 hover:text-brand-400 focus:outline-none focus:text-brand-400 transition-colors">
                        Beranda
                    </a>

                    <a href="#katalog" @click="mobileOpen = false" class="py-2 md:py-4 text-sm text-slate-700 hover:text-brand-400 focus:outline-none focus:text-brand-400 transition-colors">
                        Katalog
                    </a>

                    <!-- Tentang Dropdown -->
                    <div class="relative"
                         x-data="{ open: false }"
                         @mouseenter="if (window.innerWidth >= 768) open = true"
                         @mouseleave="if (window.innerWidth >= 768) open = false"
                         @click.outside="open = false">
                        <button type="button"
                                @click="open = !open"
                                :aria-expanded="open.toString()"
                                aria-haspopup="menu"
                                class="w-full md:w-auto py-2 md:py-4 flex items-center justify-between md:justify-start gap-1 text-sm text-slate-700 hover:text-brand-400 focus:outline-none focus:text-brand-400 transition-colors">
                            <span>Tentang</span>
                            <svg class="shrink-0 size-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div x-show="open"
                             x-cloak
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 translate-y-1"
                             role="menu"
                             class="md:absolute md:top-full md:left-0 md:w-52 md:bg-white md:border md:border-slate-200/80 md:rounded-2xl md:shadow-lg md:p-1.5 ps-3 space-y-0.5 z-50">
                            <a href="#tentang" @click="open = false; mobileOpen = false" class="flex items-center gap-x-2 py-2 px-3 rounded-xl text-sm text-slate-700 hover:bg-slate-100 hover:text-brand-400 focus:outline-none">
                                Tentang Kami
                            </a>
                            <a href="#fitur" @click="open = false; mobileOpen = false" class="flex items-center gap-x-2 py-2 px-3 rounded-xl text-sm text-slate-700 hover:bg-slate-100 hover:text-brand-400 focus:outline-none">
                                Keunggulan
                            </a>
                            <a href="#cara-kerja" @click="open = false; mobileOpen = false" class="flex items-center gap-x-2 py-2 px-3 rounded-xl text-sm text-slate-700 hover:bg-slate-100 hover:text-brand-400 focus:outline-none">
                                Cara Kerja
                            </a>
                            <a href="#faq" @click="open = false; mobileOpen = false" class="flex items-center gap-x-2 py-2 px-3 rounded-xl text-sm text-slate-700 hover:bg-slate-100 hover:text-brand-400 focus:outline-none">
                                FAQ
                            </a>
                        </div>
                    </div>

                    <a href="#kemitraan" @click="mobileOpen = false" class="py-2 md:py-4 text-sm text-slate-700 hover:text-brand-400 focus:outline-none focus:text-brand-400 transition-colors">
                        Mitra Petani
                    </a>

                    @guest
                        <a href="{{ route('login') }}" @click="mobileOpen = false" class="sm:hidden py-2 text-sm font-medium text-brand-400">
                            Masuk
                        </a>
                    @else
                        <a href="{{ Auth::user()->role === 'farmer' ? route('kebun-saya.index') : (Auth::user()->role === 'admin' ? route('admin.categories.index') : route('user.index')) }}"
                           @click="mobileOpen = false"
                           class="sm:hidden py-2 text-sm font-medium text-brand-400">
                            {{ Auth::user()->role === 'farmer' ? 'Kebun Saya' : 'Portal Saya' }}
                        </a>
                    @endguest
                </div>
            </div>
        </nav>
    </header>

    <!-- HERO SECTION -->
    <section id="beranda" class="pt-24 pb-14 lg:pt-28 lg:pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

                <!-- Left Hero Content -->
                <div class="lg:col-span-6 space-y-6 text-left reveal" data-reveal-hero>
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-brand-500">
                        Katalog Hasil Tani Malino, Kab. Gowa
                    </p>

                    <h1 class="font-bold text-4xl sm:text-5xl lg:text-[3.25rem] text-slate-900 leading-[1.1] tracking-tight">
                        Hasil Panen Segar <span class="text-brand-400">Petani Malino</span> untuk Usaha Makassar
                    </h1>

                    <p class="text-slate-600 text-base sm:text-lg leading-relaxed max-w-[52ch]">
                        Terhubung langsung dengan petani hortikultura Gowa tanpa tengkulak. Cek stok, harga kebun, dan kontak WhatsApp petani.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <a href="#katalog"
                           class="inline-flex items-center justify-center gap-2.5 font-semibold text-white bg-brand-400 hover:bg-brand-500 px-7 py-3.5 rounded-2xl shadow-sm active:scale-[0.98] transition-all">
                            <span>Lihat Katalog Petani</span>
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                        <a href="#cara-kerja"
                           class="inline-flex items-center justify-center font-semibold text-slate-800 bg-white border border-slate-300 hover:border-brand-400 px-6 py-3.5 rounded-2xl active:scale-[0.98] transition-all">
                            Cara Kerja
                        </a>
                    </div>
                </div>

                <!-- Right Hero Photography -->
                <div class="lg:col-span-6 reveal reveal-delay-1" data-reveal-hero>
                    <div class="rounded-2xl overflow-hidden shadow-lg border border-slate-200/80 bg-slate-100">
                        <img src="{{ asset('images/Petani1.jpg') }}"
                             alt="Lahan pertanian dataran tinggi Malino dengan petani memanen sayuran segar"
                             class="w-full h-[160px] sm:h-[240px] lg:h-[360px] object-cover">
                    </div>
                </div>

            </div>
        </div>
    </section>
    </div>

    <!-- STATS COUNTER BAR -->
    <section class="bg-white border-y border-slate-200/80 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 reveal">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div class="px-4 md:border-r md:border-slate-200">
                    <div class="text-brand-400 text-3xl sm:text-4xl font-extrabold font-heading mb-1">{{ $stats['products'] }}</div>
                    <div class="text-xs font-medium uppercase tracking-wider text-slate-500">Produk Tersedia</div>
                </div>
                <div class="px-4 md:border-r md:border-slate-200">
                    <div class="text-slate-900 text-3xl sm:text-4xl font-extrabold font-heading mb-1">{{ $stats['farms'] }}</div>
                    <div class="text-xs font-medium uppercase tracking-wider text-slate-500">Kebun Mitra Aktif</div>
                </div>
                <div class="px-4 md:border-r md:border-slate-200">
                    <div class="text-brand-400 text-3xl sm:text-4xl font-extrabold font-heading mb-1">{{ $stats['categories'] }}</div>
                    <div class="text-xs font-medium uppercase tracking-wider text-slate-500">Kategori Komoditas</div>
                </div>
                <div class="px-4">
                    <div class="text-slate-900 text-3xl sm:text-4xl font-extrabold font-heading mb-1">Direct WA</div>
                    <div class="text-xs font-medium uppercase tracking-wider text-slate-500">Kontak Tanpa Perantara</div>
                </div>
            </div>
        </div>
    </section>

    <!-- KEUNGGULAN SECTION (01-04 Editorial Grid) -->
    <section id="fitur" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-12 space-y-3 reveal">
                <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-900 tracking-tight">
                    Mengapa Memilih <span class="text-brand-400">DariTani?</span>
                </h2>
                <p class="text-slate-600 text-base leading-relaxed">
                    Empat fungsi utama katalog digital yang menghubungkan hasil panen Malino langsung ke pelaku usaha Makassar.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 reveal">
                <div class="relative p-7 rounded-2xl bg-slate-50/70 border border-slate-200/80 hover:border-brand-300 transition-colors">
                    <span class="absolute top-4 right-5 font-heading font-extrabold text-4xl text-slate-200/80 select-none">01</span>
                    <div class="w-11 h-11 rounded-xl bg-brand-400/10 text-brand-400 flex items-center justify-center text-lg mb-5">
                        <i class="fa-solid fa-wheat-awn"></i>
                    </div>
                    <h3 class="font-heading font-bold text-lg text-slate-900 mb-2">Katalog Produk Segar</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Info komoditas, estimasi harga kebun per kg, stok, dan lokasi panen diperbarui berkala.
                    </p>
                </div>

                <div class="relative p-7 rounded-2xl bg-slate-50/70 border border-slate-200/80 hover:border-brand-300 transition-colors">
                    <span class="absolute top-4 right-5 font-heading font-extrabold text-4xl text-slate-200/80 select-none">02</span>
                    <div class="w-11 h-11 rounded-xl bg-brand-400/10 text-brand-400 flex items-center justify-center text-lg mb-5">
                        <i class="fa-solid fa-address-card"></i>
                    </div>
                    <h3 class="font-heading font-bold text-lg text-slate-900 mb-2">Profil Kebun Transparan</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Setiap petani mitra punya profil kebun sendiri sehingga asal komoditas jelas dan tepercaya.
                    </p>
                </div>

                <div class="relative p-7 rounded-2xl bg-slate-50/70 border border-slate-200/80 hover:border-brand-300 transition-colors">
                    <span class="absolute top-4 right-5 font-heading font-extrabold text-4xl text-slate-200/80 select-none">03</span>
                    <div class="w-11 h-11 rounded-xl bg-brand-400/10 text-brand-400 flex items-center justify-center text-lg mb-5">
                        <i class="fa-brands fa-whatsapp"></i>
                    </div>
                    <h3 class="font-heading font-bold text-lg text-slate-900 mb-2">Kontak Direct WhatsApp</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Klik Hubungi Petani untuk langsung terhubung ke WhatsApp petani tanpa perantara tengkulak.
                    </p>
                </div>

                <div class="relative p-7 rounded-2xl bg-slate-50/70 border border-slate-200/80 hover:border-brand-300 transition-colors">
                    <span class="absolute top-4 right-5 font-heading font-extrabold text-4xl text-slate-200/80 select-none">04</span>
                    <div class="w-11 h-11 rounded-xl bg-brand-400/10 text-brand-400 flex items-center justify-center text-lg mb-5">
                        <i class="fa-solid fa-hand-holding-heart"></i>
                    </div>
                    <h3 class="font-heading font-bold text-lg text-slate-900 mb-2">Gratis untuk Petani</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Petani menampilkan komoditas dan menerima inkuiri pasokan HOREKA tanpa biaya platform.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT SECTION -->
    <section id="tentang" class="py-20 bg-slate-50 border-t border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-6 relative reveal">
                    <div class="rounded-2xl overflow-hidden shadow-lg border border-slate-200 bg-white">
                        <img src="{{ asset('images/petani2.jpg') }}"
                             alt="Keranjang hasil panen sayuran segar petani Malino"
                             loading="lazy" decoding="async"
                             class="w-full h-[360px] object-cover">
                    </div>
                    <div class="hidden sm:block absolute -bottom-6 -right-4 w-56 rounded-2xl overflow-hidden shadow-xl border-4 border-white bg-white">
                        <img src="{{ asset('images/suasana_malino.jpg') }}"
                             alt="Petani mitra DariTani di Malino"
                             loading="lazy" decoding="async"
                             class="w-full h-36 object-cover">
                    </div>
                </div>

                <div class="lg:col-span-6 space-y-5 reveal reveal-delay-1">
                    <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-900 leading-tight">
                        Rantai Pasok Adil untuk Petani Malino dan Pelaku Usaha Makassar
                    </h2>
                    <p class="text-slate-600 leading-relaxed">
                        Petani di Malino, Kabupaten Gowa kerap menghadapi rantai distribusi panjang yang menekan harga jual di tingkat kebun, sementara pembeli HOREKA di Makassar kesulitan mendapat pasokan segar yang konsisten.
                    </p>
                    <p class="text-slate-600 leading-relaxed">
                        <strong>DariTani.co.id</strong> hadir sebagai e-catalog digital: pelaku usaha dapat melihat komoditas, estimasi harga per kg, dan ketersediaan stok, lalu menghubungi petani langsung via WhatsApp untuk negosiasi pasokan.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <div class="flex items-start gap-3 p-4 rounded-2xl bg-white border border-slate-200">
                            <i class="fa-solid fa-address-book text-brand-400 text-lg mt-0.5"></i>
                            <div>
                                <h4 class="font-bold text-sm text-slate-900">Kontak Direct Petani</h4>
                                <p class="text-xs text-slate-500 mt-0.5">Negosiasi langsung tanpa perantara tengkulak.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 p-4 rounded-2xl bg-white border border-slate-200">
                            <i class="fa-solid fa-boxes-stacked text-brand-400 text-lg mt-0.5"></i>
                            <div>
                                <h4 class="font-bold text-sm text-slate-900">Stok &amp; Harga Kebun</h4>
                                <p class="text-xs text-slate-500 mt-0.5">Pantau estimasi harga per kg dan sisa stok langsung dari petani.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CARA KERJA SECTION -->
    <section id="cara-kerja" class="py-20 bg-white border-t border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-12 space-y-3 reveal">
                <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-900 tracking-tight">
                    Cara Kerja E-Catalog DariTani
                </h2>
                <p class="text-slate-600 text-base leading-relaxed">
                    Direktori katalog untuk mempertemukan pembeli HOREKA langsung dengan petani mitra Malino dalam empat langkah.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 reveal">
                <div class="p-6 rounded-2xl bg-white border border-slate-200">
                    <span class="inline-block text-xs font-bold text-brand-400 bg-brand-400/10 px-2.5 py-1 rounded-full mb-4">Langkah 1</span>
                    <h3 class="font-bold text-base text-slate-900 mb-2">Jelajahi Katalog</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">Lihat komoditas segar petani Malino, lokasi kebun, dan estimasi harga per kg.</p>
                </div>

                <div class="p-6 rounded-2xl bg-white border border-slate-200">
                    <span class="inline-block text-xs font-bold text-brand-400 bg-brand-400/10 px-2.5 py-1 rounded-full mb-4">Langkah 2</span>
                    <h3 class="font-bold text-base text-slate-900 mb-2">Pilih Komoditas</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">Klik Hubungi Petani pada komoditas yang dibutuhkan untuk menyiapkan pesan inkuiri.</p>
                </div>

                <div class="p-6 rounded-2xl bg-white border border-slate-200">
                    <span class="inline-block text-xs font-bold text-brand-400 bg-brand-400/10 px-2.5 py-1 rounded-full mb-4">Langkah 3</span>
                    <h3 class="font-bold text-base text-slate-900 mb-2">Terhubung via WhatsApp</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">Buka percakapan langsung ke WhatsApp petani mitra dengan detail komoditas terisi.</p>
                </div>

                <div class="p-6 rounded-2xl bg-white border border-slate-200">
                    <span class="inline-block text-xs font-bold text-brand-400 bg-brand-400/10 px-2.5 py-1 rounded-full mb-4">Langkah 4</span>
                    <h3 class="font-bold text-base text-slate-900 mb-2">Negosiasi Direct</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">Sepakati kuantitas, harga adil, dan jadwal pengiriman langsung bersama petani.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- PRODUCE CATALOG SECTION -->
    <section id="katalog" class="py-20 bg-slate-50 border-t border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10 reveal">
                <div class="space-y-2">
                    <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-900 tracking-tight">
                        Katalog Komoditas Hasil Panen Malino
                    </h2>
                    <p class="text-slate-600 text-base max-w-2xl">
                        Pilih komoditas sesuai kebutuhan usaha Anda, lalu hubungi petani mitra langsung via WhatsApp.
                    </p>
                </div>
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-brand-400 hover:text-brand-500 shrink-0">
                    <span>Masuk Portal Katalog</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            </div>

            <!-- Category Filter Tabs -->
            <div class="flex flex-wrap items-center gap-2.5 mb-10" id="category-tabs">
                <button onclick="filterCatalog('all', this)" class="category-btn active px-5 py-2.5 rounded-full font-semibold text-sm bg-brand-400 text-white shadow-sm transition-all">
                    Semua Produk
                </button>
                @foreach ($categories as $cat)
                    <button onclick="filterCatalog('cat-{{ $cat->id_category }}', this)" class="category-btn px-5 py-2.5 rounded-full font-semibold text-sm bg-white text-slate-700 border border-slate-200 hover:border-brand-300 transition-all">
                        {{ $cat->name_category }}
                    </button>
                @endforeach
            </div>

            <!-- Product Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 reveal" id="product-grid">
                @forelse ($products as $product)
                    @php
                        $farm = $product->farm;
                        $farmer = $farm?->farmer;
                        $farmerName = $farmer?->user?->name_user ?? $farmer?->farm_name ?? 'Petani Mitra';
                        $farmLocation = $farm?->location ?? 'Malino, Kab. Gowa';
                        $farmDisplayName = $farm?->name_farm ? $farm->name_farm . ' (' . $farmLocation . ')' : $farmLocation;
                        $waDigits = preg_replace('/\D+/', '', $farmer?->whatsapp_number ?? '');
                        if (str_starts_with($waDigits, '0')) {
                            $waDigits = '62' . substr($waDigits, 1);
                        } elseif (str_starts_with($waDigits, '8')) {
                            $waDigits = '62' . $waDigits;
                        }
                    @endphp
                    <div class="product-item cat-{{ $product->id_category }} bg-white rounded-2xl overflow-hidden border border-slate-200 hover:border-brand-300 hover:shadow-lg transition-all flex flex-col justify-between">
                        <div>
                            <div class="relative h-52 bg-slate-100 overflow-hidden group">
                                @if ($product->product_image)
                                    <img src="{{ asset('storage/' . $product->product_image) }}"
                                         alt="{{ $product->product_name }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-slate-100 text-brand-400">
                                        <i class="fa-solid fa-seedling text-5xl opacity-60"></i>
                                    </div>
                                @endif
                                <span class="absolute top-3.5 left-3.5 bg-brand-400 text-white text-[11px] font-bold px-3 py-1 rounded-full">
                                    {{ $product->category?->name_category ?? 'Komoditas' }}
                                </span>
                                @if ($product->stock_qty > 0)
                                    <span class="absolute top-3.5 right-3.5 bg-white/95 text-slate-700 text-[11px] font-semibold px-2.5 py-1 rounded-full border border-slate-200/80">
                                        Stok: {{ (int) $product->stock_qty }} kg
                                    </span>
                                @endif
                            </div>
                            <div class="p-5">
                                <div class="flex items-center gap-2 text-xs text-slate-500 mb-1.5">
                                    <i class="fa-solid fa-location-dot text-brand-400"></i>
                                    <span>{{ $farmLocation }}</span>
                                    <span>•</span>
                                    <span class="text-brand-500 font-semibold truncate">{{ $farm?->name_farm ?? 'Kebun Mitra' }}</span>
                                </div>
                                <h3 class="font-heading font-bold text-lg text-slate-900 mb-1">{{ $product->product_name }}</h3>
                                <p class="text-xs text-slate-500 line-clamp-2">
                                    {{ $product->description ?? 'Hasil tani segar berkualitas langsung dari kebun petani mitra di Malino.' }}
                                </p>
                            </div>
                        </div>
                        <div class="px-5 pb-5 pt-3 border-t border-slate-100 flex items-center justify-between gap-3">
                            <div>
                                <span class="text-[11px] text-slate-400 block">Estimasi Harga / kg</span>
                                <span class="font-heading font-extrabold text-lg text-slate-900">
                                    Rp {{ number_format($product->price_per_kg, 0, ',', '.') }}
                                </span>
                            </div>
                            <button type="button"
                                    onclick="openContactModal({{ json_encode($product->product_name) }}, {{ (int) $product->price_per_kg }}, {{ json_encode($farmDisplayName) }}, {{ json_encode($farmerName) }}, {{ json_encode($waDigits) }})"
                                    class="bg-brand-400 hover:bg-brand-500 text-white px-4 py-2.5 rounded-full transition-colors text-xs font-semibold flex items-center gap-2 shrink-0">
                                <i class="fa-brands fa-whatsapp text-sm"></i> Hubungi Petani
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-16 text-center bg-white rounded-2xl border border-dashed border-slate-200 p-8">
                        <i class="fa-solid fa-leaf text-4xl text-slate-300 mb-3 block"></i>
                        <p class="font-heading font-bold text-slate-700 text-base mb-1">Belum ada komoditas hasil panen</p>
                        <p class="text-xs text-slate-500">Komoditas segar dari petani mitra akan segera ditampilkan di sini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- FARMER PARTNERSHIP BENTO SECTION -->
    <section id="kemitraan" class="py-20 bg-white border-t border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-12 space-y-3 reveal">
                <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-900 tracking-tight">
                    Program Kemitraan Petani Malino
                </h2>
                <p class="text-slate-600 text-base">
                    Tampilkan profil kebun dan hasil panen secara gratis untuk menjangkau pelaku usaha HOREKA Makassar.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 reveal">
                <div class="lg:col-span-5 p-8 rounded-2xl bg-brand-500 text-white flex flex-col justify-between gap-8">
                    <div class="space-y-4">
                        <h3 class="font-heading font-bold text-2xl leading-snug">
                            Petani Menentukan Harga dan Bernegosiasi Langsung
                        </h3>
                        <ul class="space-y-2.5 text-sm text-white/90">
                            <li class="flex items-start gap-2.5"><i class="fa-solid fa-check text-brand-100 mt-1"></i><span>Gratis tanpa biaya pendaftaran atau potongan.</span></li>
                            <li class="flex items-start gap-2.5"><i class="fa-solid fa-check text-brand-100 mt-1"></i><span>Inkuiri pembeli masuk langsung ke WhatsApp Anda.</span></li>
                            <li class="flex items-start gap-2.5"><i class="fa-solid fa-check text-brand-100 mt-1"></i><span>Jangkau hotel, restoran, kafe, dan pedagang Makassar.</span></li>
                        </ul>
                    </div>
                    <div>
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2.5 font-semibold text-brand-500 bg-white hover:bg-slate-100 px-6 py-3 rounded-full transition-colors text-sm">
                            <span>Masuk Portal Petani</span>
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-4 flex flex-col gap-6">
                    <div class="flex-1 p-7 rounded-2xl bg-slate-50 border border-slate-200">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">Biaya Platform</p>
                        <p class="font-heading font-extrabold text-3xl text-slate-900 mb-2">Rp 0</p>
                        <p class="text-sm text-slate-600">Tidak ada biaya langganan maupun komisi per transaksi.</p>
                    </div>
                    <div class="flex-1 p-7 rounded-2xl bg-slate-50 border border-slate-200">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">Akses Pembeli</p>
                        <h4 class="font-heading font-bold text-lg text-slate-900 mb-1">Kontak Direct HOREKA</h4>
                        <p class="text-sm text-slate-600">Pembeli usaha menghubungi Anda langsung tanpa perantara.</p>
                    </div>
                </div>

                <div class="lg:col-span-3 p-7 rounded-2xl bg-brand-400 text-white flex flex-col justify-between gap-6">
                    <div>
                        <div class="w-11 h-11 rounded-xl bg-white/15 flex items-center justify-center text-lg mb-5">
                            <i class="fa-solid fa-store"></i>
                        </div>
                        <h4 class="font-heading font-bold text-xl mb-2">Kelola Kebun Mandiri</h4>
                        <p class="text-sm text-white/90 leading-relaxed">
                            Petani memperbarui profil kebun, daftar komoditas, estimasi harga per kg, dan stok kapan saja lewat dashboard kebun.
                        </p>
                    </div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-brand-100">Malino • Kab. Gowa</span>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ SECTION -->
    <section id="faq" class="py-20 bg-slate-50 border-t border-slate-200/70">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 reveal">
            <div class="text-center mb-12 space-y-2">
                <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-900 tracking-tight">
                    Pertanyaan yang Sering Diajukan
                </h2>
                <p class="text-slate-600 text-sm">Jawaban seputar penggunaan e-catalog dan kemitraan petani DariTani.co.id.</p>
            </div>

            <div class="space-y-3" id="faq-accordion">
                <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
                    <button onclick="toggleFaq(this)" class="w-full p-5 text-left font-bold text-slate-900 flex justify-between items-center gap-4 hover:text-brand-400 transition-colors">
                        <span>Bagaimana cara menghubungi petani di DariTani.co.id?</span>
                        <i class="fa-solid fa-chevron-down text-sm text-slate-400 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-5 pb-5 text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                        Pilih komoditas yang Anda butuhkan di Katalog, lalu klik Hubungi Petani. Anda akan langsung terhubung ke WhatsApp petani mitra untuk menanyakan stok, harga, dan sampel produk.
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
                    <button onclick="toggleFaq(this)" class="w-full p-5 text-left font-bold text-slate-900 flex justify-between items-center gap-4 hover:text-brand-400 transition-colors">
                        <span>Apakah DariTani.co.id memfasilitasi transaksi pembayaran atau pengiriman?</span>
                        <i class="fa-solid fa-chevron-down text-sm text-slate-400 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-5 pb-5 text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                        Tidak. DariTani.co.id berperan sebagai e-catalog penghubung kontak; seluruh kesepakatan harga, pembayaran, dan pengiriman dilakukan langsung antara pembeli HOREKA dan petani via WhatsApp.
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
                    <button onclick="toggleFaq(this)" class="w-full p-5 text-left font-bold text-slate-900 flex justify-between items-center gap-4 hover:text-brand-400 transition-colors">
                        <span>Apakah ada biaya untuk petani yang mendaftar?</span>
                        <i class="fa-solid fa-chevron-down text-sm text-slate-400 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-5 pb-5 text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                        Tidak ada. Petani Malino dapat menampilkan profil kebun dan komoditasnya secara gratis tanpa biaya pendaftaran maupun potongan.
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
                    <button onclick="toggleFaq(this)" class="w-full p-5 text-left font-bold text-slate-900 flex justify-between items-center gap-4 hover:text-brand-400 transition-colors">
                        <span>Apakah pelaku HOREKA bisa bernegosiasi pasokan rutin?</span>
                        <i class="fa-solid fa-chevron-down text-sm text-slate-400 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-5 pb-5 text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                        Bisa. Pelaku usaha Hotel, Restoran, dan Cafe di Makassar dapat berdiskusi langsung dengan petani mitra via WhatsApp untuk menyepakati jadwal pasokan rutin.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CALL TO ACTION BANNER -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 reveal">
            <div class="rounded-2xl bg-brand-500 p-8 sm:p-12 text-white flex flex-col lg:flex-row items-center justify-between gap-8">
                <div class="space-y-3 text-center lg:text-left">
                    <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-white leading-tight">
                        Siap Terhubung Langsung dengan Petani Malino?
                    </h2>
                    <p class="text-white/80 text-sm sm:text-base max-w-xl">
                        Jelajahi katalog hasil panen segar untuk usaha Anda, atau masuk ke portal untuk mengelola kebun mitra Anda.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 shrink-0">
                    <a href="#katalog" class="text-center font-semibold text-brand-500 bg-white hover:bg-slate-100 px-7 py-3.5 rounded-full transition-colors text-sm">
                        Lihat Katalog Petani
                    </a>
                    <a href="{{ route('login') }}" class="text-center font-semibold text-white bg-brand-400 hover:bg-brand-300 px-7 py-3.5 rounded-full transition-colors text-sm">
                        Masuk Portal Petani
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-slate-950 text-slate-400 pt-14 pb-10 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-10 border-b border-slate-800">
                <div class="space-y-3">
                    <a href="#beranda" class="inline-flex items-center">
                        <x-logo variant="full" class="h-8 w-auto text-brand-100" />
                    </a>
                    <p class="text-xs text-slate-400 leading-relaxed max-w-xs">
                        Katalog digital penghubung petani hortikultura Malino, Kabupaten Gowa dengan pelaku usaha HOREKA dan pedagang Makassar.
                    </p>
                </div>

                <div class="space-y-3">
                    <h4 class="font-heading font-bold text-xs text-white uppercase tracking-wider">Navigasi</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="#beranda" class="hover:text-brand-200 transition-colors">Beranda</a></li>
                        <li><a href="#fitur" class="hover:text-brand-200 transition-colors">Keunggulan</a></li>
                        <li><a href="#tentang" class="hover:text-brand-200 transition-colors">Tentang Kami</a></li>
                        <li><a href="#katalog" class="hover:text-brand-200 transition-colors">Katalog Produk</a></li>
                        <li><a href="#cara-kerja" class="hover:text-brand-200 transition-colors">Cara Kerja</a></li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <h4 class="font-heading font-bold text-xs text-white uppercase tracking-wider">Kemitraan</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="#kemitraan" class="hover:text-brand-200 transition-colors">Program Kemitraan</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-brand-200 transition-colors">Masuk Portal</a></li>
                        <li><a href="{{ route('privacy') }}" class="hover:text-brand-200 transition-colors">Kebijakan Privasi</a></li>
                        <li><a href="{{ route('terms') }}" class="hover:text-brand-200 transition-colors">Syarat &amp; Ketentuan</a></li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <h4 class="font-heading font-bold text-xs text-white uppercase tracking-wider">Wilayah & Kontak</h4>
                    <ul class="space-y-2 text-xs">
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-location-dot text-brand-200 mt-0.5"></i>
                            <span>Malino, Kabupaten Gowa – Sulawesi Selatan</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-envelope text-brand-200"></i>
                            <span>support@daritani.co.id</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 text-xs text-slate-500 text-center sm:text-left">
                <p>&copy; 2026 DariTani.co.id. Program Produk Kreatif dan Kewirausahaan — SMKIT Ibnul Qayyim Makassar.</p>
            </div>
        </div>
    </footer>

    <!-- CONTACT PETANI MODAL POPUP -->
    <div id="contact-modal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-sm items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative animate-in fade-in zoom-in duration-200">
            <button onclick="closeContactModal()" class="absolute top-5 right-5 text-slate-400 hover:text-slate-700 w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl bg-brand-100 text-brand-400 flex items-center justify-center text-lg">
                    <i class="fa-brands fa-whatsapp"></i>
                </div>
                <div>
                    <h3 class="font-heading font-bold text-lg text-slate-900">Hubungi Petani Mitra</h3>
                    <p class="text-xs text-slate-500">Terhubung langsung ke WhatsApp petani tanpa perantara</p>
                </div>
            </div>

            <form onsubmit="submitContact(event)" class="space-y-4">
                <div class="p-4 rounded-2xl bg-brand-100 border border-brand-200">
                    <p class="text-xs text-brand-500 font-semibold" id="modal-product-name">Komoditas: -</p>
                    <p class="text-xs text-slate-600 font-medium mt-0.5" id="modal-farmer-name">Petani: -</p>
                    <p class="text-xs text-slate-500" id="modal-product-farm">Lokasi Kebun: -</p>
                    <p class="text-sm font-extrabold text-brand-500 mt-1" id="modal-product-price">-</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama / Nama Usaha HOREKA</label>
                    <input type="text" id="contact-name" required placeholder="Contoh: Budi (Restoran Melati Makassar)" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-brand-300">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pesan / Pertanyaan Pasokan</label>
                    <textarea id="contact-note" required rows="3" placeholder="Contoh: Halo Pak, saya ingin menanyakan ketersediaan stok 50 kg untuk kebutuhan rutin mingguan restoran kami." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-brand-300"></textarea>
                </div>

                <p class="text-[11px] text-slate-400 leading-relaxed">DariTani.co.id hanya menghubungkan kontak. Kesepakatan harga, pengiriman, dan transaksi dilakukan langsung bersama petani.</p>

                <button type="submit" class="w-full bg-brand-400 hover:bg-brand-500 text-white font-bold py-3.5 rounded-2xl shadow-lg shadow-brand-400/30 transition-all flex items-center justify-center gap-2">
                    <i class="fa-brands fa-whatsapp text-lg"></i>
                    <span>Hubungi via WhatsApp</span>
                </button>
            </form>
        </div>
    </div>

    <!-- TOAST NOTIFICATION CONTAINER -->
    <div id="toast" class="fixed bottom-6 right-6 z-50 hidden glass-card p-4 rounded-2xl shadow-2xl border-l-4 border-brand-300 max-w-sm items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-brand-100 text-brand-400 flex items-center justify-center text-lg shrink-0">
            <i class="fa-solid fa-check"></i>
        </div>
        <div>
            <h4 class="font-bold text-xs text-slate-900" id="toast-title">Berhasil</h4>
            <p class="text-[11px] text-slate-500" id="toast-msg">Aksi berhasil dilakukan.</p>
        </div>
    </div>

    <!-- JAVASCRIPT LOGIC -->
    <script>
        let currentProductName = '';
        let currentProductPrice = 0;
        let currentProductFarm = '';
        let currentFarmerName = '';
        let currentFarmerPhone = '';

        // First-load hero + scroll reveal animations
        setTimeout(() => {
            document.querySelectorAll('[data-reveal-hero]').forEach((el) => el.classList.add('is-visible'));
        }, 60);

        const revealObserver = new IntersectionObserver((entries, obs) => {
            entries.forEach((e) => {
                if (e.isIntersecting) {
                    e.target.classList.add('is-visible');
                    obs.unobserve(e.target);
                }
            });
        }, { threshold: 0, rootMargin: '0px 0px -60px 0px' });

        document.querySelectorAll('.reveal:not([data-reveal-hero])').forEach((el) => revealObserver.observe(el));

        // Category catalog filter
        function filterCatalog(category, btnElement) {
            const buttons = document.querySelectorAll('.category-btn');
            buttons.forEach(b => {
                b.classList.remove('bg-brand-400', 'text-white', 'shadow-sm');
                b.classList.add('bg-white', 'text-slate-700', 'border', 'border-slate-200', 'hover:border-brand-300');
            });
            btnElement.classList.remove('bg-white', 'text-slate-700', 'border', 'border-slate-200', 'hover:border-brand-300');
            btnElement.classList.add('bg-brand-400', 'text-white', 'shadow-sm');

            const items = document.querySelectorAll('.product-item');
            items.forEach(item => {
                if (category === 'all' || item.classList.contains(category)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        }

        // FAQ accordion toggle
        function toggleFaq(button) {
            const content = button.nextElementSibling;
            const icon = button.querySelector('i');

            if (content.classList.contains('hidden')) {
                content.classList.remove('hidden');
                icon.style.transform = 'rotate(180deg)';
            } else {
                content.classList.add('hidden');
                icon.style.transform = 'rotate(0deg)';
            }
        }

        // Contact Petani Modal Functions
        function openContactModal(name, price, farm, farmerName, phone) {
            currentProductName = name;
            currentProductPrice = parseInt(price);
            currentProductFarm = farm;
            currentFarmerName = farmerName;
            currentFarmerPhone = phone;

            document.getElementById('modal-product-name').innerText = 'Komoditas: ' + name;
            document.getElementById('modal-farmer-name').innerText = 'Petani: ' + farmerName;
            document.getElementById('modal-product-farm').innerText = 'Lokasi Kebun: ' + farm;
            document.getElementById('modal-product-price').innerText = 'Rp ' + currentProductPrice.toLocaleString('id-ID') + ' / kg (Estimasi)';
            document.getElementById('contact-name').value = '';
            document.getElementById('contact-note').value = '';
            const modal = document.getElementById('contact-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeContactModal() {
            const modal = document.getElementById('contact-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Builds a WhatsApp deep link pre-filled with inquiry note and
        // connects the buyer straight to the farmer's WhatsApp number.
        function submitContact(e) {
            e.preventDefault();
            if (!currentFarmerPhone) {
                closeContactModal();
                showToast('Nomor WhatsApp belum tersedia', 'Petani mitra belum mencantumkan nomor WhatsApp aktif.');
                return;
            }

            const name = document.getElementById('contact-name').value;
            const note = document.getElementById('contact-note').value;

            const message = 'Halo ' + currentFarmerName + ', saya ' + name + ' melihat profil komoditas Anda di katalog DariTani.co.id.\n\n' +
                'Komoditas: ' + currentProductName + ' (' + currentProductFarm + ')\n' +
                'Pesan / Inkuiri: ' + note;

            const waUrl = 'https://wa.me/' + currentFarmerPhone + '?text=' + encodeURIComponent(message);

            closeContactModal();
            showToast('Mengarahkan ke WhatsApp...', 'Anda akan terhubung langsung dengan petani mitra.');
            window.open(waUrl, '_blank', 'noopener,noreferrer');
        }

        // Toast Popup Helper
        let toastTimer = null;
        function showToast(title, msg) {
            const toast = document.getElementById('toast');
            document.getElementById('toast-title').innerText = title;
            document.getElementById('toast-msg').innerText = msg;

            toast.classList.remove('hidden');
            toast.classList.add('flex');

            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => {
                toast.classList.add('hidden');
                toast.classList.remove('flex');
            }, 4000);
        }
    </script>
</body>
</html>
