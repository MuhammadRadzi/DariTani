@extends('layouts.app')

@section('title', 'Edit Profil - DariTani.co.id')

@push('head')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.2/src/regular/style.css">
@endpush

@section('content')
    @php
        $hasFarmerInput = old('farm_name') !== null
            || old('farm_location') !== null
            || old('whatsapp_number') !== null
            || $errors->hasAny(['farm_name', 'farm_location', 'farm_description', 'whatsapp_number', 'farm_photo', 'pengajuan']);
    @endphp

    <div class="flex items-center gap-3 mb-5 pt-2">
        <a href="{{ route('user.index') }}" aria-label="Kembali"
           class="w-9 h-9 rounded-full border border-slate-200 bg-white hover:bg-slate-50 flex items-center justify-center text-slate-800 transition-colors">
            <i class="ph ph-caret-left text-lg"></i>
        </a>
        <div>
            <h1 class="text-lg font-semibold text-slate-900 leading-tight">Edit Profil</h1>
            <p class="text-xs text-slate-500">Kelola data pengiriman dan pengajuan mitra petani</p>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-5 rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3.5 text-sm text-emerald-800 flex items-start gap-2.5">
            <i class="ph ph-check-circle text-lg text-emerald-600 shrink-0 mt-0.5"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-5 rounded-2xl bg-red-50 border border-red-200 px-4 py-3.5 text-sm text-red-700 flex items-start gap-2.5">
            <i class="ph ph-warning-circle text-lg text-red-600 shrink-0 mt-0.5"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if ($errors->has('pengajuan'))
        <div class="mb-5 rounded-2xl bg-red-50 border border-red-200 px-4 py-3.5 text-sm text-red-700 flex items-start gap-2.5">
            <i class="ph ph-warning-circle text-lg text-red-600 shrink-0 mt-0.5"></i>
            <span>{{ $errors->first('pengajuan') }}</span>
        </div>
    @endif

    {{-- SECTION 1: PROFIL PEMBELI --}}
    <section class="rounded-3xl border border-slate-200/90 bg-white p-5 shadow-xs">
        <div class="mb-5">
            <h2 class="text-base font-semibold text-slate-900">Data Akun &amp; Pengiriman</h2>
            <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                Dipakai otomatis pada struk pesanan WhatsApp saat Anda checkout.
            </p>
        </div>

        <form method="POST" action="{{ route('user.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            {{-- Nama --}}
            <div class="space-y-1.5">
                <label for="name_user" class="block text-sm font-medium text-slate-800">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <i class="ph ph-user text-lg text-slate-400 absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input
                        type="text"
                        name="name_user"
                        id="name_user"
                        value="{{ old('name_user', $user->name_user) }}"
                        placeholder="Masukkan nama lengkap"
                        required
                        maxlength="100"
                        class="w-full rounded-full border border-slate-200 bg-white pl-11 pr-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-brand-400 focus:outline-none focus:ring-4 focus:ring-brand-300/15 transition"
                    >
                </div>
                @error('name_user')
                    <p class="text-xs text-red-600 pl-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email (read-only) --}}
            <div class="space-y-1.5">
                <label for="email_user" class="block text-sm font-medium text-slate-800">Email</label>
                <div class="relative">
                    <i class="ph ph-envelope-simple text-lg text-slate-400 absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input
                        type="email"
                        id="email_user"
                        value="{{ $user->email_user }}"
                        disabled
                        class="w-full rounded-full border border-slate-200 bg-slate-50 pl-11 pr-4 py-3 text-sm text-slate-500 cursor-not-allowed"
                    >
                </div>
                <p class="text-xs text-slate-500 pl-1">Email akun tidak dapat diubah.</p>
            </div>

            {{-- No. HP --}}
            <div class="space-y-1.5">
                <label for="phone" class="block text-sm font-medium text-slate-800">No. Telepon</label>
                <div class="relative">
                    <i class="ph ph-phone text-lg text-slate-400 absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input
                        type="tel"
                        name="phone"
                        id="phone"
                        value="{{ old('phone', $customer->phone) }}"
                        placeholder="0812xxxxxxxx"
                        maxlength="20"
                        class="w-full rounded-full border border-slate-200 bg-white pl-11 pr-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-brand-400 focus:outline-none focus:ring-4 focus:ring-brand-300/15 transition"
                    >
                </div>
                @error('phone')
                    <p class="text-xs text-red-600 pl-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Alamat Pengiriman --}}
            <div class="space-y-1.5">
                <label for="profile_address" class="block text-sm font-medium text-slate-800">Alamat Pengiriman</label>
                <div class="relative">
                    <i class="ph ph-map-pin text-lg text-slate-400 absolute left-4 top-3.5 pointer-events-none"></i>
                    <textarea
                        name="address"
                        id="profile_address"
                        rows="3"
                        maxlength="255"
                        placeholder="Nama jalan, nomor rumah, kelurahan, kecamatan, kota"
                        class="w-full rounded-2xl border border-slate-200 bg-white pl-11 pr-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-brand-400 focus:outline-none focus:ring-4 focus:ring-brand-300/15 transition resize-none"
                    >{{ $hasFarmerInput ? $customer->address : old('address', $customer->address) }}</textarea>
                </div>
                @if (! $hasFarmerInput)
                    @error('address')
                        <p class="text-xs text-red-600 pl-1">{{ $message }}</p>
                    @enderror
                @endif
            </div>

            <div class="pt-1">
                <button
                    type="submit"
                    class="w-full h-12 rounded-full bg-brand-400 hover:bg-brand-500 active:scale-[0.98] text-white text-sm font-semibold shadow-md shadow-brand-400/20 transition-all flex items-center justify-center gap-2"
                >
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </section>

    {{-- SECTION 2: PENGAJUAN JADI MITRA PETANI --}}
    <section id="pengajuan-petani" class="mt-6 mb-4">
        @if ($latestApplication && $latestApplication->isPending())
            {{-- STATE: PENDING --}}
            <div class="rounded-3xl border border-amber-200 bg-amber-50/70 p-5 space-y-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-amber-100 text-amber-800 flex items-center justify-center shrink-0">
                            <i class="ph ph-hourglass-medium text-xl"></i>
                        </div>
                        <div>
                            <span class="inline-block text-[11px] font-semibold uppercase tracking-wide text-amber-800 bg-amber-100 px-2.5 py-0.5 rounded-full">
                                Menunggu Verifikasi
                            </span>
                            <h2 class="text-base font-semibold text-slate-900 mt-1">Pengajuan Sedang Diperiksa</h2>
                        </div>
                    </div>
                </div>

                <p class="text-xs text-slate-600 leading-relaxed">
                    Data kebun Anda sudah masuk ke antrean verifikasi admin. Setelah disetujui, akun ini otomatis beralih ke dashboard Kebun Saya.
                </p>

                <div class="rounded-2xl bg-white border border-amber-200/80 p-4 space-y-2 text-xs text-slate-700">
                    <div class="flex justify-between gap-3">
                        <span class="text-slate-500">Nama Kebun</span>
                        <span class="font-semibold text-slate-900 text-right">{{ $latestApplication->farm_name }}</span>
                    </div>
                    <div class="flex justify-between gap-3">
                        <span class="text-slate-500">Lokasi</span>
                        <span class="font-medium text-slate-800 text-right">{{ $latestApplication->farm_location }}</span>
                    </div>
                    <div class="flex justify-between gap-3">
                        <span class="text-slate-500">WhatsApp</span>
                        <span class="font-medium text-slate-800 text-right">+{{ $latestApplication->whatsapp_number }}</span>
                    </div>
                    @if ($latestApplication->created_at)
                        <div class="flex justify-between gap-3 pt-1 border-t border-slate-100">
                            <span class="text-slate-500">Diajukan</span>
                            <span class="text-slate-600 text-right">{{ $latestApplication->created_at->format('d M Y, H:i') }}</span>
                        </div>
                    @endif
                </div>
            </div>

        @elseif ($latestApplication && $latestApplication->status === 'approved')
            {{-- STATE: APPROVED (fallback defensif jika masih berada di sesi customer) --}}
            <div class="rounded-3xl border border-emerald-200 bg-emerald-50/70 p-5 space-y-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                        <i class="ph ph-check-circle text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Akun Mitra Petani Aktif</h2>
                        <p class="text-xs text-slate-600">Pengajuan kebun {{ $latestApplication->farm_name }} telah disetujui.</p>
                    </div>
                </div>
                <a href="{{ route('kebun-saya.index') }}"
                   class="w-full h-11 rounded-full bg-brand-400 hover:bg-brand-500 text-white text-sm font-semibold flex items-center justify-center gap-2 transition">
                    <span>Buka Kebun Saya</span>
                    <i class="ph ph-arrow-right text-base"></i>
                </a>
            </div>

        @else
            {{-- STATE: BELUM PERNAH AJUKAN ATAU REJECTED (BISA AJUKAN ULANG) --}}
            @php
                $isRejected = $latestApplication && $latestApplication->status === 'rejected';
            @endphp

            <div x-data="{
                    openForm: @js($hasFarmerInput),
                    photoPreview: null,
                    photoName: '',
                    handleFile(event) {
                        const file = event.target.files[0];
                        if (!file) {
                            this.clearFile();
                            return;
                        }
                        this.photoName = file.name;
                        const reader = new FileReader();
                        reader.onload = (e) => { this.photoPreview = e.target.result; };
                        reader.readAsDataURL(file);
                    },
                    clearFile() {
                        this.photoPreview = null;
                        this.photoName = '';
                        if (this.$refs.farmPhotoInput) {
                            this.$refs.farmPhotoInput.value = '';
                        }
                    }
                 }"
                 class="rounded-3xl border border-slate-200/90 bg-white p-5 shadow-xs">

                @if ($isRejected)
                    <div class="mb-4 rounded-2xl border border-red-200 bg-red-50/80 p-4 space-y-1.5">
                        <div class="flex items-center gap-2 text-red-800">
                            <i class="ph ph-warning-circle text-base shrink-0"></i>
                            <span class="text-xs font-semibold uppercase tracking-wide">Pengajuan Sebelumnya Ditolak</span>
                        </div>
                        <p class="text-xs text-red-700 leading-relaxed">
                            <span class="font-medium">Alasan admin:</span> {{ $latestApplication->rejection_reason }}
                        </p>
                        <p class="text-[11px] text-slate-600 pt-0.5">
                            Perbaiki data di bawah lalu kirim pengajuan ulang.
                        </p>
                    </div>
                @endif

                {{-- Header Kartu --}}
                <div class="flex items-start gap-3.5">
                    <div class="w-11 h-11 rounded-2xl bg-brand-400/10 text-brand-400 flex items-center justify-center shrink-0">
                        <i class="ph ph-plant text-2xl"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h2 class="text-lg font-bold text-slate-900 leading-snug">
                            {{ $isRejected ? 'Ajukan Ulang Mitra Petani' : 'Punya Hasil Kebun Sendiri?' }}
                        </h2>
                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                            Daftarkan profil kebun Anda untuk menampilkan komoditas di katalog DariTani secara gratis.
                        </p>
                    </div>
                </div>

                {{-- Tombol buka form saat masih tertutup --}}
                <div x-show="!openForm" class="mt-4">
                    <button
                        type="button"
                        @click="openForm = true"
                        class="w-full h-12 rounded-full border border-brand-400 text-brand-400 hover:bg-brand-400 hover:text-white active:scale-[0.98] text-sm font-semibold transition-all flex items-center justify-center gap-2"
                    >
                        <span>{{ $isRejected ? 'Perbaiki & Ajukan Ulang' : 'Ajukan Jadi Petani' }}</span>
                        <i class="ph ph-arrow-right text-base"></i>
                    </button>
                </div>

                {{-- Formulir Pengajuan (gaya soft-pill bersih sesuai referensi) --}}
                <div x-show="openForm" x-cloak class="mt-5 pt-5 border-t border-slate-100">
                    <div class="mb-4 flex items-center justify-between gap-2">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Formulir Mitra Petani</h3>
                            <p class="text-xs text-slate-500">Pemohon: <span class="font-medium text-slate-700">{{ $user->name_user }}</span></p>
                        </div>
                        <button type="button" @click="openForm = false" class="text-xs font-medium text-slate-500 hover:text-slate-800 px-2.5 py-1 rounded-full hover:bg-slate-100 transition">
                            Tutup
                        </button>
                    </div>

                    <form method="POST" action="{{ route('user.ajukan-petani') }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        {{-- 1. Nama Kebun --}}
                        <div class="space-y-1.5">
                            <label for="farm_name" class="block text-sm font-medium text-slate-800">
                                Nama Kebun <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <i class="ph ph-storefront text-lg text-slate-400 absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                <input
                                    type="text"
                                    name="farm_name"
                                    id="farm_name"
                                    value="{{ old('farm_name', $latestApplication?->farm_name) }}"
                                    placeholder="Contoh: Kebun Sayur Puncak Malino"
                                    required
                                    maxlength="100"
                                    class="w-full rounded-full border border-slate-200 bg-white pl-11 pr-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-brand-400 focus:outline-none focus:ring-4 focus:ring-brand-300/15 transition"
                                >
                            </div>
                            @error('farm_name')
                                <p class="text-xs text-red-600 pl-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- 2. Lokasi / Patokan Kebun --}}
                        <div class="space-y-1.5">
                            <label for="farm_location" class="block text-sm font-medium text-slate-800">
                                Lokasi Kebun <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <i class="ph ph-map-pin text-lg text-slate-400 absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                <input
                                    type="text"
                                    name="farm_location"
                                    id="farm_location"
                                    value="{{ old('farm_location', $latestApplication?->farm_location) }}"
                                    placeholder="Contoh: Desa Kanreapia, Malino, Kab. Gowa"
                                    required
                                    maxlength="255"
                                    class="w-full rounded-full border border-slate-200 bg-white pl-11 pr-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-brand-400 focus:outline-none focus:ring-4 focus:ring-brand-300/15 transition"
                                >
                            </div>
                            @error('farm_location')
                                <p class="text-xs text-red-600 pl-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- 3. Nomor WhatsApp Aktif --}}
                        <div class="space-y-1.5">
                            <label for="whatsapp_number" class="block text-sm font-medium text-slate-800">
                                Nomor WhatsApp Aktif <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <i class="ph ph-whatsapp-logo text-lg text-slate-400 absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                <input
                                    type="tel"
                                    name="whatsapp_number"
                                    id="whatsapp_number"
                                    value="{{ old('whatsapp_number', $latestApplication?->whatsapp_number ?? $customer->phone) }}"
                                    placeholder="0812xxxxxxxx"
                                    required
                                    maxlength="20"
                                    class="w-full rounded-full border border-slate-200 bg-white pl-11 pr-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-brand-400 focus:outline-none focus:ring-4 focus:ring-brand-300/15 transition"
                                >
                            </div>
                            <p class="text-xs text-slate-500 pl-1">Tujuan kontak langsung pembeli &amp; verifikasi admin.</p>
                            @error('whatsapp_number')
                                <p class="text-xs text-red-600 pl-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- 4. Alamat Domisili Petani --}}
                        <div class="space-y-1.5">
                            <label for="farmer_address" class="block text-sm font-medium text-slate-800">
                                Alamat Domisili <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <i class="ph ph-house-line text-lg text-slate-400 absolute left-4 top-3.5 pointer-events-none"></i>
                                <textarea
                                    name="address"
                                    id="farmer_address"
                                    rows="2"
                                    required
                                    maxlength="255"
                                    placeholder="Masukkan alamat lengkap domisili Anda"
                                    class="w-full rounded-2xl border border-slate-200 bg-white pl-11 pr-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-brand-400 focus:outline-none focus:ring-4 focus:ring-brand-300/15 transition resize-none"
                                >{{ $hasFarmerInput ? old('address') : ($latestApplication?->address ?? $customer->address) }}</textarea>
                            </div>
                            @if ($hasFarmerInput)
                                @error('address')
                                    <p class="text-xs text-red-600 pl-1">{{ $message }}</p>
                                @enderror
                            @endif
                        </div>

                        {{-- 5. Deskripsi Kebun (Opsional) --}}
                        <div class="space-y-1.5">
                            <label for="farm_description" class="block text-sm font-medium text-slate-800">
                                Deskripsi Singkat Kebun
                            </label>
                            <div class="relative">
                                <i class="ph ph-notepad text-lg text-slate-400 absolute left-4 top-3.5 pointer-events-none"></i>
                                <textarea
                                    name="farm_description"
                                    id="farm_description"
                                    rows="3"
                                    maxlength="1000"
                                    placeholder="Contoh: Menanam kentang, wortel, dan kol dataran tinggi (opsional)"
                                    class="w-full rounded-2xl border border-slate-200 bg-white pl-11 pr-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-brand-400 focus:outline-none focus:ring-4 focus:ring-brand-300/15 transition resize-none"
                                >{{ old('farm_description', $latestApplication?->farm_description) }}</textarea>
                            </div>
                            @error('farm_description')
                                <p class="text-xs text-red-600 pl-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- 6. Foto Kebun (Opsional) --}}
                        <div class="space-y-1.5">
                            <label for="farm_photo" class="block text-sm font-medium text-slate-800">
                                Foto Kebun <span class="text-xs font-normal text-slate-500">(opsional)</span>
                            </label>

                            <input
                                x-ref="farmPhotoInput"
                                type="file"
                                name="farm_photo"
                                id="farm_photo"
                                accept="image/png,image/jpeg,image/webp"
                                @change="handleFile($event)"
                                class="sr-only"
                            >

                            <label
                                for="farm_photo"
                                x-show="!photoPreview"
                                class="flex items-center gap-3.5 rounded-2xl border border-dashed border-slate-300 hover:border-brand-400 bg-slate-50/70 hover:bg-slate-50 px-4 py-3.5 cursor-pointer transition"
                            >
                                <span class="w-10 h-10 rounded-xl bg-white border border-slate-200 text-slate-600 flex items-center justify-center shrink-0">
                                    <i class="ph ph-image text-xl"></i>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block text-sm font-medium text-slate-800">Pilih foto kebun</span>
                                    <span class="block text-xs text-slate-500">PNG, JPG, atau WEBP (maks. 4 MB)</span>
                                </span>
                            </label>

                            <div x-show="photoPreview" x-cloak class="rounded-2xl border border-slate-200 overflow-hidden bg-slate-50">
                                <img :src="photoPreview" alt="Pratinjau foto kebun" class="w-full h-40 object-cover">
                                <div class="px-3.5 py-2.5 flex items-center justify-between gap-2 bg-white border-t border-slate-100">
                                    <span x-text="photoName" class="text-xs text-slate-600 truncate"></span>
                                    <button type="button" @click="clearFile()" class="text-xs font-medium text-red-600 hover:text-red-700 shrink-0">
                                        Hapus Foto
                                    </button>
                                </div>
                            </div>

                            @error('farm_photo')
                                <p class="text-xs text-red-600 pl-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <p class="text-xs text-slate-500 leading-relaxed pt-1">
                            Catatan: Setelah disetujui menjadi petani, akun Anda akan langsung diarahkan ke portal <span class="font-medium text-slate-700">Kebun Saya</span> saat masuk.
                        </p>

                        <button
                            type="submit"
                            class="w-full h-12 rounded-full bg-brand-400 hover:bg-brand-500 active:scale-[0.98] text-white text-sm font-semibold shadow-md shadow-brand-400/20 transition-all flex items-center justify-center gap-2"
                        >
                            <span>Kirim Pengajuan</span>
                            <i class="ph ph-arrow-right text-base"></i>
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </section>
@endsection
