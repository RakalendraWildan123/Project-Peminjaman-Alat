@extends('layouts.app')

@section('title', 'Riwayat Pengembalian - Panel Admin')
@section('header-title', 'Riwayat Pengembalian Alat')

@section('content')
    <div class="bg-white rounded-xl overflow-hidden border border-slate-200">
        <div class="p-5 border-b border-slate-200 bg-slate-50 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <h3 class="text-sm sm:text-base font-bold text-slate-900">Data Pengembalian</h3>
            <form action="{{ route('admin.pengembalian.riwayat') }}" method="GET" class="flex w-full sm:w-auto">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama peminjam/kondisi..." class="w-full sm:w-64 px-3.5 py-2 text-xs sm:text-sm border border-slate-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900 bg-white">
                <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 text-xs sm:text-sm font-semibold rounded-r-lg transition-colors">Cari</button>
            </form>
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
                        <th class="py-3 px-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-slate-700 text-sm">
                    @forelse($pengembalians as $p)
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
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 text-xs font-semibold rounded-md border @if(str_contains(strtolower($p->kondisi_kembali), 'baik')) bg-emerald-50 text-emerald-700 border-emerald-200 @else bg-amber-50 text-amber-800 border-amber-200 @endif">
                                    {{ $p->kondisi_kembali }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 font-medium tabular-nums">{{ $p->denda > 0 ? 'Rp ' . number_format($p->denda) : '-' }}</td>
                            <td class="py-3.5 px-4 text-slate-600">{{ $p->petugas->name ?? '-' }}</td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.pengembalian.edit', $p->id) }}" class="bg-white hover:bg-amber-50 text-amber-700 border border-amber-300 px-2.5 py-1 rounded-md text-xs font-semibold transition-colors">Edit</a>
                                    <form action="{{ route('admin.pengembalian.destroy', $p->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmHapus(this, 'Data pengembalian {{ addslashes($p->peminjaman->user->name ?? 'ini') }}')"
                                            class="bg-white hover:bg-red-50 text-red-700 border border-red-300 px-2.5 py-1 rounded-md text-xs font-semibold transition-colors cursor-pointer">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-8 text-center text-slate-500">Belum ada data pengembalian.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-200 bg-slate-50">{{ $pengembalians->links() }}</div>
    </div>
@endsection
