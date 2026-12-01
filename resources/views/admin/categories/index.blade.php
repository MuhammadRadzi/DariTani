<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kategori - Admin DariTani</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900">
    <div class="max-w-4xl mx-auto px-4 py-6">
        <header class="flex items-center justify-between bg-white rounded-xl shadow-sm border border-gray-100 px-5 py-4 mb-6">
            <div class="flex items-center gap-3">
                <x-logo class="w-9 h-auto text-brand-500" />
                <div>
                    <h1 class="text-lg font-semibold text-gray-900">Manajemen Kategori Produk</h1>
                    <p class="text-xs text-gray-500">Tambah, ubah, dan kelola ikon kategori komoditas DariTani</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-sm text-red-600 hover:text-red-700 font-medium px-3 py-1.5 rounded-lg hover:bg-red-50 transition">
                    Keluar
                </button>
            </form>
        </header>

        @if (session('success'))
            <div class="mb-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form Tambah Kategori --}}
        <section class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6">
            <h2 class="text-base font-semibold text-gray-900 mb-4">Tambah Kategori Baru</h2>
            <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                @csrf
                <div>
                    <label for="name_category" class="block text-xs font-medium text-gray-700 mb-1">Nama Kategori <span class="text-red-500">*</span></label>
                    <input id="name_category" type="text" name="name_category" value="{{ old('name_category') }}" required maxlength="100"
                           placeholder="Contoh: Sayuran"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div>
                    <label for="description" class="block text-xs font-medium text-gray-700 mb-1">Deskripsi</label>
                    <input id="description" type="text" name="description" value="{{ old('description') }}" maxlength="500"
                           placeholder="Deskripsi singkat kategori"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div>
                    <label for="icon_category" class="block text-xs font-medium text-gray-700 mb-1">Ikon Kategori (opsional)</label>
                    <input id="icon_category" type="file" name="icon_category" accept="image/png,image/jpeg,image/webp,image/svg+xml"
                           class="w-full text-xs text-gray-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100">
                </div>
                <div class="md:col-span-3 flex justify-end">
                    <button type="submit" class="bg-brand-500 hover:bg-brand-600 text-white text-sm font-medium px-5 py-2 rounded-lg transition">
                        Tambah Kategori
                    </button>
                </div>
            </form>
        </section>

        {{-- Daftar Kategori --}}
        <section class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-base font-semibold text-gray-900">Daftar Kategori ({{ $categories->count() }})</h2>
            </div>

            <div class="divide-y divide-gray-100">
                @forelse ($categories as $category)
                    <div class="p-4" x-data="{ editing: false }">
                        <div class="flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-12 h-12 rounded-full bg-gray-100 border border-gray-200 flex items-center justify-center shrink-0 overflow-hidden">
                                    @if ($category->icon_category)
                                        <img src="{{ asset('storage/' . $category->icon_category) }}" alt="{{ $category->name_category }}" class="w-8 h-8 object-contain">
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                                        </svg>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="font-medium text-sm text-gray-900 truncate">{{ $category->name_category }}</p>
                                    <p class="text-xs text-gray-500 truncate">{{ $category->description ?? 'Tidak ada deskripsi' }}</p>
                                    <span class="inline-block mt-1 text-[11px] bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">
                                        {{ $category->products_count }} produk
                                    </span>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <button type="button" @click="editing = !editing"
                                        class="text-xs font-medium text-brand-600 hover:text-brand-700 px-3 py-1.5 rounded-lg border border-brand-200 hover:bg-brand-50 transition">
                                    Edit
                                </button>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                      onsubmit="return confirm('Hapus kategori {{ addslashes($category->name_category) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-xs font-medium text-red-600 hover:text-red-700 px-3 py-1.5 rounded-lg border border-red-200 hover:bg-red-50 transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>

                        {{-- Form Edit Inline --}}
                        <form x-show="editing" x-cloak action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data"
                              class="mt-4 pt-4 border-t border-gray-100 grid grid-cols-1 md:grid-cols-3 gap-3 items-end">
                            @csrf
                            @method('PUT')
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Nama Kategori</label>
                                <input type="text" name="name_category" value="{{ $category->name_category }}" required maxlength="100"
                                       class="w-full rounded-lg border border-gray-300 px-3 py-1.5 text-sm focus:border-brand-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Deskripsi</label>
                                <input type="text" name="description" value="{{ $category->description }}" maxlength="500"
                                       class="w-full rounded-lg border border-gray-300 px-3 py-1.5 text-sm focus:border-brand-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Ganti Ikon (opsional)</label>
                                <input type="file" name="icon_category" accept="image/png,image/jpeg,image/webp,image/svg+xml"
                                       class="w-full text-xs text-gray-600">
                            </div>
                            <div class="md:col-span-3 flex justify-end gap-2">
                                <button type="button" @click="editing = false" class="text-xs text-gray-600 px-3 py-1.5 rounded-lg hover:bg-gray-100">Batal</button>
                                <button type="submit" class="bg-brand-500 hover:bg-brand-600 text-white text-xs font-medium px-4 py-1.5 rounded-lg">Simpan</button>
                            </div>
                        </form>
                    </div>
                @empty
                    <p class="p-6 text-center text-sm text-gray-500">Belum ada kategori.</p>
                @endforelse
            </div>
        </section>
    </div>
</body>
</html>
