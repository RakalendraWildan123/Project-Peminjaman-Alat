@extends('layouts.app')

@section('title', 'Tambah Alat - Panel Admin')
@section('header-title', 'Tambah Alat Baru')

@section('content')
<div class="max-w-2xl bg-white rounded-xl border border-slate-200 p-6">
    <form action="{{ route('admin.alat.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div>
            <label class="block text-slate-700 text-xs font-bold uppercase tracking-wider mb-1.5">Nama Alat</label>
            <input type="text" name="nama_alat" value="{{ old('nama_alat') }}" required placeholder="Contoh: Multimeter Digital"
                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900">
            @error('nama_alat') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-slate-700 text-xs font-bold uppercase tracking-wider mb-1.5">Kategori</label>
            <select name="kategori_id" required class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm text-slate-900 bg-white focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900">
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </select>
            @error('kategori_id') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-slate-700 text-xs font-bold uppercase tracking-wider mb-1.5">Stok</label>
                <input type="number" name="stok" value="{{ old('stok', 1) }}" min="0" required
                    class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900">
                @error('stok') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-slate-700 text-xs font-bold uppercase tracking-wider mb-1.5">Status Kondisi</label>
                <input type="text" name="status_kondisi" value="{{ old('status_kondisi', 'Baik') }}" required placeholder="Contoh: Baik / Rusak Ringan"
                    class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900">
                @error('status_kondisi') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <div>
            <label class="block text-slate-700 text-xs font-bold uppercase tracking-wider mb-1.5">Deskripsi (Opsional)</label>
            <textarea name="deskripsi" rows="3" placeholder="Keterangan tambahan tentang alat..."
                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900">{{ old('deskripsi') }}</textarea>
            @error('deskripsi') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="pb-2">
            <label class="block text-slate-700 text-xs font-bold uppercase tracking-wider mb-1.5">Gambar Alat (Opsional)</label>
            <input type="file" name="gambar" accept="image/*"
                class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border file:border-slate-300 file:text-xs file:font-semibold file:bg-white file:text-slate-700 hover:file:bg-slate-50 cursor-pointer">
            @error('gambar') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="flex justify-end gap-2 pt-4 border-t border-slate-200">
            <a href="{{ route('admin.alat.index') }}"
                class="bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-colors">Batal</a>
            <button type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-colors cursor-pointer">Simpan</button>
        </div>
    </form>
</div>
@endsection
