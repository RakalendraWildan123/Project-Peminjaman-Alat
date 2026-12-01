@extends('layouts.app')

@section('title', 'Cetak Laporan - Dashboard Petugas')
@section('header-title', 'Laporan Transaksi Pengembalian')

@section('content')
<div class="no-print bg-white rounded-xl border border-slate-200 p-5 mb-6">
    <form action="{{ route('petugas.laporan.index') }}" method="GET" class="flex flex-wrap items-end gap-3">
        <div>
            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">Dari Tanggal</label>
            <input type="date" name="tgl_awal" value="{{ $tglAwal }}" class="px-3.5 py-2 text-xs sm:text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900">
        </div>
        <div>
            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">Sampai Tanggal</label>
            <input type="date" name="tgl_akhir" value="{{ $tglAkhir }}" class="px-3.5 py-2 text-xs sm:text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900">
        </div>
        <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 text-xs sm:text-sm font-semibold rounded-lg transition-colors cursor-pointer">Filter</button>
        @if($tglAwal || $tglAkhir)
            <a href="{{ route('petugas.laporan.index') }}" class="bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 px-4 py-2 text-xs sm:text-sm font-semibold rounded-lg transition-colors">Reset</a>
        @endif
        <button type="button" onclick="window.print()" class="ml-auto bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 text-xs sm:text-sm font-semibold rounded-lg transition-colors inline-flex items-center gap-1.5 cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
            </svg>
            <span>Cetak Laporan</span>
        </button>
    </form>
</div>

<div id="area-cetak" class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="text-center p-6 border-b border-slate-200 print-header hidden print:block">
        <h2 class="text-lg font-bold text-slate-900">Laporan Transaksi Pengembalian Alat</h2>
        <p class="text-sm text-slate-600 mt-1">
            Periode: {{ $tglAwal ? \Carbon\Carbon::parse($tglAwal)->format('d M Y') : 'Semua' }}
            s/d {{ $tglAkhir ? \Carbon\Carbon::parse($tglAkhir)->format('d M Y') : 'Sekarang' }}
        </p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200">
                    <th class="py-3 px-4">Peminjam</th>
                    <th class="py-3 px-4">Alat</th>
                    <th class="py-3 px-4">Tgl Kembali</th>
                    <th class="py-3 px-4">Kondisi</th>
                    <th class="py-3 px-4">Denda</th>
                    <th class="py-3 px-4">Diproses Oleh</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-slate-700 text-sm">
                @forelse($laporan as $p)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="py-3.5 px-4 font-semibold text-slate-900">{{ $p->peminjaman->user->name ?? '-' }}</td>
                    <td class="py-3.5 px-4">
                        <div class="flex flex-wrap gap-1">
                            @foreach($p->peminjaman->detailPinjam as $d)
                                <span class="text-xs bg-slate-100 border border-slate-200 text-slate-700 px-2 py-0.5 rounded font-medium">{{ $d->alat->nama_alat ?? '-' }}</span>
                            @endforeach
                        </div>
                    </td>
                    <td class="py-3.5 px-4 text-xs text-slate-700 tabular-nums">{{ $p->tgl_kembali }}</td>
                    <td class="py-3.5 px-4 text-xs font-semibold text-slate-800">{{ $p->kondisi_kembali }}</td>
                    <td class="py-3.5 px-4 font-medium tabular-nums">{{ $p->denda > 0 ? 'Rp ' . number_format($p->denda) : '-' }}</td>
                    <td class="py-3.5 px-4 text-slate-600">{{ $p->petugas->name ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="py-8 text-center text-slate-500">Tidak ada data pada periode ini.</td></tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="bg-slate-50 font-bold text-slate-900 border-t border-slate-200">
                    <td colspan="4" class="py-3.5 px-4 text-right text-xs uppercase tracking-wider text-slate-600">Total Denda:</td>
                    <td colspan="2" class="py-3.5 px-4 tabular-nums">Rp {{ number_format($totalDenda) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
