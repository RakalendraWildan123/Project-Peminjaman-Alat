@extends('layouts.peminjam')

@section('title', 'Dashboard Peminjam - AlatKu')
@section('header-title', 'Dashboard Peminjam')

@section('content')
    <!-- 1. HEADER RINGKAS -->
    <div class="bg-white rounded-xl p-5 sm:p-6 border border-slate-200 mb-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-orange-50 text-orange-700 border border-orange-200 text-[11px] font-semibold mb-2">
                <span>Portal Peminjam Mandiri</span>
            </div>
            <h2 class="text-lg sm:text-xl font-bold tracking-tight text-slate-900">
                Halo, {{ auth()->user()->name }}
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                Pantau pengajuan alat Anda, ajukan pengembalian sebelum jatuh tempo, atau cari perlengkapan di katalog.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('peminjam.katalog') }}"
               class="inline-flex items-center gap-1.5 bg-orange-600 hover:bg-orange-700 text-white font-semibold text-xs sm:text-sm px-4 py-2 rounded-lg transition-colors">
                <span>Jelajahi Katalog Alat</span>
            </a>
            <a href="{{ route('peminjam.riwayat') }}"
               class="inline-flex items-center gap-1.5 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs sm:text-sm px-4 py-2 rounded-lg border border-slate-300 transition-colors">
                <span>Lihat Status Pesanan</span>
            </a>
        </div>
    </div>

    <!-- 2. STATS CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl p-5 border border-slate-200 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Sedang Dipinjam</p>
                <p class="text-2xl font-extrabold text-blue-700 mt-1 tabular-nums">{{ $totalDipinjam }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Alat di tangan Anda</p>
            </div>
            <div class="w-11 h-11 rounded-lg bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Menunggu Verifikasi</p>
                <p class="text-2xl font-extrabold text-amber-600 mt-1 tabular-nums">{{ $totalDiajukan }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Diproses oleh petugas</p>
            </div>
            <div class="w-11 h-11 rounded-lg bg-amber-50 border border-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Selesai Dikembalikan</p>
                <p class="text-2xl font-extrabold text-emerald-700 mt-1 tabular-nums">{{ $totalSelesai }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Riwayat sukses</p>
            </div>
            <div class="w-11 h-11 rounded-lg bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Katalog Tersedia</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1 tabular-nums">{{ $totalAlatTersedia }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Item siap dipinjam</p>
            </div>
            <div class="w-11 h-11 rounded-lg bg-slate-100 border border-slate-200 text-slate-700 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- 3. BAGIAN PINJAMAN AKTIF -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden mb-6">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                <h3 class="font-bold text-slate-900 text-sm sm:text-base">Alat yang Sedang Dipinjam</h3>
            </div>
            <span class="text-xs text-slate-600 font-semibold tabular-nums">
                {{ $pinjamanAktif->count() }} peminjaman aktif
            </span>
        </div>

        @if($pinjamanAktif->count() > 0)
            <div class="divide-y divide-slate-200">
                @foreach($pinjamanAktif as $pinjam)
                <div class="p-5 flex flex-col md:flex-row md:items-center justify-between gap-4 hover:bg-slate-50 transition-colors">
                    <div class="space-y-2 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            @foreach($pinjam->detailPinjam as $det)
                                <span class="inline-flex items-center gap-1.5 bg-slate-100 text-slate-800 font-semibold text-xs px-2.5 py-1 rounded-md border border-slate-200">
                                    <span>{{ $det->alat->nama_alat ?? 'Alat Dihapus' }}</span>
                                    <span class="bg-white border border-slate-200 text-slate-700 text-[10px] px-1.5 py-0.5 rounded font-bold tabular-nums">
                                        {{ $det->jumlah }} unit
                                    </span>
                                </span>
                            @endforeach
                        </div>
                        <div class="flex flex-wrap items-center gap-4 text-xs text-slate-500 tabular-nums">
                            <span>Tgl Pinjam: <strong class="text-slate-800">{{ $pinjam->tgl_pinjam }}</strong></span>
                            <span>Batas Kembali: <strong class="text-slate-900">{{ $pinjam->tgl_kembali_plan }}</strong></span>
                        </div>
                    </div>

                    <div class="shrink-0 flex items-center gap-2">
                        @if($pinjam->permintaan_kembali)
                            <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-800 border border-amber-200 text-xs font-semibold px-3 py-1.5 rounded-lg">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                                Menunggu Verifikasi Petugas
                            </span>
                        @else
                            <form action="{{ route('peminjam.pengembalian.ajukan', $pinjam->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="button" onclick="confirmAjukanKembali(this)"
                                    class="inline-flex items-center gap-1.5 bg-orange-600 hover:bg-orange-700 text-white font-semibold text-xs px-4 py-2 rounded-lg transition-colors cursor-pointer">
                                    <span>Ajukan Pengembalian</span>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="p-8 text-center">
                <h4 class="font-bold text-slate-800 text-sm">Tidak Ada Alat yang Sedang Dipinjam</h4>
                <p class="text-xs text-slate-500 max-w-md mx-auto mt-1 mb-4">
                    Semua pinjaman Anda telah terselesaikan. Anda dapat meminjam alat baru kapan saja melalui katalog.
                </p>
                <a href="{{ route('peminjam.katalog') }}"
                   class="inline-flex items-center gap-1.5 bg-orange-600 hover:bg-orange-700 text-white text-xs font-semibold px-4 py-2 rounded-lg transition-colors">
                    Buka Katalog Alat &rarr;
                </a>
            </div>
        @endif
    </div>

    <!-- 4. DUA KOLOM: RIWAYAT TERBARU & REKOMENDASI ALAT -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Kolom Kiri: Riwayat Pengajuan Terkini -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col justify-between">
            <div>
                <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                    <h3 class="font-bold text-slate-900 text-sm sm:text-base">Riwayat & Pengajuan Terkini</h3>
                    <a href="{{ route('peminjam.riwayat') }}" class="text-xs font-semibold text-orange-700 hover:underline">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 text-[11px] uppercase tracking-wider font-bold border-b border-slate-200">
                                <th class="py-3 px-4">Tanggal</th>
                                <th class="py-3 px-4">Alat Dipinjam</th>
                                <th class="py-3 px-4">Rencana Kembali</th>
                                <th class="py-3 px-4 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 text-slate-700">
                            @forelse($riwayatTerbaru as $item)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="py-3.5 px-4 whitespace-nowrap text-slate-600 tabular-nums">
                                    {{ \Carbon\Carbon::parse($item->tgl_pinjam)->format('d M Y') }}
                                </td>
                                <td class="py-3.5 px-4 font-semibold text-slate-900">
                                    <ul class="space-y-0.5">
                                        @foreach($item->detailPinjam as $det)
                                            <li>{{ $det->alat->nama_alat ?? 'Alat Dihapus' }} ({{ $det->jumlah }})</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap text-slate-700 tabular-nums">
                                    {{ \Carbon\Carbon::parse($item->tgl_kembali_plan)->format('d M Y') }}
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    @if($item->status == 'diajukan')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                            Diajukan
                                        </span>
                                    @elseif($item->status == 'dipinjam')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                            Dipinjam
                                        </span>
                                    @elseif($item->status == 'selesai')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Selesai
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-red-50 text-red-700 border border-red-200">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-slate-500">
                                    Belum ada catatan riwayat peminjaman.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="p-4 border-t border-slate-200 bg-slate-50 text-right">
                <a href="{{ route('peminjam.riwayat') }}" class="text-xs font-semibold text-slate-700 hover:text-slate-900">
                    Kelola Semua Pesanan &rarr;
                </a>
            </div>
        </div>

        <!-- Kolom Kanan: Rekomendasi Alat Siap Pinjam -->
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col justify-between">
            <div>
                <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                    <h3 class="font-bold text-slate-900 text-sm sm:text-base">Alat Tersedia</h3>
                    <a href="{{ route('peminjam.katalog') }}" class="text-xs font-semibold text-orange-700 hover:underline">
                        Semua &rarr;
                    </a>
                </div>

                <div class="p-4 space-y-2.5">
                    @forelse($rekomendasiAlat as $alat)
                    <div class="flex items-center gap-3 p-2.5 rounded-lg hover:bg-slate-50 border border-slate-200 transition-colors">
                        <div class="w-11 h-11 rounded-md bg-slate-100 border border-slate-200 flex items-center justify-center overflow-hidden shrink-0 text-slate-400">
                            @if($alat->gambar)
                                <img src="{{ asset($alat->gambar) }}" alt="{{ $alat->nama_alat }}" class="w-full h-full object-cover">
                            @else
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                </svg>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="text-xs font-bold text-slate-900 truncate">{{ $alat->nama_alat }}</h4>
                            <p class="text-[11px] text-slate-500 truncate">{{ $alat->kategori->nama_kategori ?? 'Umum' }}</p>
                            <span class="inline-block mt-1 text-[10px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded tabular-nums">
                                Stok: {{ $alat->stok }}
                            </span>
                        </div>
                        <a href="{{ route('peminjam.alat.show', $alat->id) }}"
                           class="text-xs font-semibold text-orange-700 hover:text-white hover:bg-orange-600 border border-orange-300 hover:border-orange-600 px-2.5 py-1.5 rounded-md transition-colors shrink-0">
                            Pinjam
                        </a>
                    </div>
                    @empty
                    <p class="text-center text-xs text-slate-500 py-6">Katalog sedang kosong.</p>
                    @endforelse
                </div>
            </div>

            <div class="p-4 border-t border-slate-200 bg-slate-50">
                <a href="{{ route('peminjam.katalog') }}"
                   class="w-full block text-center bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold py-2 rounded-lg transition-colors">
                    Buka Seluruh Katalog
                </a>
            </div>
        </div>

    </div>
@endsection
