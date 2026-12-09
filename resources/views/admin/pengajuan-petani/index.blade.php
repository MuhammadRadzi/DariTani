@extends('layouts.admin')

@section('title', 'Verifikasi Pengajuan Petani - Admin DariTani')

@section('content')
    <div class="mb-5">
        <h1 class="text-lg font-bold text-slate-900 leading-tight">Verifikasi Mitra Petani</h1>
        <p class="text-xs text-slate-500 mt-0.5">Tinjau data kebun pemohon sebelum mengaktifkan akses portal petani.</p>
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

    <div class="space-y-4">
        @forelse ($applications as $application)
            @php
                $statusBadge = match ($application->status) {
                    'pending'  => ['label' => 'Menunggu', 'class' => 'bg-amber-100 text-amber-800 border-amber-200'],
                    'approved' => ['label' => 'Disetujui', 'class' => 'bg-emerald-100 text-emerald-800 border-emerald-200'],
                    'rejected' => ['label' => 'Ditolak', 'class' => 'bg-red-100 text-red-800 border-red-200'],
                    default    => ['label' => $application->status, 'class' => 'bg-slate-100 text-slate-700 border-slate-200'],
                };
            @endphp

            <article x-data="{ showReject: false }" class="rounded-3xl border border-slate-200/90 bg-white overflow-hidden shadow-xs">
                {{-- Foto Kebun Banner --}}
                @if ($application->farm_photo)
                    <a href="{{ asset('storage/' . $application->farm_photo) }}" target="_blank" rel="noopener noreferrer"
                       class="block relative h-44 bg-slate-100 overflow-hidden group">
                        <img src="{{ asset('storage/' . $application->farm_photo) }}"
                             alt="Foto {{ $application->farm_name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[11px] font-semibold border shadow-xs {{ $statusBadge['class'] }}">
                            {{ $statusBadge['label'] }}
                        </span>
                        <span class="absolute bottom-3 right-3 inline-flex items-center gap-1 bg-slate-900/75 text-white text-[11px] font-medium px-3 py-1 rounded-full">
                            <i class="ph ph-arrows-out-simple text-xs"></i>
                            <span>Buka Foto</span>
                        </span>
                    </a>
                @else
                    <div class="px-4 pt-4 flex items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-1.5 text-[11px] text-slate-500 bg-slate-100 px-2.5 py-1 rounded-full">
                            <i class="ph ph-image text-sm"></i>
                            <span>Tanpa foto kebun</span>
                        </span>
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold border {{ $statusBadge['class'] }}">
                            {{ $statusBadge['label'] }}
                        </span>
                    </div>
                @endif

                {{-- Body Kartu --}}
                <div class="p-4 space-y-3.5">
                    <div>
                        <h2 class="text-base font-bold text-slate-900 leading-snug">{{ $application->farm_name }}</h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            <span class="font-medium text-slate-800">{{ $application->user->name_user }}</span>
                            <span class="text-slate-400">·</span>
                            <span>{{ $application->user->email_user }}</span>
                        </p>
                        @if ($application->created_at)
                            <p class="text-[11px] text-slate-400 mt-1">
                                Diajukan {{ $application->created_at->format('d M Y, H:i') }}
                            </p>
                        @endif
                    </div>

                    {{-- Detail Ringkas --}}
                    <div class="rounded-2xl bg-slate-50 border border-slate-100 p-3.5 space-y-2.5 text-xs">
                        <div class="flex items-start gap-2.5">
                            <i class="ph ph-map-pin text-base text-brand-400 shrink-0 mt-0.5"></i>
                            <div class="min-w-0">
                                <span class="block text-[11px] text-slate-400">Lokasi Kebun</span>
                                <span class="font-medium text-slate-800">{{ $application->farm_location }}</span>
                            </div>
                        </div>

                        <div class="flex items-start gap-2.5">
                            <i class="ph ph-whatsapp-logo text-base text-brand-400 shrink-0 mt-0.5"></i>
                            <div class="min-w-0">
                                <span class="block text-[11px] text-slate-400">WhatsApp Verifikasi</span>
                                <a href="https://wa.me/{{ $application->whatsapp_number }}" target="_blank" rel="noopener noreferrer"
                                   class="font-semibold text-brand-400 hover:text-brand-500 underline">
                                    +{{ $application->whatsapp_number }}
                                </a>
                            </div>
                        </div>

                        <div class="flex items-start gap-2.5 pt-2 border-t border-slate-200/70">
                            <i class="ph ph-house-line text-base text-slate-400 shrink-0 mt-0.5"></i>
                            <div class="min-w-0">
                                <span class="block text-[11px] text-slate-400">Alamat Domisili</span>
                                <span class="text-slate-700 leading-relaxed">{{ $application->address }}</span>
                            </div>
                        </div>

                        @if ($application->farm_description)
                            <div class="flex items-start gap-2.5 pt-2 border-t border-slate-200/70">
                                <i class="ph ph-notepad text-base text-slate-400 shrink-0 mt-0.5"></i>
                                <div class="min-w-0">
                                    <span class="block text-[11px] text-slate-400">Deskripsi Kebun</span>
                                    <p class="text-slate-700 leading-relaxed">{{ $application->farm_description }}</p>
                                </div>
                            </div>
                        @endif
                    </div>

                    @if ($application->status === 'rejected' && $application->rejection_reason)
                        <div class="rounded-2xl bg-red-50/80 border border-red-200 px-3.5 py-2.5 text-xs text-red-800">
                            <span class="font-semibold">Alasan penolakan:</span> {{ $application->rejection_reason }}
                        </div>
                    @endif

                    {{-- Aksi Admin (status pending) --}}
                    @if ($application->isPending())
                        <div class="flex items-center gap-2 pt-0.5">
                            <form action="{{ route('admin.pengajuan-petani.approve', $application) }}" method="POST" class="flex-1"
                                  onsubmit="return confirm(@js('Setujui pengajuan kebun ' . $application->farm_name . ' milik ' . $application->user->name_user . '?'))">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="w-full h-11 rounded-full bg-brand-400 hover:bg-brand-500 active:scale-[0.98] text-white text-xs font-semibold shadow-sm shadow-brand-400/20 transition flex items-center justify-center gap-1.5">
                                    <i class="ph ph-check text-base"></i>
                                    <span>Setujui</span>
                                </button>
                            </form>

                            <button type="button"
                                    @click="showReject = !showReject"
                                    class="h-11 px-4 rounded-full border border-red-200 text-red-600 hover:bg-red-50 active:scale-[0.98] text-xs font-semibold transition flex items-center justify-center gap-1.5 shrink-0">
                                <i class="ph ph-x text-base"></i>
                                <span>Tolak</span>
                            </button>
                        </div>

                        {{-- Panel Alasan Penolakan --}}
                        <form x-show="showReject" x-cloak
                              action="{{ route('admin.pengajuan-petani.reject', $application) }}"
                              method="POST"
                              class="pt-3 border-t border-slate-100 space-y-2.5">
                            @csrf
                            @method('PATCH')
                            <div class="relative">
                                <i class="ph ph-chat-centered-text text-base text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                <input
                                    type="text"
                                    name="rejection_reason"
                                    required
                                    maxlength="500"
                                    placeholder="Tulis alasan penolakan untuk pemohon..."
                                    class="w-full rounded-full border border-slate-200 bg-white pl-10 pr-4 py-2.5 text-xs text-slate-900 placeholder:text-slate-400 focus:border-red-400 focus:outline-none focus:ring-4 focus:ring-red-200/40"
                                >
                            </div>
                            <div class="flex items-center justify-end gap-2">
                                <button type="button" @click="showReject = false"
                                        class="h-9 px-3.5 rounded-full text-xs font-medium text-slate-600 hover:bg-slate-100 transition">
                                    Batal
                                </button>
                                <button type="submit"
                                        class="h-9 px-4 rounded-full bg-red-600 hover:bg-red-700 text-white text-xs font-semibold transition">
                                    Kirim Penolakan
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <div class="rounded-3xl border border-dashed border-slate-200 bg-slate-50/50 p-10 text-center space-y-2">
                <div class="w-12 h-12 rounded-2xl bg-white border border-slate-200 text-slate-400 flex items-center justify-center mx-auto">
                    <i class="ph ph-plant text-2xl"></i>
                </div>
                <h2 class="text-sm font-semibold text-slate-800">Belum ada pengajuan mitra petani</h2>
                <p class="text-xs text-slate-500">
                    Pengajuan baru dari halaman Edit Profil pembeli akan muncul di sini.
                </p>
            </div>
        @endforelse
    </div>

    <div class="mt-5">{{ $applications->links() }}</div>
@endsection
