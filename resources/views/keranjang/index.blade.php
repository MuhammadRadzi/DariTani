@extends('layouts.app')

@section('title', 'Keranjang Belanja - DariTani.co.id')

@section('content')

    <div class="flex items-center gap-3 mb-5 pt-2">
        <a href="{{ route('user.index') }}" aria-label="Kembali">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
        <h1 class="text-lg font-medium text-black">Keranjang Belanja</h1>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-600">
            {{ session('error') }}
        </div>
    @endif

    @if ($groupedByFarm->isEmpty())
        {{-- Keranjang kosong --}}
        <div class="flex flex-col items-center justify-center py-12 text-center min-h-[65vh]">
            <div class="relative w-72 h-52 mx-auto flex items-center justify-center mb-6">
                <img src="{{ asset('images/empty-cart-bg.png') }}" alt="" class="absolute inset-0 w-full h-full object-contain">
                <img src="{{ asset('images/empty-cart-icon.png') }}" alt="Keranjang Kosong" class="relative w-56 h-40 object-contain z-10">
            </div>

            <h2 class="text-xl font-bold text-black mb-1">Yah Keranjang mu Kosong</h2>
            <p class="text-sm text-gray-700 mb-6">Yuk belanja sekarang!</p>

            <a href="{{ route('user.index') }}"
               class="inline-flex items-center justify-center px-8 py-3 bg-brand-300 hover:bg-brand-400 active:scale-95 transition-all text-white font-bold text-base rounded-full shadow-sm">
                Belanja Sekarang
            </a>
        </div>
    @else
        {{-- Setiap grup = 1 kebun. Checkout hanya diperbolehkan untuk 1 kebun
             per transaksi, jadi tiap grup punya form checkout sendiri-sendiri.
             State qty semua item disimpan di sini supaya subtotal bisa
             dihitung ulang secara reaktif tanpa reload. --}}
        @foreach ($groupedByFarm as $idFarm => $items)
            @php
                $farm = $items->first()->product->farm;
                $farmer = $farm->farmer;
                $itemsData = $items->map(fn ($item) => [
                    'id' => $item->id_cart_item,
                    'qty' => (int) $item->qty,
                    'price' => (float) $item->product->price_per_kg,
                ]);
            @endphp

            <div
                class="mb-6 border border-gray-100 rounded-xl shadow-sm overflow-hidden"
                x-data="{
                    items: {{ $itemsData->toJson() }},
                    get subtotal() {
                        return this.items.reduce((sum, i) => sum + (i.qty * i.price), 0);
                    },
                    setQty(id, qty) {
                        const item = this.items.find(i => i.id === id);
                        if (item) item.qty = qty;
                    },
                }"
            >

                {{-- Header kebun --}}
                <div class="bg-gray-50 px-4 py-3">
                    <p class="font-medium text-black">{{ $farm->name_farm }}</p>
                    <p class="text-xs text-gray-500">
                        {{ $farmer->farm_name ?? $farmer->user->name_user }} — {{ $farm->location ?? 'Lokasi belum diisi' }}
                    </p>
                </div>

                {{-- Item produk dalam kebun ini --}}
                <div class="divide-y divide-gray-100">
                    @foreach ($items as $item)
                        <div class="flex items-center gap-3 px-4 py-3" data-cart-item>
                            {{-- Foto --}}
                            <div class="w-16 h-16 rounded-lg overflow-hidden shrink-0 bg-gray-100">
                                @if ($item->product->product_image)
                                    <img src="{{ asset('storage/' . $item->product->product_image) }}"
                                         alt="{{ $item->product->product_name }}"
                                         width="64" height="64"
                                         loading="lazy" decoding="async"
                                         class="w-full h-full object-cover">
                                @endif
                            </div>

                            {{-- Info --}}
                            <div class="flex-1 min-w-0">
                                <p class="text-sm text-black truncate">{{ $item->product->product_name }}</p>
                                <p class="text-xs text-gray-500">
                                    Rp{{ number_format($item->product->price_per_kg, 0, ',', '.') }}/Kg
                                </p>
                            </div>

                            {{-- Qty selector, update tanpa reload + subtotal reaktif + debounce --}}
                            <div
                                x-data="{
                                    qty: {{ (int) $item->qty }},
                                    confirmedQty: {{ (int) $item->qty }},
                                    loading: false,
                                    timer: null,
                                    controller: null,
                                    ubah(delta) {
                                        const baru = Math.max(1, this.qty + delta);
                                        if (baru === this.qty) return;
                                        this.qty = baru;
                                        setQty({{ $item->id_cart_item }}, baru);
                                        clearTimeout(this.timer);
                                        this.timer = setTimeout(() => this.sync(), 300);
                                    },
                                    async sync() {
                                        if (this.controller) this.controller.abort();
                                        this.controller = new AbortController();
                                        const targetQty = this.qty;
                                        const fallbackQty = this.confirmedQty;
                                        this.loading = true;
                                        try {
                                            const res = await fetch('{{ route('keranjang.update', $item) }}', {
                                                method: 'POST',
                                                signal: this.controller.signal,
                                                headers: {
                                                    'Content-Type': 'application/json',
                                                    'Accept': 'application/json',
                                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                    'X-HTTP-Method-Override': 'PATCH',
                                                },
                                                body: JSON.stringify({ qty: targetQty }),
                                            });
                                            if (!res.ok) throw new Error(await pesanGagal(res, 'Gagal mengubah jumlah'));
                                            this.confirmedQty = targetQty;
                                        } catch (e) {
                                            if (e.name === 'AbortError') return;
                                            this.qty = fallbackQty;
                                            setQty({{ $item->id_cart_item }}, fallbackQty);
                                            $dispatch('toast', {
                                                message: e instanceof TypeError ? 'Gagal mengubah jumlah' : e.message,
                                            });
                                        } finally {
                                            this.loading = false;
                                        }
                                    },
                                }"
                                class="flex items-center border border-gray-200 rounded-full"
                                :class="{ 'opacity-50': loading }"
                            >
                                <button type="button" @click="ubah(-1)"
                                        class="w-7 h-7 flex items-center justify-center text-gray-500">-</button>
                                <span class="text-sm w-6 text-center" x-text="qty"></span>
                                <button type="button" @click="ubah(1)"
                                        class="w-7 h-7 flex items-center justify-center text-gray-500">+</button>
                            </div>

                            {{-- Hapus, tanpa reload + toast + subtotal reaktif --}}
                            <button
                                type="button"
                                @click="
                                    if ($el.dataset.removing) return;
                                    const btn = $el;
                                    btn.dataset.removing = '1';
                                    const card = $el.closest('[data-cart-item]');
                                    fetch('{{ route('keranjang.destroy', $item) }}', {
                                        method: 'DELETE',
                                        headers: {
                                            'Accept': 'application/json',
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        },
                                    }).then(async (res) => {
                                        if (!res.ok) {
                                            delete btn.dataset.removing;
                                            $dispatch('toast', { message: await pesanGagal(res, 'Gagal menghapus produk') });
                                            return;
                                        }
                                        $dispatch('toast', { message: 'Produk dihapus dari keranjang.' });
                                        items = items.filter(i => i.id !== {{ $item->id_cart_item }});
                                        card.style.transition = 'opacity 250ms, transform 250ms';
                                        card.style.opacity = '0';
                                        card.style.transform = 'scale(0.97)';
                                        setTimeout(() => card.remove(), 250);
                                    }).catch(() => {
                                        delete btn.dataset.removing;
                                        $dispatch('toast', { message: 'Gagal menghapus produk' });
                                    });
                                "
                                aria-label="Hapus"
                                class="text-red-400 ml-1"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    @endforeach
                </div>

                {{-- Subtotal (reaktif) + checkout, khusus kebun ini saja --}}
                <div class="px-4 py-3 bg-gray-50 flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-500">Subtotal</p>
                        <p class="text-sm font-medium text-black" x-text="'Rp' + subtotal.toLocaleString('id-ID')"></p>
                    </div>
                    <button type="button" @click="$dispatch('open-checkout-modal', {
                                idFarm: {{ $idFarm }},
                                farmName: '{{ addslashes($farm->name_farm) }}',
                                itemCount: items.length,
                                subtotal: subtotal,
                            })"
                            class="bg-brand-300 hover:bg-brand-400 transition-colors text-white text-sm font-medium px-5 py-2 rounded-full">
                        Checkout kebun ini
                    </button>
                </div>
            </div>
        @endforeach

        {{-- Modal konfirmasi checkout, satu komponen dipakai untuk semua grup kebun --}}
        <div
            x-data="{
                open: false,
                idFarm: null,
                farmName: '',
                itemCount: 0,
                subtotal: 0,
            }"
            @open-checkout-modal.window="
                open = true;
                idFarm = $event.detail.idFarm;
                farmName = $event.detail.farmName;
                itemCount = $event.detail.itemCount;
                subtotal = $event.detail.subtotal;
            "
        >
            {{-- Overlay --}}
            <div
                x-show="open"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @click="open = false"
                class="fixed inset-0 bg-black/50 z-40"
                style="display: none;"
            ></div>

            {{-- Modal box --}}
            <div
                x-show="open"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                class="fixed inset-x-4 bottom-24 max-w-sm mx-auto bg-white rounded-2xl shadow-xl p-5 z-50"
                style="display: none;"
            >
                <h2 class="text-lg font-medium text-black mb-1">Konfirmasi Checkout</h2>
                <p class="text-sm text-gray-500 mb-4">
                    Kamu akan checkout <span x-text="itemCount"></span> produk dari
                    <span class="font-medium text-black" x-text="farmName"></span>.
                </p>

                <div class="bg-gray-50 rounded-lg px-4 py-3 mb-4 flex items-center justify-between">
                    <span class="text-sm text-gray-600">Total</span>
                    <span class="text-base font-medium text-black" x-text="'Rp' + subtotal.toLocaleString('id-ID')"></span>
                </div>

                <p class="text-xs text-gray-400 mb-5">
                    Kamu akan diarahkan ke WhatsApp petani untuk konfirmasi pesanan.
                    Pembayaran diatur langsung antara kamu dan petani.
                </p>

                <div class="flex gap-3">
                    <button type="button" @click="open = false"
                            class="flex-1 border border-gray-200 text-gray-600 text-sm font-medium py-2.5 rounded-full">
                        Batal
                    </button>

                    <form method="POST" action="{{ route('checkout') }}" class="flex-1"
                          x-data="{ submitting: false }"
                          @submit="if (submitting) { $event.preventDefault(); return; } submitting = true;">
                        @csrf
                        <input type="hidden" name="id_farm" :value="idFarm">
                        <button type="submit"
                                :disabled="submitting"
                                :class="{ 'opacity-60 cursor-not-allowed': submitting }"
                                class="w-full bg-brand-300 hover:bg-brand-400 transition-colors text-white text-sm font-medium py-2.5 rounded-full">
                            <span x-show="!submitting">Lanjut ke WhatsApp</span>
                            <span x-show="submitting" style="display: none;">Memproses...</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <p class="text-xs text-gray-400 text-center mb-6">
            Checkout hanya bisa dilakukan untuk 1 kebun per transaksi.
            Item dari kebun lain akan tetap tersimpan di keranjang.
        </p>
    @endif

@endsection
