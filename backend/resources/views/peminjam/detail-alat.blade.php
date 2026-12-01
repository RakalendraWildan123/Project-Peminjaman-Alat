@extends('layouts.peminjam')

@section('title', $alat->nama_alat . ' - Detail Alat')
@section('header-title', 'Detail Informasi Alat')

@section('content')
<div class="mb-5">
    <a href="{{ route('peminjam.katalog') }}" class="inline-flex items-center gap-1.5 text-xs text-slate-700 hover:text-slate-900 font-semibold bg-white hover:bg-slate-50 border border-slate-300 px-3.5 py-2 rounded-lg transition-colors">
        <span>&larr;</span>
        <span>Kembali ke Katalog Alat</span>
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="grid md:grid-cols-2 gap-0">
        <!-- Kolom Foto -->
        <div class="aspect-square bg-slate-100 relative flex items-center justify-center p-8 border-b md:border-b-0 md:border-r border-slate-200 text-slate-400">
            @if($alat->gambar_url)
                <img src="{{ $alat->gambar_url }}" alt="{{ $alat->nama_alat }}"
                     onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                     class="w-full h-full object-contain rounded-lg">
                <svg class="w-20 h-20 hidden" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>
            @else
                <svg class="w-20 h-20" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>
            @endif

            <span class="absolute top-4 left-4 bg-slate-900 text-white text-xs font-semibold px-3 py-1 rounded-md">
                {{ $alat->kategori->nama_kategori ?? 'Umum' }}
            </span>
        </div>

        <!-- Kolom Form & Detail -->
        <div class="p-6 sm:p-8 flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-orange-700 bg-orange-50 border border-orange-200 px-2.5 py-0.5 rounded-md">
                    {{ $alat->kategori->nama_kategori ?? 'Umum' }}
                </span>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-2.5 leading-tight">{{ $alat->nama_alat }}</h1>

                <!-- Status Pills -->
                <div class="mt-5 grid grid-cols-2 gap-3">
                    <div class="bg-emerald-50 border border-emerald-200 rounded-lg p-3.5">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-800">Stok Tersedia</p>
                        <p class="text-2xl font-extrabold text-emerald-700 mt-0.5 tabular-nums">{{ $alat->stok }} <span class="text-xs font-medium text-emerald-700">Unit</span></p>
                    </div>
                    <div class="bg-slate-50 border border-slate-200 rounded-lg p-3.5">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Kondisi Alat</p>
                        <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $alat->status_kondisi }}</p>
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="mt-6">
                    <h2 class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Deskripsi & Spesifikasi</h2>
                    <p class="text-xs sm:text-sm text-slate-700 mt-2 leading-relaxed whitespace-pre-line bg-slate-50 p-4 rounded-lg border border-slate-200">
                        {{ $alat->deskripsi ?: 'Tidak ada deskripsi rinci untuk perlengkapan ini.' }}
                    </p>
                </div>
            </div>

            <!-- Form Pengajuan Langsung -->
            <form action="{{ route('peminjam.ajukan') }}" method="POST" class="mt-6 border-t border-slate-200 pt-6">
                @csrf
                <input type="hidden" name="alat_id" value="{{ $alat->id }}">

                <div class="grid sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="jumlah" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Jumlah Pinjam (Max: {{ $alat->stok }})</label>
                        <input id="jumlah" type="number" name="jumlah" value="1" min="1" max="{{ $alat->stok }}" required
                            class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900">
                    </div>
                    <div>
                        <label for="tgl_kembali_plan" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Rencana Tanggal Pengembalian</label>
                        <input id="tgl_kembali_plan" type="date" name="tgl_kembali_plan" min="{{ now()->addDay()->format('Y-m-d') }}" required
                            class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900">
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-orange-600 hover:bg-orange-700 text-white font-semibold text-sm py-2.5 rounded-lg transition-colors flex items-center justify-center gap-2 cursor-pointer">
                    <span>Ajukan Peminjaman Sekarang</span>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
