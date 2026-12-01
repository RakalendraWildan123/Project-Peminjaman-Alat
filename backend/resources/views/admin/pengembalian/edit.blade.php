@extends('layouts.app')

@section('title', 'Edit Pengembalian - Panel Admin')
@section('header-title', 'Edit Data Pengembalian')

@section('content')
<div class="max-w-xl bg-white rounded-xl border border-slate-200 p-6">
    <div class="mb-5 p-3.5 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-700 space-y-1.5">
        <div><span class="text-slate-500">Peminjam:</span> <strong class="text-slate-900">{{ $pengembalian->peminjaman->user->name ?? '-' }}</strong></div>
        <div class="flex flex-wrap items-center gap-1.5">
            <span class="text-slate-500">Alat:</span>
            @foreach($pengembalian->peminjaman->detailPinjam as $d)
                <span class="bg-white border border-slate-200 px-2 py-0.5 rounded font-medium text-slate-800">{{ $d->alat->nama_alat ?? '-' }}</span>
            @endforeach
        </div>
    </div>

    <form action="{{ route('admin.pengembalian.update', $pengembalian->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-slate-700 text-xs font-bold uppercase tracking-wider mb-1.5">Kondisi Alat</label>
            <select name="kondisi_kembali" required class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900">
                @foreach(['Baik', 'Rusak Ringan', 'Rusak Berat', 'Hilang'] as $opt)
                    <option value="{{ $opt }}" {{ $pengembalian->kondisi_kembali == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                @endforeach
            </select>
        </div>

        <div class="pb-2">
            <label class="block text-slate-700 text-xs font-bold uppercase tracking-wider mb-1.5">Denda (Rp)</label>
            <input type="number" name="denda" value="{{ $pengembalian->denda }}" min="0"
                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900">
        </div>

        <div class="flex justify-end gap-2 pt-4 border-t border-slate-200">
            <a href="{{ route('admin.pengembalian.riwayat') }}" class="bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-colors">Batal</a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-colors cursor-pointer">Perbarui</button>
        </div>
    </form>
</div>
@endsection
