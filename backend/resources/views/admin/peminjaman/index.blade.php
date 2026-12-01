@extends('layouts.app')

@section('title', 'Kelola Peminjaman – Panel Admin')
@section('header-title', 'Manajemen Transaksi Peminjaman')

@section('content')
    <div class="bg-white rounded-xl overflow-hidden border border-slate-200">
        <div class="p-5 border-b border-slate-200 bg-slate-50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <h3 class="text-sm sm:text-base font-bold text-slate-900">Daftar Transaksi Peminjaman</h3>

            <div class="flex flex-wrap items-center gap-2.5 w-full md:w-auto">
                <form action="{{ route('admin.peminjaman.index') }}" method="GET" class="flex flex-1 md:w-80">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama peminjam / status..."
                        class="w-full px-3.5 py-2 text-xs sm:text-sm border border-slate-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900 bg-white">

                    <button type="submit"
                        class="bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 text-xs sm:text-sm font-semibold rounded-r-lg transition-colors">
                        Cari
                    </button>

                    @if(request('search'))
                        <a href="{{ route('admin.peminjaman.index') }}"
                            class="ml-2 bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 px-3 py-2 text-xs sm:text-sm font-semibold rounded-lg flex items-center transition-colors">
                            Reset
                        </a>
                    @endif
                </form>

                <a href="{{ route('admin.peminjaman.create') }}"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-semibold px-4 py-2 rounded-lg transition-colors whitespace-nowrap">
                    + Tambah Peminjaman
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200">
                        <th class="py-3 px-4">Peminjam</th>
                        <th class="py-3 px-4">Alat yang Dipinjam</th>
                        <th class="py-3 px-4">Tgl Pinjam / Rencana Kembali</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200 text-slate-700 text-sm">
                    @forelse($peminjamans as $peminjaman)
                        <tr class="hover:bg-slate-50 transition-colors align-top">
                            <td class="py-3.5 px-4 font-semibold text-slate-900">
                                {{ $peminjaman->user->name ?? 'User Dihapus' }}
                            </td>

                            <td class="py-3.5 px-4">
                                <ul class="space-y-1">
                                    @forelse($peminjaman->detailPinjam ?? [] as $detail)
                                        <li class="flex items-center gap-1.5">
                                            <span class="font-medium text-slate-800">{{ $detail->alat->nama_alat ?? 'Alat Dihapus' }}</span>
                                            <span class="text-[11px] bg-slate-100 border border-slate-200 text-slate-600 px-1.5 py-0.5 rounded font-semibold tabular-nums">
                                                {{ $detail->jumlah }} pcs
                                            </span>
                                        </li>
                                    @empty
                                        <li class="text-slate-400 italic text-xs">Tidak ada detail alat.</li>
                                    @endforelse
                                </ul>
                            </td>

                            <td class="py-3.5 px-4 text-xs text-slate-600 tabular-nums">
                                <span class="block">Pinjam: {{ $peminjaman->tgl_pinjam }}</span>
                                <span class="block font-semibold text-slate-900 mt-0.5">
                                    Rencana: {{ $peminjaman->tgl_kembali_plan }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 text-xs font-semibold rounded-md border
                                    @if($peminjaman->status == 'diajukan') bg-amber-50 text-amber-800 border-amber-200
                                    @elseif($peminjaman->status == 'dipinjam') bg-blue-50 text-blue-700 border-blue-200
                                    @elseif(in_array($peminjaman->status, ['selesai', 'dikembalikan'])) bg-emerald-50 text-emerald-700 border-emerald-200
                                    @elseif($peminjaman->status == 'telat') bg-purple-50 text-purple-700 border-purple-200
                                    @elseif($peminjaman->status == 'ditolak') bg-red-50 text-red-700 border-red-200
                                    @else bg-slate-100 text-slate-700 border-slate-200
                                    @endif">
                                    {{ ucfirst($peminjaman->status) }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4">
                                <form action="{{ route('admin.peminjaman.updateStatus', $peminjaman->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <select name="status" onchange="this.form.submit()"
                                        class="text-xs font-semibold border border-slate-300 bg-white rounded-md px-2.5 py-1.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900 cursor-pointer">
                                        <option value="diajukan" {{ $peminjaman->status == 'diajukan' ? 'selected' : '' }}>Diajukan</option>
                                        <option value="dipinjam" {{ $peminjaman->status == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                                        <option value="selesai" {{ in_array($peminjaman->status, ['selesai', 'dikembalikan']) ? 'selected' : '' }}>Selesai</option>
                                        <option value="telat" {{ $peminjaman->status == 'telat' ? 'selected' : '' }}>Telat</option>
                                        <option value="ditolak" {{ $peminjaman->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                    </select>
                                </form>

                                <p class="text-[11px] text-slate-400 mt-1.5">
                                    Tersimpan sebagai arsip.
                                </p>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-500">
                                Belum ada data peminjaman.
                            </td>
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
