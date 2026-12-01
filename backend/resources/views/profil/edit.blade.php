@extends(auth()->user()->role === 'peminjam' ? 'layouts.peminjam' : 'layouts.app')

@php
    $role = auth()->user()->role;
    $isAdmin = $role === 'admin';
    $isPetugas = $role === 'petugas';
    $isPeminjam = $role === 'peminjam';

    $dashboardRoute = $isPeminjam ? route('peminjam.dashboard') : ($isAdmin ? route('admin.dashboard') : route('petugas.dashboard'));

    $themeBtn = $isAdmin
        ? 'bg-indigo-600 hover:bg-indigo-700'
        : ($isPetugas ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-orange-600 hover:bg-orange-700');

    $themeAvatarBg = $isAdmin
        ? 'bg-indigo-600'
        : ($isPetugas ? 'bg-emerald-600' : 'bg-orange-600');

    $themeBadge = $isAdmin
        ? 'bg-indigo-50 text-indigo-700 border-indigo-200'
        : ($isPetugas ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-orange-50 text-orange-700 border-orange-200');

    $roleLabel = $isAdmin ? 'Administrator' : ($isPetugas ? 'Petugas Operasional' : 'Peminjam Alat');
@endphp

@section('title', 'Profil Saya & Pengaturan Akun')
@section('header-title', 'Profil Saya')

@section('content')
<div class="space-y-6 max-w-5xl mx-auto">
    <!-- Navigasi Balik -->
    <div class="flex items-center justify-between">
        <a href="{{ $dashboardRoute }}"
           class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-700 hover:text-slate-900 transition-colors bg-white px-3.5 py-2 rounded-lg border border-slate-200 hover:border-slate-300">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            <span>Kembali ke Dashboard</span>
        </a>

        <span class="inline-flex items-center px-3 py-1 rounded-md text-xs font-semibold {{ $themeBadge }} border">
            {{ $roleLabel }}
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- KOLOM KIRI: RINGKASAN AKUN & TOMBOL LOGOUT -->
        <div class="lg:col-span-4 space-y-5">

            <!-- Card Informasi Pengguna -->
            <div class="bg-white rounded-xl border border-slate-200 p-6 text-center">
                <div class="relative inline-block mb-4">
                    @if($user->foto)
                        <img id="avatar-preview" src="{{ asset($user->foto) }}" alt="Foto Profil"
                             class="w-24 h-24 rounded-xl object-cover border border-slate-200 mx-auto">
                    @else
                        <div id="avatar-preview-fallback"
                             class="w-24 h-24 rounded-xl {{ $themeAvatarBg }} text-white text-3xl font-bold flex items-center justify-center mx-auto">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                </div>

                <h2 class="text-base font-bold text-slate-900">{{ $user->name }}</h2>
                <p class="text-xs text-slate-500 mt-0.5 mb-3">{{ $user->email }}</p>

                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold {{ $themeBadge }} border">
                    {{ $roleLabel }}
                </span>

                <div class="mt-6 pt-5 border-t border-slate-200 text-left text-xs space-y-2.5 text-slate-600">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Nomor HP</span>
                        <span class="font-semibold text-slate-900">{{ $user->no_hp ?? '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Bergabung</span>
                        <span class="font-semibold text-slate-900">{{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Status Sesi</span>
                        <span class="inline-flex items-center gap-1.5 text-emerald-700 font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                            Terhubung
                        </span>
                    </div>
                </div>
            </div>

            <!-- CARD SESI & TOMBOL LOGOUT -->
            <div class="bg-white rounded-xl border border-red-200 p-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-9 h-9 rounded-lg bg-red-50 border border-red-200 text-red-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Sesi Akun & Logout</h3>
                        <p class="text-[11px] text-slate-500">Keluar dari akun ini dengan aman</p>
                    </div>
                </div>

                <p class="text-xs text-slate-600 mb-4 leading-relaxed">
                    Keluar dari sistem untuk mengamankan data dan mencegah akses oleh orang lain pada perangkat ini.
                </p>

                <form action="{{ route('logout') }}" method="POST"
                      data-confirm="Apakah Anda yakin ingin keluar dari sistem inventaris?"
                      data-confirm-title="Keluar dari Akun?"
                      data-confirm-icon="warning"
                      data-confirm-btn="Ya, Logout Sekarang"
                      data-confirm-color="#dc2626">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white font-semibold py-2.5 px-4 rounded-lg transition-colors cursor-pointer text-xs sm:text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        <span>Keluar dari Akun (Logout)</span>
                    </button>
                </form>
            </div>

        </div>

        <!-- KOLOM KANAN: FORMULIR EDIT PROFIL & KATA SANDI -->
        <div class="lg:col-span-8">
            <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8">

                <div class="border-b border-slate-200 pb-4 mb-6">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900">Perbarui Informasi Profil</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Kelola informasi data diri, foto profil, dan kata sandi akun Anda.</p>
                </div>

                <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Upload Foto Profil -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Ganti Foto Profil
                        </label>
                        <div class="flex items-center gap-4">
                            <div class="relative">
                                @if($user->foto)
                                    <img id="form-avatar-thumb" src="{{ asset($user->foto) }}" alt="Preview" class="w-14 h-14 rounded-lg object-cover border border-slate-200">
                                @else
                                    <div id="form-avatar-thumb-fallback" class="w-14 h-14 rounded-lg bg-slate-100 border border-slate-200 text-slate-600 font-bold flex items-center justify-center text-lg">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <input type="file" name="foto" id="foto-input" accept="image/*"
                                    class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border file:border-slate-300 file:text-xs file:font-semibold file:bg-white file:text-slate-700 hover:file:bg-slate-50 cursor-pointer">
                                <p class="text-[11px] text-slate-500 mt-1">Format: JPG, PNG, WEBP. Maksimal ukuran 2MB.</p>
                                @error('foto') <span class="text-red-600 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Nama Lengkap <span class="text-red-600">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                   class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900 transition-colors">
                            @error('name') <span class="text-red-600 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Alamat Email <span class="text-red-600">*</span>
                            </label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                   class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900 transition-colors">
                            @error('email') <span class="text-red-600 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Nomor WhatsApp / HP
                        </label>
                        <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" placeholder="Contoh: 081234567890"
                               class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900 transition-colors">
                        @error('no_hp') <span class="text-red-600 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                    </div>

                    <!-- PEMISAH: GANTI KATA SANDI -->
                    <div class="pt-4 border-t border-slate-200">
                        <div class="flex items-center gap-2 mb-3">
                            <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Keamanan & Ubah Password</h3>
                            <span class="text-[11px] text-slate-500 font-normal">(Kosongkan bila tidak ingin diganti)</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                                    Password Baru
                                </label>
                                <input type="password" name="password" placeholder="Minimal 6 karakter"
                                       class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900 transition-colors">
                                @error('password') <span class="text-red-600 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                                    Konfirmasi Password Baru
                                </label>
                                <input type="password" name="password_confirmation" placeholder="Ulangi password baru"
                                       class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900 transition-colors">
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Simpan Perubahan -->
                    <div class="pt-4 border-t border-slate-200 flex items-center justify-end">
                        <button type="submit"
                                class="inline-flex items-center gap-2 {{ $themeBtn }} text-white font-semibold px-5 py-2.5 rounded-lg transition-colors cursor-pointer text-xs sm:text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
                </form>

            </div>
        </div>

    </div>
</div>

<!-- Script Instant Preview Foto Profil -->
<script>
    document.getElementById('foto-input')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(evt) {
                const preview = document.getElementById('avatar-preview');
                const fallback = document.getElementById('avatar-preview-fallback');
                const thumb = document.getElementById('form-avatar-thumb');
                const thumbFallback = document.getElementById('form-avatar-thumb-fallback');

                if (preview) {
                    preview.src = evt.target.result;
                } else if (fallback) {
                    fallback.outerHTML = `<img id="avatar-preview" src="${evt.target.result}" alt="Foto Profil" class="w-24 h-24 rounded-xl object-cover border border-slate-200 mx-auto">`;
                }

                if (thumb) {
                    thumb.src = evt.target.result;
                } else if (thumbFallback) {
                    thumbFallback.outerHTML = `<img id="form-avatar-thumb" src="${evt.target.result}" alt="Preview" class="w-14 h-14 rounded-lg object-cover border border-slate-200">`;
                }
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
