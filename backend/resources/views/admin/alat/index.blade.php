@extends('layouts.app')

@section('title', 'Kelola Alat - Panel Admin')
@section('header-title', 'Manajemen Data Alat')

@section('content')
    <div class="bg-white rounded-xl overflow-hidden border border-slate-200">
        <div class="p-5 border-b border-slate-200 bg-slate-50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <h3 class="text-sm sm:text-base font-bold text-slate-900">Daftar Alat Laboratorium</h3>

            <div class="flex flex-wrap items-center gap-2.5 w-full md:w-auto">
                <!-- Form Search -->
                <form action="{{ route('admin.alat.index') }}" method="GET" class="flex flex-1 md:w-80">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama alat, kategori..."
                        class="w-full px-3.5 py-2 text-xs sm:text-sm border border-slate-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900 bg-white">
                    <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 text-xs sm:text-sm font-semibold rounded-r-lg transition-colors">
                        Cari
                    </button>
                    @if(request('search'))
                        <a href="{{ route('admin.alat.index') }}"
                           class="ml-2 bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 px-3 py-2 text-xs sm:text-sm font-semibold rounded-lg flex items-center transition-colors">
                            Reset
                        </a>
                    @endif
                </form>

                <!-- Tombol Tambah -->
                <a href="{{ route('admin.alat.create') }}"
                   class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-semibold px-4 py-2 rounded-lg transition-colors whitespace-nowrap">
                    + Tambah Alat
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200">
                        <th class="py-3 px-4">Gambar</th>
                        <th class="py-3 px-4">Nama Alat</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Stok</th>
                        <th class="py-3 px-4">Kondisi</th>
                        <th class="py-3 px-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-slate-700 text-sm">
                    @forelse($alats as $alat)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="py-3 px-4">
                                @if($alat->gambar_url)
                                    <img src="{{ $alat->gambar_url }}" alt="{{ $alat->nama_alat }}"
                                         onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                                         class="w-11 h-11 object-cover rounded-lg border border-slate-200">
                                    <span class="text-xs text-slate-400 italic hidden">Tidak ada</span>
                                @else
                                    <span class="text-xs text-slate-400 italic">Tidak ada</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-semibold text-slate-900">{{ $alat->nama_alat }}</td>
                            <td class="py-3 px-4 text-slate-600">{{ $alat->kategori->nama_kategori ?? '-' }}</td>
                            <td class="py-3 px-4 font-bold text-slate-900 tabular-nums">{{ $alat->stok }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-0.5 text-xs font-semibold rounded-md border
                                    @if(strtolower($alat->status_kondisi) == 'baik') bg-emerald-50 text-emerald-700 border-emerald-200
                                    @else bg-amber-50 text-amber-800 border-amber-200 @endif">
                                    {{ $alat->status_kondisi }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.alat.edit', $alat->id) }}"
                                       class="bg-white hover:bg-amber-50 text-amber-700 border border-amber-300 px-2.5 py-1 rounded-md text-xs font-semibold transition-colors">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.alat.destroy', $alat->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmHapus(this, 'Alat: {{ addslashes($alat->nama_alat) }}')"
                                            class="bg-white hover:bg-red-50 text-red-700 border border-red-300 px-2.5 py-1 rounded-md text-xs font-semibold transition-colors cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-500">Belum ada data alat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-200 bg-slate-50">
            {{ $alats->links() }}
        </div>
    </div>
@endsection
