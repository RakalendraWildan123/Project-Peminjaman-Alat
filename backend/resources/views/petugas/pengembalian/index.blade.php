@extends('layouts.app')

@section('title', 'Pemantauan Pengembalian - Dashboard Petugas')
@section('header-title', 'Pemantauan Pengembalian Alat')

@section('content')
    <!-- BAGIAN 1: Menunggu Pengembalian -->
    <div class="bg-white rounded-xl overflow-hidden border border-slate-200 mb-6">
        <div class="p-5 border-b border-slate-200 bg-slate-50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <h3 class="text-sm sm:text-base font-bold text-slate-900">Menunggu Pengembalian</h3>
            <form action="{{ route('petugas.pengembalian.index') }}" method="GET" class="flex w-full md:w-auto">
                <input type="hidden" name="search_riwayat" value="{{ request('search_riwayat') }}">
                <input type="text" name="search_aktif" value="{{ request('search_aktif') }}" placeholder="Cari nama peminjam..."
                    class="w-full md:w-64 px-3.5 py-2 text-xs sm:text-sm border border-slate-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900 bg-white">
                <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 text-xs sm:text-sm font-semibold rounded-r-lg transition-colors">Cari</button>
                @if(request('search_aktif'))
                    <a href="{{ route('petugas.pengembalian.index', ['search_riwayat' => request('search_riwayat')]) }}"
                       class="ml-2 bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 px-3 py-2 text-xs sm:text-sm font-semibold rounded-lg flex items-center transition-colors whitespace-nowrap">Reset</a>
                @endif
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
                    <tr class="hover:bg-slate-50 transition-colors align-top">
                        <td class="py-3.5 px-4 font-semibold text-slate-900">
                            <span>{{ $item->user->name ?? '-' }}</span>
                            @if($item->permintaan_kembali)
                                <span class="ml-1.5 text-[11px] bg-orange-50 text-orange-700 border border-orange-200 px-2 py-0.5 rounded-md font-semibold">Diminta kembali</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($item->detailPinjam as $d)
                                    <span class="text-xs bg-slate-100 border border-slate-200 text-slate-700 px-2 py-0.5 rounded font-medium">{{ $d->alat->nama_alat ?? '-' }} ({{ $d->jumlah }} pcs)</span>
                                @endforeach
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-xs font-medium text-slate-700 tabular-nums">{{ $item->tgl_kembali_plan }}</td>
                        <td class="py-3.5 px-4">
                            <button type="button" class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded-md text-xs font-semibold transition-colors cursor-pointer"
                                onclick="document.getElementById('modal-{{ $item->id }}').classList.remove('hidden')">
                                Proses Pengembalian
                            </button>

                            <div id="modal-{{ $item->id }}" class="hidden fixed inset-0 bg-slate-950/50 flex items-center justify-center z-50 p-4">
                                <div class="bg-white rounded-xl border border-slate-200 shadow-lg p-6 w-full max-w-md">
                                    <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-200">
                                        <h4 class="font-bold text-slate-900 text-base">Proses Pengembalian</h4>
                                        <span class="text-xs bg-slate-100 border border-slate-200 text-slate-700 px-2.5 py-1 rounded-md font-semibold">{{ $item->user->name ?? '-' }}</span>
                                    </div>
                                    <form action="{{ route('petugas.pengembalian.proses', $item->id) }}" method="POST" class="space-y-4">
                                        @csrf
                                        <div>
                                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Kondisi Alat Saat Kembali</label>
                                            <select name="kondisi_kembali" class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg bg-white focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900 focus:outline-none" required>
                                                <option value="Baik">Baik (Lengkap & Normal)</option>
                                                <option value="Rusak Ringan">Rusak Ringan</option>
                                                <option value="Rusak Berat">Rusak Berat</option>
                                                <option value="Hilang">Hilang</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Denda Keterlambatan/Kerusakan (Rp)</label>
                                            <input type="number" name="denda" value="0" min="0" class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900 focus:outline-none" placeholder="0">
                                        </div>
                                        <div class="flex justify-end gap-2 pt-3 border-t border-slate-200">
                                            <button type="button" onclick="document.getElementById('modal-{{ $item->id }}').classList.add('hidden')"
                                                class="bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 px-4 py-2 rounded-lg text-xs font-semibold transition-colors cursor-pointer">Batal</button>
                                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-xs font-semibold transition-colors cursor-pointer">Simpan Pengembalian</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="py-8 text-center text-slate-500">Tidak ada alat yang menunggu dikembalikan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-200 bg-slate-50">{{ $peminjamanAktif->links() }}</div>
    </div>

    <!-- BAGIAN 2: Riwayat Pengembalian -->
    <div class="bg-white rounded-xl overflow-hidden border border-slate-200">
        <div class="p-5 border-b border-slate-200 bg-slate-50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <h3 class="text-sm sm:text-base font-bold text-slate-900">Riwayat Pengembalian</h3>
            <form action="{{ route('petugas.pengembalian.index') }}" method="GET" class="flex w-full md:w-auto">
                <input type="hidden" name="search_aktif" value="{{ request('search_aktif') }}">
                <input type="text" name="search_riwayat" value="{{ request('search_riwayat') }}" placeholder="Cari nama peminjam/kondisi..."
                    class="w-full md:w-64 px-3.5 py-2 text-xs sm:text-sm border border-slate-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900 bg-white">
                <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 text-xs sm:text-sm font-semibold rounded-r-lg transition-colors">Cari</button>
                @if(request('search_riwayat'))
                    <a href="{{ route('petugas.pengembalian.index', ['search_aktif' => request('search_aktif')]) }}"
                       class="ml-2 bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 px-3 py-2 text-xs sm:text-sm font-semibold rounded-lg flex items-center transition-colors whitespace-nowrap">Reset</a>
                @endif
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
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-slate-700 text-sm">
                    @forelse($riwayatPengembalian as $p)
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
                            <span class="px-2.5 py-0.5 text-xs font-semibold rounded-md border
                                @if(str_contains(strtolower($p->kondisi_kembali), 'baik')) bg-emerald-50 text-emerald-700 border-emerald-200
                                @else bg-amber-50 text-amber-800 border-amber-200 @endif">
                                {{ $p->kondisi_kembali }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 font-medium tabular-nums">{{ $p->denda > 0 ? 'Rp ' . number_format($p->denda) : '-' }}</td>
                        <td class="py-3.5 px-4 text-slate-600">{{ $p->petugas->name ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="py-8 text-center text-slate-500">Belum ada riwayat pengembalian.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-200 bg-slate-50">{{ $riwayatPengembalian->links() }}</div>
    </div>
@endsection
