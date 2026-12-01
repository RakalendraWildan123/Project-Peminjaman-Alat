@extends('layouts.peminjam')

@section('title', 'Katalog Alat - AlatKu')
@section('header-title', 'Katalog Alat Tersedia')

@section('content')
    <!-- FILTER & PENCARIAN -->
    <div class="bg-white rounded-xl p-4 sm:p-5 border border-slate-200 mb-6">
        <form action="{{ route('peminjam.katalog') }}" method="GET" class="flex flex-col md:flex-row gap-3 justify-between items-center">
            <div class="relative w-full md:w-96">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama alat..."
                    class="w-full pl-10 pr-4 py-2 text-xs sm:text-sm bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900">
            </div>

            <div class="flex items-center gap-2 w-full md:w-auto">
                <select name="kategori_id" onchange="this.form.submit()"
                        class="w-full md:w-auto px-3.5 py-2 text-xs sm:text-sm bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900 text-slate-700 font-medium cursor-pointer">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>

                <button type="submit"
                        class="bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs sm:text-sm px-4 py-2 rounded-lg transition-colors whitespace-nowrap cursor-pointer">
                    Filter
                </button>

                @if(request('search') || request('kategori_id'))
                    <a href="{{ route('peminjam.katalog') }}"
                       class="bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs sm:text-sm font-semibold px-3.5 py-2 rounded-lg transition-colors whitespace-nowrap">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- DAFTAR GRID ALAT -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-5">
        @forelse($alats as $alat)
        <div class="group bg-white rounded-xl border border-slate-200 hover:border-slate-300 transition-colors overflow-hidden flex flex-col justify-between">
            <div>
                <!-- Gambar Alat -->
                <div class="aspect-video sm:aspect-square bg-slate-100 relative overflow-hidden flex items-center justify-center border-b border-slate-200 text-slate-400">
                    @if($alat->gambar_url)
                        <img src="{{ $alat->gambar_url }}" alt="{{ $alat->nama_alat }}"
                             onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                             class="w-full h-full object-cover">
                        <svg class="w-12 h-12 hidden" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    @else
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    @endif

                    <!-- Badge Kategori -->
                    <span class="absolute top-3 left-3 bg-slate-900 text-white text-[11px] font-semibold px-2.5 py-0.5 rounded-md">
                        {{ $alat->kategori->nama_kategori ?? 'Umum' }}
                    </span>

                    <!-- Badge Kondisi -->
                    <span class="absolute top-3 right-3 text-[10px] font-bold px-2 py-0.5 rounded-md {{ $alat->status_kondisi == 'Baik' ? 'bg-emerald-600 text-white' : 'bg-amber-600 text-white' }}">
                        {{ $alat->status_kondisi }}
                    </span>
                </div>

                <!-- Konten Teks -->
                <div class="p-4">
                    <h3 class="font-bold text-slate-900 text-sm line-clamp-1">
                        {{ $alat->nama_alat }}
                    </h3>

                    <div class="mt-2.5 flex items-center justify-between text-xs">
                        <span class="text-slate-500">Ketersediaan:</span>
                        <span class="font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-md tabular-nums">
                            {{ $alat->stok }} Unit Tersedia
                        </span>
                    </div>

                    @if($alat->deskripsi)
                        <p class="mt-2 text-xs text-slate-500 line-clamp-2 leading-relaxed">
                            {{ $alat->deskripsi }}
                        </p>
                    @endif
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="p-4 pt-0 space-y-2">
                <button type="button" onclick="document.getElementById('modal-{{ $alat->id }}').classList.remove('hidden')"
                    class="w-full bg-orange-600 hover:bg-orange-700 text-white font-semibold text-xs py-2 rounded-lg transition-colors flex items-center justify-center gap-1.5 cursor-pointer">
                    <span>Ajukan Peminjaman</span>
                </button>
                <a href="{{ route('peminjam.alat.show', $alat->id) }}"
                    class="w-full block text-center bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs py-2 rounded-lg border border-slate-300 transition-colors">
                    Lihat Detail Alat
                </a>
            </div>
        </div>

        <!-- MODAL AJUKAN PEMINJAMAN -->
        <div id="modal-{{ $alat->id }}" class="hidden fixed inset-0 bg-slate-950/50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-xl border border-slate-200 shadow-lg p-6 w-full max-w-md">
                <div class="flex items-start justify-between pb-3 mb-4 border-b border-slate-200">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-orange-700 bg-orange-50 border border-orange-200 px-2 py-0.5 rounded">
                            Pengajuan Pinjam
                        </span>
                        <h4 class="font-bold text-slate-900 text-base mt-1.5">{{ $alat->nama_alat }}</h4>
                    </div>
                    <button type="button" onclick="document.getElementById('modal-{{ $alat->id }}').classList.add('hidden')"
                            class="text-slate-400 hover:text-slate-700 p-1 rounded-md cursor-pointer">
                        ✕
                    </button>
                </div>

                <form action="{{ route('peminjam.ajukan') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="alat_id" value="{{ $alat->id }}">

                    <div class="p-3 bg-slate-50 border border-slate-200 rounded-lg text-xs flex justify-between items-center text-slate-600">
                        <span>Maksimal Unit:</span>
                        <span class="font-bold text-slate-900 tabular-nums">{{ $alat->stok }} Unit</span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Jumlah Unit</label>
                        <input type="number" name="jumlah" value="1" min="1" max="{{ $alat->stok }}" required
                            class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Rencana Tanggal Pengembalian</label>
                        <input type="date" name="tgl_kembali_plan" min="{{ now()->addDay()->format('Y-m-d') }}" required
                            class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900">
                        <p class="text-[11px] text-slate-500 mt-1">Pilih tanggal rencana Anda mengembalikan alat ke petugas.</p>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-200">
                        <button type="button" onclick="document.getElementById('modal-{{ $alat->id }}').classList.add('hidden')"
                            class="bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 font-semibold px-4 py-2 rounded-lg text-xs transition-colors cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                            class="bg-orange-600 hover:bg-orange-700 text-white font-semibold px-4 py-2 rounded-lg text-xs transition-colors cursor-pointer">
                            Kirim Pengajuan
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @empty
        <div class="col-span-full py-14 text-center bg-white rounded-xl border border-slate-200 p-8">
            <h3 class="font-bold text-slate-800 text-base">Tidak Ditemukan Alat</h3>
            <p class="text-xs text-slate-500 max-w-sm mx-auto mt-1 mb-4">
                Tidak ada alat yang sesuai dengan kriteria pencarian atau kategori yang dipilih.
            </p>
            <a href="{{ route('peminjam.katalog') }}"
               class="inline-block bg-orange-600 hover:bg-orange-700 text-white text-xs font-semibold px-4 py-2 rounded-lg transition-colors">
                Reset Pencarian
            </a>
        </div>
        @endforelse
    </div>

    <!-- PAGINATION -->
    <div class="mt-6">
        {{ $alats->links() }}
    </div>
@endsection
