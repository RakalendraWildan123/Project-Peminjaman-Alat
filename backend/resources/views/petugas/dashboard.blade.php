@extends('layouts.app')

@section('title', 'Dashboard Petugas - AlatKu')
@section('header-title', 'Dashboard Operasional Petugas')

@section('content')
    <!-- 1. HEADER RINGKAS -->
    <div class="bg-white rounded-xl p-5 sm:p-6 border border-slate-200 mb-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-semibold mb-2">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                <span>Petugas Operasional Aktif</span>
            </div>
            <h2 class="text-lg sm:text-xl font-bold tracking-tight text-slate-900">
                Halo, {{ auth()->user()->name }}
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                Pantau pengajuan baru, verifikasi pengembalian fisik alat, atau cetak laporan transaksi.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('petugas.peminjaman.index') }}"
               class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs sm:text-sm px-4 py-2 rounded-lg transition-colors">
                <span>Persetujuan Pinjam ({{ $totalMenunggu }})</span>
            </a>
            <a href="{{ route('petugas.pengembalian.index') }}"
               class="inline-flex items-center gap-1.5 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs sm:text-sm px-4 py-2 rounded-lg border border-slate-300 transition-colors">
                <span>Pantau Pengembalian</span>
            </a>
            <a href="{{ route('petugas.laporan.index') }}"
               class="inline-flex items-center gap-1.5 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs sm:text-sm px-4 py-2 rounded-lg border border-slate-300 transition-colors">
                <span>Cetak Laporan</span>
            </a>
        </div>
    </div>

    <!-- 2. STATS CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl p-5 border border-slate-200 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Menunggu Persetujuan</p>
                <p class="text-2xl font-extrabold text-amber-600 mt-1 tabular-nums">{{ $totalMenunggu }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Pengajuan butuh verifikasi</p>
            </div>
            <div class="w-11 h-11 rounded-lg bg-amber-50 border border-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Sedang Dipinjam</p>
                <p class="text-2xl font-extrabold text-blue-700 mt-1 tabular-nums">{{ $totalDipinjam }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Unit alat aktif di luar</p>
            </div>
            <div class="w-11 h-11 rounded-lg bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Pengembalian Bulan Ini</p>
                <p class="text-2xl font-extrabold text-emerald-700 mt-1 tabular-nums">{{ $totalPengembalianBulanIni }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Selesai terverifikasi</p>
            </div>
            <div class="w-11 h-11 rounded-lg bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Denda Terkumpul</p>
                <p class="text-2xl font-extrabold text-red-600 mt-1 tabular-nums">Rp {{ number_format($totalDendaBulanIni) }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Periode bulan berjalan</p>
            </div>
            <div class="w-11 h-11 rounded-lg bg-red-50 border border-red-100 text-red-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- 3. TABEL PENGAJUAN TERBARU -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                <h3 class="font-bold text-slate-900 text-sm sm:text-base">Pengajuan Terbaru Menunggu Persetujuan</h3>
            </div>
            <a href="{{ route('petugas.peminjaman.index') }}"
               class="text-xs font-semibold text-emerald-700 hover:underline flex items-center gap-1">
                <span>Buka Panel Persetujuan</span>
                <span>&rarr;</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-[11px] uppercase tracking-wider font-bold border-b border-slate-200">
                        <th class="py-3 px-4">Peminjam</th>
                        <th class="py-3 px-4">Detail Alat</th>
                        <th class="py-3 px-4">Rencana Kembali</th>
                        <th class="py-3 px-4 text-center">Aksi Cepat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-slate-700">
                    @forelse($peminjamanTerbaru as $item)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="py-3.5 px-4">
                            <div class="font-semibold text-slate-900">{{ $item->user->name ?? 'User Dihapus' }}</div>
                            <div class="text-[11px] text-slate-500 tabular-nums">ID: #{{ $item->id }} • {{ $item->tgl_pinjam }}</div>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($item->detailPinjam as $d)
                                    <span class="bg-slate-100 text-slate-700 font-medium px-2 py-0.5 rounded border border-slate-200 text-[11px]">
                                        {{ $d->alat->nama_alat ?? 'Alat Dihapus' }} ({{ $d->jumlah }} unit)
                                    </span>
                                @endforeach
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-slate-700 font-medium tabular-nums">
                            {{ $item->tgl_kembali_plan }}
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <a href="{{ route('petugas.peminjaman.index') }}"
                               class="inline-flex items-center gap-1 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3 py-1.5 rounded-md transition-colors">
                                <span>Verifikasi</span>
                                <span>&rarr;</span>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-10 text-center text-slate-500">
                            Tidak ada pengajuan peminjaman baru yang menunggu verifikasi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
