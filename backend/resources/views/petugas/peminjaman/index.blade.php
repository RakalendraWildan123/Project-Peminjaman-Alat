@extends('layouts.app')

@section('title', 'Persetujuan Peminjaman - Dashboard Petugas')
@section('header-title', 'Daftar Pengajuan Peminjaman Alat')

@section('content')
    <div class="bg-white rounded-xl overflow-hidden border border-slate-200">
        <div class="p-5 border-b border-slate-200 bg-slate-50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <h3 class="text-sm sm:text-base font-bold text-slate-900">Menunggu Verifikasi Persetujuan</h3>
            <form action="{{ route('petugas.peminjaman.index') }}" method="GET" class="flex w-full md:w-auto">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama peminjam..."
                    class="w-full md:w-64 px-3.5 py-2 text-xs sm:text-sm border border-slate-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900 bg-white">
                <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 text-xs sm:text-sm font-semibold rounded-r-lg transition-colors">
                    Cari
                </button>
                @if(request('search'))
                    <a href="{{ route('petugas.peminjaman.index') }}"
                       class="ml-2 bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 px-3 py-2 text-xs sm:text-sm font-semibold rounded-lg flex items-center transition-colors whitespace-nowrap">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200">
                        <th class="py-3 px-4">Peminjam</th>
                        <th class="py-3 px-4">Tanggal Pinjam</th>
                        <th class="py-3 px-4">Rencana Kembali</th>
                        <th class="py-3 px-4">Detail Alat</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-slate-700 text-sm">
                    @forelse($peminjamans as $item)
                    <tr class="hover:bg-slate-50 transition-colors align-top">
                        <td class="py-3.5 px-4 font-semibold text-slate-900">
                            {{ $item->user->name ?? 'User Dihapus' }}
                        </td>
                        <td class="py-3.5 px-4 text-xs text-slate-700 tabular-nums">{{ $item->tgl_pinjam }}</td>
                        <td class="py-3.5 px-4 text-xs text-slate-700 tabular-nums">{{ $item->tgl_kembali_plan }}</td>
                        <td class="py-3.5 px-4">
                            <ul class="space-y-1 text-xs">
                                @foreach($item->detailPinjam as $detail)
                                <li class="flex items-center gap-1.5">
                                    <span class="font-medium text-slate-900">{{ $detail->alat->nama_alat ?? 'Alat Dihapus' }}</span>
                                    <span class="bg-slate-100 border border-slate-200 text-slate-700 px-1.5 py-0.5 rounded font-semibold tabular-nums">
                                        {{ $detail->jumlah }} unit
                                    </span>
                                </li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            @php
                                $alatList = $item->detailPinjam->map(function($d) {
                                    return ($d->alat->nama_alat ?? 'Alat') . ' (' . $d->jumlah . ' unit)';
                                })->implode(', ');
                            @endphp
                            <div class="flex justify-center items-center gap-2">
                                <form action="{{ route('petugas.peminjaman.setujui', $item->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="button"
                                        onclick="confirmSetujui(this, '{{ addslashes($item->user->name ?? 'Peminjam') }}', '{{ addslashes($alatList) }}')"
                                        class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded-md text-xs font-semibold transition-colors inline-flex items-center gap-1 cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                        Setujui
                                    </button>
                                </form>

                                <form action="{{ route('petugas.peminjaman.tolak', $item->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="button"
                                        onclick="confirmTolak(this, '{{ addslashes($item->user->name ?? 'Peminjam') }}')"
                                        class="bg-white hover:bg-red-50 text-red-700 border border-red-300 px-3 py-1.5 rounded-md text-xs font-semibold transition-colors inline-flex items-center gap-1 cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        Tolak
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-slate-500">Tidak ada pengajuan peminjaman baru.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-200 bg-slate-50">
            {{ $peminjamans->links() }}
        </div>
    </div>
@endsection
