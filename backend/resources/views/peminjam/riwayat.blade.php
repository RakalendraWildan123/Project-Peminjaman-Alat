@extends('layouts.peminjam')

@section('title', 'Pesanan & Riwayat - AlatKu')
@section('header-title', 'Status & Riwayat Peminjaman')

@section('content')
    <!-- FILTER STATUS TAB -->
    <div class="flex flex-wrap gap-2 mb-6">
        @foreach(['semua' => 'Semua Pengajuan', 'diajukan' => 'Menunggu (Diajukan)', 'dipinjam' => 'Sedang Dipinjam', 'selesai' => 'Selesai'] as $key => $label)
            <a href="{{ route('peminjam.riwayat', ['tab' => $key]) }}"
               class="px-3.5 py-2 rounded-lg text-xs font-semibold transition-colors {{ $tab == $key ? 'bg-orange-600 text-white' : 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-50' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <!-- LIST RIWAYAT PEMINJAMAN -->
    <div class="space-y-4">
        @forelse($peminjamans as $item)
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <!-- Header Kartu -->
            <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-slate-200">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-md bg-slate-100 border border-slate-200 text-slate-700 flex items-center justify-center text-xs font-bold tabular-nums">
                        #{{ $item->id }}
                    </div>
                    <div>
                        <div class="text-[11px] text-slate-500">Tanggal Pengajuan</div>
                        <div class="text-xs font-bold text-slate-900">
                            {{ \Carbon\Carbon::parse($item->tgl_pinjam)->translatedFormat('l, d F Y') }}
                        </div>
                    </div>
                </div>

                <!-- Status Badge -->
                <div>
                    @if($item->status == 'diajukan')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-md bg-amber-50 text-amber-800 border border-amber-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                            Menunggu Persetujuan
                        </span>
                    @elseif($item->status == 'dipinjam')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-md bg-blue-50 text-blue-700 border border-blue-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                            Sedang Dipinjam
                        </span>
                    @elseif(in_array($item->status, ['selesai', 'dikembalikan']))
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                            Selesai Dikembalikan
                        </span>
                    @elseif($item->status == 'telat')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-md bg-purple-50 text-purple-700 border border-purple-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-purple-600"></span>
                            Telat Dikembalikan
                        </span>
                    @elseif($item->status == 'ditolak')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-md bg-red-50 text-red-700 border border-red-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                            Ditolak
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-md bg-slate-100 text-slate-700 border border-slate-200">
                            {{ ucfirst($item->status) }}
                        </span>
                    @endif
                </div>
            </div>

            <!-- Daftar Alat -->
            <div class="py-3.5 space-y-2">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Daftar Alat yang Dipinjam</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    @foreach($item->detailPinjam as $d)
                    <div class="flex items-center justify-between p-2.5 rounded-lg bg-slate-50 border border-slate-200 text-xs">
                        <span class="font-semibold text-slate-900">
                            {{ $d->alat->nama_alat ?? 'Alat Dihapus' }}
                        </span>
                        <span class="bg-white border border-slate-200 px-2 py-0.5 rounded text-slate-700 font-bold tabular-nums">
                            {{ $d->jumlah }} unit
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Footer Kartu -->
            <div class="pt-3 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                <div class="flex items-center gap-1.5 text-slate-600">
                    <span>Batas Rencana Pengembalian:</span>
                    <strong class="text-slate-900 font-semibold">{{ \Carbon\Carbon::parse($item->tgl_kembali_plan)->translatedFormat('d F Y') }}</strong>
                </div>

                @if($item->status == 'dipinjam')
                    @if($item->permintaan_kembali)
                        <span class="inline-flex items-center gap-1.5 text-blue-700 font-semibold bg-blue-50 px-3 py-1.5 rounded-lg border border-blue-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                            Permintaan kembali sedang diverifikasi petugas
                        </span>
                    @else
                        <form action="{{ route('peminjam.pengembalian.ajukan', $item->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="button" onclick="confirmAjukanKembali(this)"
                                class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg text-xs font-semibold transition-colors cursor-pointer inline-flex items-center gap-1.5">
                                <span>Ajukan Pengembalian</span>
                            </button>
                        </form>
                    @endif
                @endif
            </div>
        </div>
        @empty
        <div class="bg-white rounded-xl border border-slate-200 p-10 text-center">
            <h4 class="font-bold text-slate-800 text-sm">Belum Ada Riwayat Peminjaman</h4>
            <p class="text-xs text-slate-500 max-w-sm mx-auto mt-1 mb-4">
                Pengajuan yang Anda buat akan tercatat secara detail pada halaman ini.
            </p>
            <a href="{{ route('peminjam.katalog') }}"
               class="inline-block bg-orange-600 hover:bg-orange-700 text-white text-xs font-semibold px-4 py-2 rounded-lg transition-colors">
                Jelajahi Katalog &rarr;
            </a>
        </div>
        @endforelse
    </div>

    <!-- PAGINATION -->
    <div class="mt-6">
        {{ $peminjamans->links() }}
    </div>
@endsection
