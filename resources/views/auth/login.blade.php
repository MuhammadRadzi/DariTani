@extends('layouts.guest')

@section('title', 'Masuk - DariTani.co.id')
@section('panel_eyebrow', 'Portal Pembeli & Petani')
@section('panel_heading', 'Hasil Tani Segar Malino, Langsung dari Kebun.')
@section('panel_description', 'Masuk untuk memesan sayur segar langsung dari petani Malino, memantau pesanan, atau mengelola katalog kebun Anda.')

@section('content')
<div>
    {{-- Header --}}
    <div class="mb-7">
        <h1 class="text-2xl sm:text-[26px] font-semibold tracking-tight text-slate-900">
            Masuk ke DariTani
        </h1>
        <p class="mt-1.5 text-sm text-slate-600">
            Gunakan email dan password akun yang sudah terdaftar.
        </p>
    </div>

    <form
        method="POST"
        action="{{ route('login.submit') }}"
        x-data="{ showPassword: false, submitting: false }"
        @submit="submitting = true"
        class="space-y-5"
        novalidate
    >
        @csrf

        {{-- Email --}}
        <div>
            <label for="email_user" class="block text-sm font-medium text-slate-700 mb-1.5">
                Email
            </label>
            <input
                type="email"
                name="email_user"
                id="email_user"
                value="{{ old('email_user') }}"
                placeholder="email@example.com"
                autocomplete="email"
                required
                autofocus
                aria-invalid="{{ $errors->has('email_user') ? 'true' : 'false' }}"
                @error('email_user') aria-describedby="email_user-error" @enderror
                class="w-full min-h-[44px] rounded-lg border bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-500 transition-colors focus:outline-none focus:ring-2 {{ $errors->has('email_user') ? 'border-red-500 focus:border-red-600 focus:ring-red-200' : 'border-slate-300 hover:border-slate-400 focus:border-brand-400 focus:ring-brand-200/50' }}"
            >
            @error('email_user')
                <p id="email_user-error" class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-700" role="alert">
                    <svg class="size-3.5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/>
                    </svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">
                Password
            </label>
            <div class="relative">
                <input
                    :type="showPassword ? 'text' : 'password'"
                    name="password"
                    id="password"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                    aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                    @error('password') aria-describedby="password-error" @enderror
                    class="w-full min-h-[44px] rounded-lg border bg-white pl-3.5 pr-12 py-2.5 text-sm text-slate-900 placeholder-slate-500 transition-colors focus:outline-none focus:ring-2 {{ $errors->has('password') ? 'border-red-500 focus:border-red-600 focus:ring-red-200' : 'border-slate-300 hover:border-slate-400 focus:border-brand-400 focus:ring-brand-200/50' }}"
                >
                <button
                    type="button"
                    @click="showPassword = !showPassword"
                    :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                    :aria-pressed="showPassword.toString()"
                    class="absolute inset-y-0 right-0 min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-r-lg text-slate-600 hover:text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-brand-400 transition-colors"
                >
                    <svg x-show="!showPassword" class="size-[18px]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                    <svg x-show="showPassword" x-cloak class="size-[18px]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/>
                        <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/>
                        <path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/>
                        <path d="m2 2 20 20"/>
                    </svg>
                </button>
            </div>
            @error('password')
                <p id="password-error" class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-700" role="alert">
                    <svg class="size-3.5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/>
                    </svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        {{-- Submit --}}
        <button
            type="submit"
            :disabled="submitting"
            class="w-full min-h-[46px] inline-flex items-center justify-center gap-2 rounded-lg bg-brand-400 hover:bg-brand-500 active:bg-brand-500 disabled:opacity-70 px-5 py-2.5 text-sm sm:text-base font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-400 transition-colors"
        >
            <svg x-show="submitting" x-cloak class="size-4 animate-spin" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
            </svg>
            <span x-text="submitting ? 'Memproses...' : 'Masuk'">Masuk</span>
        </button>

        {{-- Divider --}}
        <div class="relative pt-1">
            <div class="absolute inset-0 flex items-center" aria-hidden="true">
                <div class="w-full border-t border-slate-200"></div>
            </div>
            <div class="relative flex justify-center text-xs">
                <span class="bg-white px-3 text-slate-600">atau</span>
            </div>
        </div>

        {{-- Link ke register --}}
        <p class="text-center text-sm text-slate-600">
            Belum punya akun?
            <a href="{{ route('register') }}"
               class="inline-block py-1 font-semibold text-brand-400 hover:text-brand-500 underline underline-offset-4 rounded focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-400 transition-colors">
                Daftar sekarang
            </a>
        </p>
    </form>
</div>
@endsection
