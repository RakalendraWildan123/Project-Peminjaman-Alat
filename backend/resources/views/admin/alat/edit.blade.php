@extends('layouts.app')

@section('title', 'Edit Alat - Panel Admin')
@section('header-title', 'Edit Data Alat')

@section('content')
<div class="max-w-2xl bg-white rounded-xl border border-slate-200 p-6">
    <form action="{{ route('admin.alat.update', $alat->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-slate-700 text-xs font-bold uppercase tracking-wider mb-1.5">Nama Alat</label>
            <input type="text" name="nama_alat" value="{{ old('nama_alat', $alat->nama_alat) }}" required
                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900">
        </div>

        <div>
            <label class="block text-slate-700 text-xs font-bold uppercase tracking-wider mb-1.5">Kategori</label>
            <select name="kategori_id" required class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm text-slate-900 bg-white focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900">
                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" {{ old('kategori_id', $alat->kategori_id) == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-slate-700 text-xs font-bold uppercase tracking-wider mb-1.5">Stok</label>
                <input type="number" name="stok" value="{{ old('stok', $alat->stok) }}" min="0" required
                    class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900">
            </div>
            <div>
                <label class="block text-slate-700 text-xs font-bold uppercase tracking-wider mb-1.5">Status Kondisi</label>
                <input type="text" name="status_kondisi" value="{{ old('status_kondisi', $alat->status_kondisi) }}" required
                    class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900">
            </div>
        </div>

        <div>
            <label class="block text-slate-700 text-xs font-bold uppercase tracking-wider mb-1.5">Deskripsi</label>
            <textarea name="deskripsi" rows="3"
                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900">{{ old('deskripsi', $alat->deskripsi) }}</textarea>
        </div>

        <div class="pb-2">
            <label class="block text-slate-700 text-xs font-bold uppercase tracking-wider mb-1.5">
                Gambar Alat <span class="text-[11px] text-slate-500 font-normal normal-case">(Kosongkan jika tidak ingin mengubah gambar)</span>
            </label>
            @if($alat->gambar)
                <div class="mb-2.5">
                    <img src="{{ asset($alat->gambar) }}" alt="Preview" class="w-16 h-16 object-cover rounded-lg border border-slate-200">
                </div>
            @endif
            <input type="file" name="gambar" accept="image/*"
                class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border file:border-slate-300 file:text-xs file:font-semibold file:bg-white file:text-slate-700 hover:file:bg-slate-50 cursor-pointer">
        </div>

        <div class="flex justify-end gap-2 pt-4 border-t border-slate-200">
            <a href="{{ route('admin.alat.index') }}"
                class="bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-colors">Batal</a>
            <button type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-colors cursor-pointer">Perbarui</button>
        </div>
    </form>
</div>
@endsection
