@extends('layouts.app')

@section('title', 'Menunggu Pengembalian - Panel Admin')
@section('header-title', 'Menunggu Pengembalian Alat')

@section('content')
    <div class="bg-white rounded-xl overflow-hidden border border-slate-200">
        <div class="p-5 border-b border-slate-200 bg-slate-50 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <h3 class="text-sm sm:text-base font-bold text-slate-900">Daftar Peminjaman</h3>
            <form action="{{ route('admin.pengembalian.menunggu') }}" method="GET" class="flex w-full sm:w-auto">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama peminjam..." class="w-full sm:w-64 px-3.5 py-2 text-xs sm:text-sm border border-slate-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900 bg-white">
                <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 text-xs sm:text-sm font-semibold rounded-r-lg transition-colors">Cari</button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200">
                        <th class="py-3 px-4">Peminjam</th>
                        <th class="py-3 px-4">Alat</th>
                        <th class="py-3 px-4">Rencana Kembali</th>
                        <th class="py-3 px-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-slate-700 text-sm">
                    @forelse($peminjamanAktif as $item)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="py-3.5 px-4 font-semibold text-slate-900">{{ $item->user->name ?? '-' }}</td>
                            <td class="py-3.5 px-4">
                                <div class="flex flex-wrap gap-1.5">
                                    @forelse($item->detailPinjam ?? [] as $d)
                                        <span class="text-xs bg-slate-100 border border-slate-200 text-slate-700 px-2 py-0.5 rounded font-medium">
                                            {{ $d->alat->nama_alat ?? '-' }} ({{ $d->jumlah }} pcs)
                                        </span>
                                    @empty
                                        <span class="text-slate-400 text-xs italic">Tidak ada detail alat</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-xs font-medium text-slate-700 tabular-nums">{{ $item->tgl_kembali_plan }}</td>
                            <td class="py-3.5 px-4">
                                <button type="button" class="bg-slate-900 hover:bg-slate-800 text-white px-3 py-1.5 rounded-md text-xs font-semibold transition-colors cursor-pointer" onclick="document.getElementById('modal-{{ $item->id }}').classList.remove('hidden')">Proses Pengembalian</button>
                                <div id="modal-{{ $item->id }}" class="hidden fixed inset-0 bg-slate-950/50 flex items-center justify-center z-50 p-4">
                                    <div class="bg-white rounded-xl border border-slate-200 shadow-lg p-6 w-full max-w-md">
                                        <h4 class="font-bold text-slate-900 text-base mb-4 pb-3 border-b border-slate-200">Pengembalian - {{ $item->user->name ?? '-' }}</h4>
                                        <form action="{{ route('admin.pengembalian.proses', $item->id) }}" method="POST" class="space-y-4">
                                            @csrf
                                            <div>
                                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Kondisi Alat</label>
                                                <select name="kondisi_kembali" class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900" required>
                                                    <option value="Baik">Baik</option>
                                                    <option value="Rusak Ringan">Rusak Ringan</option>
                                                    <option value="Rusak Berat">Rusak Berat</option>
                                                    <option value="Hilang">Hilang</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Denda (Rp)</label>
                                                <input type="number" name="denda" value="0" min="0" class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900">
                                            </div>
                                            <div class="flex justify-end gap-2 pt-3 border-t border-slate-200">
                                                <button type="button" onclick="document.getElementById('modal-{{ $item->id }}').classList.add('hidden')" class="bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 px-4 py-2 rounded-lg text-xs font-semibold transition-colors cursor-pointer">Batal</button>
                                                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-xs font-semibold transition-colors cursor-pointer">Simpan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-8 text-center text-slate-500">Tidak ada peminjaman yang menunggu dikembalikan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-200 bg-slate-50">{{ $peminjamanAktif->links() }}</div>
    </div>
@endsection
