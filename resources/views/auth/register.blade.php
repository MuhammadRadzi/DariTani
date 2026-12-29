@extends('layouts.guest')

@section('title', 'Daftar - DariTani.co.id')
@section('panel_eyebrow', 'Bergabung dengan DariTani')
@section('panel_heading', 'Mulai Terhubung Langsung dengan Petani Malino.')
@section('panel_description', 'Daftar gratis dalam hitungan detik. Pesan hasil tani segar untuk kebutuhan rumah maupun usaha Horeka, atau ajukan diri sebagai mitra petani.')

@section('content')
<div>
    {{-- Header --}}
    <div class="mb-5">
        <h1 class="text-2xl sm:text-[26px] font-semibold tracking-tight text-slate-900">
            Buat akun DariTani
        </h1>
        <p class="mt-1 text-sm text-slate-600">
            Lengkapi data singkat di bawah untuk mulai berbelanja hasil tani.
        </p>
    </div>

    <form
        method="POST"
        action="{{ route('register.submit') }}"
        x-data="{
            showPassword: false,
            showConfirm: false,
            password: '',
            confirm: '',
            submitting: false,
            get hasMinLen() { return this.password.length >= 8; },
            get hasLetterAndNumber() { return /[a-zA-Z]/.test(this.password) && /[0-9]/.test(this.password); },
            get hasMixedOrSymbol() { return (/[a-z]/.test(this.password) && /[A-Z]/.test(this.password)) || /[^a-zA-Z0-9]/.test(this.password); },
            get score() {
                if (!this.password.length) return 0;
                let s = 1;
                if (this.hasMinLen) s++;
                if (this.hasLetterAndNumber) s++;
                if (this.hasMixedOrSymbol && this.hasMinLen) s++;
                return Math.min(s, 4);
            },
            get strengthLabel() {
                return ['', 'Lemah', 'Cukup', 'Bagus', 'Kuat'][this.score];
            },
            get strengthTextClass() {
                return [
                    'text-slate-600',
                    'text-red-700',
                    'text-amber-700',
                    'text-brand-400',
                    'text-brand-500'
                ][this.score];
            },
            barClass(index) {
                if (this.score < index) return 'bg-slate-200';
                return [
                    'bg-slate-200',
                    'bg-red-600',
                    'bg-amber-500',
                    'bg-brand-300',
                    'bg-brand-400'
                ][this.score];
            },
            get confirmMatches() {
                return this.confirm.length > 0 && this.password === this.confirm;
            }
        }"
        @submit="submitting = true"
        class="space-y-3.5"
        novalidate
    >
        @csrf

        {{-- Nama --}}
        <div>
            <label for="name_user" class="block text-sm font-medium text-slate-700 mb-1.5">
                Nama Lengkap
            </label>
            <input
                type="text"
                name="name_user"
                id="name_user"
                value="{{ old('name_user') }}"
                placeholder="Masukkan nama lengkap"
                autocomplete="name"
                required
                autofocus
                aria-invalid="{{ $errors->has('name_user') ? 'true' : 'false' }}"
                @error('name_user') aria-describedby="name_user-error" @enderror
                class="w-full min-h-[44px] rounded-lg border bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-500 transition-colors focus:outline-none focus:ring-2 {{ $errors->has('name_user') ? 'border-red-500 focus:border-red-600 focus:ring-red-200' : 'border-slate-300 hover:border-slate-400 focus:border-brand-400 focus:ring-brand-200/50' }}"
            >
            @error('name_user')
                <p id="name_user-error" class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-700" role="alert">
                    <svg class="size-3.5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/>
                    </svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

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
                    x-model="password"
                    placeholder="Minimal 8 karakter"
                    autocomplete="new-password"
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

            {{-- Password Strength Meter & Checklist --}}
            <div
                x-show="password.length > 0"
                x-cloak
                class="mt-2 rounded-lg bg-slate-50 border border-slate-200 px-3 py-2.5 space-y-2"
                aria-live="polite"
            >
                <div class="flex items-center justify-between text-xs">
                    <span class="text-slate-600">Kekuatan password</span>
                    <span class="font-semibold" :class="strengthTextClass" x-text="strengthLabel"></span>
                </div>
                <div class="grid grid-cols-4 gap-1.5" aria-hidden="true">
                    <div class="h-1.5 rounded-sm transition-colors" :class="barClass(1)"></div>
                    <div class="h-1.5 rounded-sm transition-colors" :class="barClass(2)"></div>
                    <div class="h-1.5 rounded-sm transition-colors" :class="barClass(3)"></div>
                    <div class="h-1.5 rounded-sm transition-colors" :class="barClass(4)"></div>
                </div>
                <ul class="flex flex-wrap gap-x-3 gap-y-1 text-xs">
                    <li class="flex items-center gap-1" :class="hasMinLen ? 'text-brand-400 font-medium' : 'text-slate-600'">
                        <svg class="size-3.5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path x-show="hasMinLen" d="M20 6 9 17l-5-5"/>
                            <circle x-show="!hasMinLen" cx="12" cy="12" r="8"/>
                        </svg>
                        <span>8+ karakter</span>
                    </li>
                    <li class="flex items-center gap-1" :class="hasLetterAndNumber ? 'text-brand-400 font-medium' : 'text-slate-600'">
                        <svg class="size-3.5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path x-show="hasLetterAndNumber" d="M20 6 9 17l-5-5"/>
                            <circle x-show="!hasLetterAndNumber" cx="12" cy="12" r="8"/>
                        </svg>
                        <span>Huruf &amp; angka</span>
                    </li>
                    <li class="flex items-center gap-1" :class="hasMixedOrSymbol ? 'text-brand-400 font-medium' : 'text-slate-600'">
                        <svg class="size-3.5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path x-show="hasMixedOrSymbol" d="M20 6 9 17l-5-5"/>
                            <circle x-show="!hasMixedOrSymbol" cx="12" cy="12" r="8"/>
                        </svg>
                        <span>Kapital/simbol</span>
                    </li>
                </ul>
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

        {{-- Konfirmasi Password --}}
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1.5">
                Konfirmasi Password
            </label>
            <div class="relative">
                <input
                    :type="showConfirm ? 'text' : 'password'"
                    name="password_confirmation"
                    id="password_confirmation"
                    x-model="confirm"
                    placeholder="Ulangi password"
                    autocomplete="new-password"
                    required
                    aria-invalid="{{ $errors->has('password_confirmation') ? 'true' : 'false' }}"
                    @error('password_confirmation') aria-describedby="password_confirmation-error" @enderror
                    class="w-full min-h-[44px] rounded-lg border bg-white pl-3.5 pr-12 py-2.5 text-sm text-slate-900 placeholder-slate-500 transition-colors focus:outline-none focus:ring-2 {{ $errors->has('password_confirmation') ? 'border-red-500 focus:border-red-600 focus:ring-red-200' : 'border-slate-300 hover:border-slate-400 focus:border-brand-400 focus:ring-brand-200/50' }}"
                >
                <button
                    type="button"
                    @click="showConfirm = !showConfirm"
                    :aria-label="showConfirm ? 'Sembunyikan konfirmasi password' : 'Tampilkan konfirmasi password'"
                    :aria-pressed="showConfirm.toString()"
                    class="absolute inset-y-0 right-0 min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-r-lg text-slate-600 hover:text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-brand-400 transition-colors"
                >
                    <svg x-show="!showConfirm" class="size-[18px]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                    <svg x-show="showConfirm" x-cloak class="size-[18px]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/>
                        <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/>
                        <path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/>
                        <path d="m2 2 20 20"/>
                    </svg>
                </button>
            </div>

            {{-- Live match status --}}
            <p
                x-show="confirm.length > 0"
                x-cloak
                aria-live="polite"
                class="mt-1.5 flex items-center gap-1.5 text-xs font-medium"
                :class="confirmMatches ? 'text-brand-400' : 'text-red-700'"
            >
                <svg x-show="confirmMatches" class="size-3.5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 6 9 17l-5-5"/>
                </svg>
                <svg x-show="!confirmMatches" class="size-3.5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/>
                </svg>
                <span x-text="confirmMatches ? 'Password cocok' : 'Konfirmasi password belum cocok'"></span>
            </p>

            @error('password_confirmation')
                <p id="password_confirmation-error" class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-700" role="alert">
                    <svg class="size-3.5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/>
                    </svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        {{-- Persetujuan legal --}}
        <div>
            <label for="legal_accepted" class="flex cursor-pointer items-start gap-3 rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-3 text-sm leading-6 text-slate-700">
                <input
                    type="checkbox"
                    name="legal_accepted"
                    id="legal_accepted"
                    value="1"
                    @checked(old('legal_accepted'))
                    aria-invalid="{{ $errors->has('legal_accepted') ? 'true' : 'false' }}"
                    @error('legal_accepted') aria-describedby="legal_accepted-error" @enderror
                    class="mt-1 size-4 shrink-0 rounded border-slate-300 text-brand-400 focus:ring-brand-300"
                >
                <span>
                    Saya menyetujui
                    <a href="{{ route('terms') }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-brand-400 underline underline-offset-4 hover:text-brand-500">Syarat &amp; Ketentuan</a>
                    dan
                    <a href="{{ route('privacy') }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-brand-400 underline underline-offset-4 hover:text-brand-500">Kebijakan Privasi</a>
                    DariTani.
                </span>
            </label>
            @error('legal_accepted')
                <p id="legal_accepted-error" class="mt-1.5 text-xs font-medium text-red-700" role="alert">{{ $message }}</p>
            @enderror
        </div>

        {{-- Submit --}}
        <button
            type="submit"
            :disabled="submitting"
            class="mt-1 w-full min-h-[46px] inline-flex items-center justify-center gap-2 rounded-lg bg-brand-400 hover:bg-brand-500 active:bg-brand-500 disabled:opacity-70 px-5 py-2.5 text-sm sm:text-base font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-400 transition-colors"
        >
            <svg x-show="submitting" x-cloak class="size-4 animate-spin" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
            </svg>
            <span x-text="submitting ? 'Mendaftarkan...' : 'Daftar Sekarang'">Daftar Sekarang</span>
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

        {{-- Link ke login --}}
        <p class="text-center text-sm text-slate-600">
            Sudah punya akun?
            <a href="{{ route('login') }}"
               class="inline-block py-1 font-semibold text-brand-400 hover:text-brand-500 underline underline-offset-4 rounded focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-400 transition-colors">
                Masuk di sini
            </a>
        </p>
    </form>
</div>
@endsection
