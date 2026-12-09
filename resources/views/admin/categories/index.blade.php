@extends('layouts.admin')

@section('title', 'Manajemen Kategori - Admin DariTani')

@section('content')
    @php
        $openCreate = old('name_category') !== null || $errors->hasAny(['name_category', 'description', 'icon_category']);
    @endphp

    <div class="mb-5">
        <h1 class="text-lg font-bold text-slate-900 leading-tight">Manajemen Kategori</h1>
        <p class="text-xs text-slate-500 mt-0.5">Kelola kategori komoditas dan ikon yang tampil di katalog DariTani.</p>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs text-emerald-800 flex items-start gap-2">
            <i class="ph ph-check-circle text-base text-emerald-600 shrink-0 mt-0.5"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-xs text-red-700 space-y-1">
            @foreach ($errors->all() as $error)
                <p class="flex items-start gap-2">
                    <i class="ph ph-warning-circle text-base text-red-600 shrink-0 mt-0.5"></i>
                    <span>{{ $error }}</span>
                </p>
            @endforeach
        </div>
    @endif

    {{-- Tambah Kategori (Expandable Mobile Card) --}}
    <section x-data="{ open: @js($openCreate) }" class="rounded-3xl border border-slate-200/90 bg-white p-4 mb-5 shadow-xs">
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-2xl bg-brand-400/10 text-brand-400 flex items-center justify-center shrink-0">
                    <i class="ph ph-plus text-lg"></i>
                </div>
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Tambah Kategori Baru</h2>
                    <p class="text-[11px] text-slate-500">Total {{ $categories->count() }} kategori aktif</p>
                </div>
            </div>
            <button type="button" @click="open = !open"
                    class="h-9 px-3.5 rounded-full text-xs font-semibold transition {{ 'bg-brand-400/10 text-brand-400 hover:bg-brand-400/15' }}">
                <span x-text="open ? 'Tutup' : 'Tambah'"></span>
            </button>
        </div>

        <form x-show="open" x-cloak action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data"
              class="mt-4 pt-4 border-t border-slate-100 space-y-3.5">
            @csrf

            <div class="space-y-1.5">
                <label for="name_category" class="block text-xs font-medium text-slate-800">
                    Nama Kategori <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <i class="ph ph-tag text-base text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input id="name_category" type="text" name="name_category" value="{{ old('name_category') }}" required maxlength="100"
                           placeholder="Contoh: Sayuran"
                           class="w-full rounded-full border border-slate-200 bg-white pl-10 pr-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-brand-400 focus:outline-none focus:ring-4 focus:ring-brand-300/15">
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="description" class="block text-xs font-medium text-slate-800">Deskripsi</label>
                <div class="relative">
                    <i class="ph ph-notepad text-base text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input id="description" type="text" name="description" value="{{ old('description') }}" maxlength="500"
                           placeholder="Deskripsi singkat kategori (opsional)"
                           class="w-full rounded-full border border-slate-200 bg-white pl-10 pr-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-brand-400 focus:outline-none focus:ring-4 focus:ring-brand-300/15">
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="icon_category" class="block text-xs font-medium text-slate-800">Ikon Kategori (opsional)</label>
                <input id="icon_category" type="file" name="icon_category" accept="image/png,image/jpeg,image/webp"
                       class="w-full text-xs text-slate-600 file:mr-2.5 file:py-2 file:px-3.5 file:rounded-full file:border-0 file:bg-slate-100 file:text-slate-700 file:font-semibold hover:file:bg-slate-200">
            </div>

            <button type="submit"
                    class="w-full h-11 rounded-full bg-brand-400 hover:bg-brand-500 active:scale-[0.98] text-white text-xs font-semibold shadow-sm shadow-brand-400/20 transition">
                Simpan Kategori
            </button>
        </form>
    </section>

    {{-- Daftar Kategori --}}
    <section class="space-y-3">
        <div class="flex items-center justify-between px-1">
            <h2 class="text-sm font-semibold text-slate-900">Daftar Kategori ({{ $categories->count() }})</h2>
        </div>

        @forelse ($categories as $category)
            <article class="rounded-3xl border border-slate-200/90 bg-white p-4 shadow-xs" x-data="{ editing: false }">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-11 h-11 rounded-2xl bg-slate-100 border border-slate-200/80 flex items-center justify-center shrink-0 overflow-hidden">
                            @if ($category->icon_category)
                                <img src="{{ asset('storage/' . $category->icon_category) }}" alt="{{ $category->name_category }}" class="w-7 h-7 object-contain">
                            @else
                                <i class="ph ph-squares-four text-xl text-slate-500"></i>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <p class="font-semibold text-sm text-slate-900 truncate">{{ $category->name_category }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ $category->description ?? 'Tidak ada deskripsi' }}</p>
                            <span class="inline-block mt-1 text-[11px] font-medium bg-slate-100 text-slate-600 px-2.5 py-0.5 rounded-full">
                                {{ $category->products_count }} produk
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center gap-1.5 shrink-0">
                        <button type="button" @click="editing = !editing"
                                class="h-8 px-3 rounded-full text-xs font-semibold text-brand-400 border border-brand-400/30 hover:bg-brand-400/10 transition">
                            Edit
                        </button>
                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                              onsubmit="return confirm(@js('Hapus kategori ' . $category->name_category . '?'))">
                            @csrf
                            @method('DELETE')
                            <button type="submit" aria-label="Hapus {{ $category->name_category }}"
                                    class="w-8 h-8 rounded-full text-red-600 border border-red-200 hover:bg-red-50 flex items-center justify-center transition">
                                <i class="ph ph-trash text-sm"></i>
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Form Edit Inline --}}
                <form x-show="editing" x-cloak action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data"
                      class="mt-3.5 pt-3.5 border-t border-slate-100 space-y-3">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Nama Kategori</label>
                        <input type="text" name="name_category" value="{{ $category->name_category }}" required maxlength="100"
                               class="w-full rounded-full border border-slate-200 px-3.5 py-2 text-xs text-slate-900 focus:border-brand-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Deskripsi</label>
                        <input type="text" name="description" value="{{ $category->description }}" maxlength="500"
                               class="w-full rounded-full border border-slate-200 px-3.5 py-2 text-xs text-slate-900 focus:border-brand-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Ganti Ikon (opsional)</label>
                        <input type="file" name="icon_category" accept="image/png,image/jpeg,image/webp"
                               class="w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:bg-slate-100 file:text-slate-700">
                    </div>
                    <div class="flex justify-end gap-2 pt-1">
                        <button type="button" @click="editing = false"
                                class="h-8 px-3.5 rounded-full text-xs font-medium text-slate-600 hover:bg-slate-100">
                            Batal
                        </button>
                        <button type="submit"
                                class="h-8 px-4 rounded-full bg-brand-400 hover:bg-brand-500 text-white text-xs font-semibold">
                            Simpan
                        </button>
                    </div>
                </form>
            </article>
        @empty
            <div class="rounded-3xl border border-dashed border-slate-200 bg-slate-50/50 p-10 text-center space-y-2">
                <div class="w-12 h-12 rounded-2xl bg-white border border-slate-200 text-slate-400 flex items-center justify-center mx-auto">
                    <i class="ph ph-squares-four text-2xl"></i>
                </div>
                <p class="text-xs text-slate-500">Belum ada kategori.</p>
            </div>
        @endforelse
    </section>
@endsection
