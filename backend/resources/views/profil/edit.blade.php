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
<div class="space-y-4 max-w-6xl mx-auto">
    <!-- Navigasi Balik -->
    <div class="flex items-center justify-between gap-2">
        <a href="{{ $dashboardRoute }}"
           class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-700 hover:text-slate-900 transition-colors bg-white px-3 py-1.5 rounded-lg border border-slate-200 hover:border-slate-300">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            <span>Kembali ke Dashboard</span>
        </a>

        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold {{ $themeBadge }} border">
            {{ $roleLabel }}
        </span>
    </div>

    <!-- Layout 2 Kolom (Pada mode setengah layar / < lg, Informasi Akun tampil paling atas tanpa perlu scroll) -->
    <div class="flex flex-col lg:flex-row gap-5 items-start w-full">

        <!-- KOLOM KIRI (Desktop): RINGKASAN PROFIL & TOMBOL LOGOUT -->
        <aside class="order-2 lg:order-1 w-full lg:w-72 xl:w-80 shrink-0 bg-white border border-slate-200 rounded-xl p-5">
            <div class="flex flex-col items-center text-center">
                @if($user->foto)
                    <img id="avatar-preview" src="{{ asset($user->foto) }}" alt="{{ $user->name }}"
                         class="w-20 h-20 rounded-full object-cover border-2 border-slate-200 mb-3">
                @else
                    <div id="avatar-preview-fallback"
                         class="w-20 h-20 rounded-full {{ $themeAvatarBg }} text-white text-2xl font-bold flex items-center justify-center mb-3">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif

                <h2 class="text-base font-bold text-slate-900 leading-snug">{{ $user->name }}</h2>
                <span class="mt-1 inline-block px-2.5 py-0.5 text-xs font-semibold rounded-md {{ $themeBadge }} border">
                    {{ $roleLabel }}
                </span>
            </div>

            <div class="mt-5 pt-5 border-t border-slate-200 space-y-3 text-xs sm:text-sm w-full">
                <div>
                    <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Email</span>
                    <span class="font-medium text-slate-800 break-all">{{ $user->email }}</span>
                </div>

                <div>
                    <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Nomor HP</span>
                    <span class="font-medium text-slate-800">{{ $user->no_hp ?? '-' }}</span>
                </div>

                <div>
                    <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Bergabung</span>
                    <span class="font-medium text-slate-800">{{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}</span>
                </div>

                <div>
                    <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Status Akun</span>
                    <span class="inline-flex items-center gap-1.5 font-semibold text-emerald-700">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        Aktif
                    </span>
                </div>
            </div>

            <!-- Tombol Logout -->
            <div class="mt-5 pt-5 border-t border-slate-200 w-full">
                <form action="{{ route('logout') }}" method="POST"
                      data-confirm="Apakah Anda yakin ingin keluar dari sistem inventaris?"
                      data-confirm-title="Keluar dari Akun?"
                      data-confirm-icon="warning"
                      data-confirm-btn="Ya, Logout Sekarang"
                      data-confirm-color="#dc2626">
                    @csrf
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-sm font-semibold text-red-700 transition-colors hover:bg-red-100 hover:border-red-300 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- KOLOM KANAN (Desktop) / ATAS (Setengah Layar): INFORMASI AKUN (READ-ONLY) + TOMBOL EDIT AKUN -->
        <div class="order-1 lg:order-2 w-full flex-1 min-w-0">
            <section class="w-full bg-white border border-slate-200 rounded-xl p-5 sm:p-6">
                <div class="flex flex-wrap items-center justify-between pb-4 border-b border-slate-200 gap-3">
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-slate-900">Informasi Akun</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Rincian data profil dan keamanan akun Anda saat ini.</p>
                    </div>

                    <button
                        type="button"
                        id="btn-open-modal"
                        onclick="openEditModal()"
                        class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-slate-900 px-3.5 py-2 text-xs sm:text-sm font-semibold text-white transition-colors hover:bg-slate-800 shrink-0 cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/>
                        </svg>
                        <span>Edit Akun</span>
                    </button>
                </div>

                <!-- Daftar Rincian Informasi Akun (Read-Only, ringkas agar muat tanpa scroll) -->
                <div class="mt-2 divide-y divide-slate-200 text-xs sm:text-sm">
                    <div class="py-2.5 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-2 items-center">
                        <span class="font-semibold text-slate-500">Nama Lengkap</span>
                        <span class="sm:col-span-2 font-semibold text-slate-900">{{ $user->name }}</span>
                    </div>

                    <div class="py-2.5 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-2 items-center">
                        <span class="font-semibold text-slate-500">Alamat Email</span>
                        <span class="sm:col-span-2 font-semibold text-slate-900 break-all">{{ $user->email }}</span>
                    </div>

                    <div class="py-2.5 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-2 items-center">
                        <span class="font-semibold text-slate-500">Nomor WhatsApp / HP</span>
                        <span class="sm:col-span-2 font-semibold text-slate-900">{{ $user->no_hp ?? '-' }}</span>
                    </div>

                    <div class="py-2.5 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-2 items-center">
                        <span class="font-semibold text-slate-500">Kata Sandi (Password)</span>
                        <div class="sm:col-span-2 flex items-center gap-2 text-slate-700">
                            <span class="font-mono text-sm tracking-widest text-slate-700">••••••••••••</span>
                            <span class="text-xs text-slate-400 font-medium">(Tersimpan aman &amp; terenkripsi)</span>
                        </div>
                    </div>

                    <div class="py-2.5 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-2 items-center">
                        <span class="font-semibold text-slate-500">Foto Profil</span>
                        <div class="sm:col-span-2 flex items-center gap-2.5">
                            @if($user->foto)
                                <img src="{{ asset($user->foto) }}" alt="{{ $user->name }}" class="w-9 h-9 rounded-full object-cover border border-slate-200">
                                <span class="text-xs text-slate-500">Foto profil terpasang</span>
                            @else
                                <div class="w-8 h-8 rounded-full {{ $themeAvatarBg }} text-white text-xs font-bold flex items-center justify-center">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <span class="text-xs text-slate-500">Menggunakan inisial nama bawaan</span>
                            @endif
                        </div>
                    </div>

                    <div class="py-2.5 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-2 items-center">
                        <span class="font-semibold text-slate-500">Hak Akses / Peran</span>
                        <span class="sm:col-span-2 font-semibold text-slate-900">{{ $roleLabel }}</span>
                    </div>
                </div>

                <div class="mt-3 pt-3.5 border-t border-slate-200 flex items-center gap-2 text-xs text-slate-500">
                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Klik tombol <strong>Edit Akun</strong> di atas untuk mengubah data profil atau kata sandi.</span>
                </div>
            </section>
        </div>

    </div>
</div>

<!-- MODAL POP-UP EDIT AKUN (Langsung Form Edit sesuai logika AlatKu) -->
<div
    id="modal-edit"
    class="fixed inset-0 z-50 bg-slate-950/50 flex items-center justify-center p-4 {{ $errors->any() ? '' : 'hidden' }}"
    role="dialog"
    aria-modal="true"
    aria-labelledby="modal-title"
>
    <div class="bg-white border border-slate-200 rounded-xl shadow-xl max-w-lg w-full overflow-hidden">
        <!-- Modal Header -->
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200 bg-slate-50">
            <h3 id="modal-title" class="text-base font-bold text-slate-900">Edit Akun</h3>
            <button
                type="button"
                onclick="closeEditModal()"
                class="text-slate-400 hover:text-slate-700 p-1 rounded-lg hover:bg-slate-200/60 transition-colors cursor-pointer"
                aria-label="Tutup"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Modal Body: Form Edit Profil -->
        <div class="p-6 max-h-[80vh] overflow-y-auto">
            @if($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-800">
                    <p class="font-semibold mb-1">Terdapat kesalahan pada isian form:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <!-- Upload Foto Profil -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Ganti Foto Profil
                    </label>
                    <div class="flex items-center gap-4">
                        <div class="shrink-0">
                            @if($user->foto)
                                <img id="form-avatar-thumb" src="{{ asset($user->foto) }}" alt="Preview" class="w-12 h-12 rounded-full object-cover border border-slate-200">
                            @else
                                <div id="form-avatar-thumb-fallback" class="w-12 h-12 rounded-full bg-slate-100 border border-slate-200 text-slate-600 font-bold flex items-center justify-center text-base">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <input type="file" name="foto" id="foto-input" accept="image/*"
                                class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-slate-300 file:text-xs file:font-semibold file:bg-white file:text-slate-700 hover:file:bg-slate-50 cursor-pointer">
                            <p class="text-[11px] text-slate-500 mt-1">Format: JPG, PNG, WEBP. Maksimal 2MB.</p>
                            @error('foto') <span class="text-red-600 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Nama Lengkap <span class="text-red-600">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full px-3.5 py-2 bg-white border border-slate-300 rounded-lg text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900">
                    @error('name') <span class="text-red-600 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Alamat Email <span class="text-red-600">*</span>
                    </label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full px-3.5 py-2 bg-white border border-slate-300 rounded-lg text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900">
                    @error('email') <span class="text-red-600 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Nomor WhatsApp / HP
                    </label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" placeholder="Contoh: 081234567890"
                           class="w-full px-3.5 py-2 bg-white border border-slate-300 rounded-lg text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900">
                    @error('no_hp') <span class="text-red-600 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <!-- Ubah Password -->
                <div class="pt-3 border-t border-slate-200">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-700">Ubah Password</span>
                        <span class="text-[11px] text-slate-500">Kosongkan bila tidak diganti</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Password Baru</label>
                            <input type="password" name="password" placeholder="Min. 6 karakter"
                                   class="w-full px-3.5 py-2 bg-white border border-slate-300 rounded-lg text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900">
                            @error('password') <span class="text-red-600 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" placeholder="Ulangi password"
                                   class="w-full px-3.5 py-2 bg-white border border-slate-300 rounded-lg text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/15 focus:border-slate-900">
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi Modal -->
                <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-2">
                    <button type="button" onclick="closeEditModal()"
                            class="bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 font-semibold px-4 py-2 rounded-lg text-xs sm:text-sm transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 {{ $themeBtn }} text-white font-semibold px-4 py-2 rounded-lg transition-colors cursor-pointer text-xs sm:text-sm">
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

<script>
    function openEditModal() {
        document.getElementById('modal-edit')?.classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('modal-edit')?.classList.add('hidden');
    }

    document.getElementById('modal-edit')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeEditModal();
        }
    });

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
                    fallback.outerHTML = `<img id="avatar-preview" src="${evt.target.result}" alt="Foto Profil" class="w-24 h-24 rounded-full object-cover border-2 border-slate-200 mb-4">`;
                }

                if (thumb) {
                    thumb.src = evt.target.result;
                } else if (thumbFallback) {
                    thumbFallback.outerHTML = `<img id="form-avatar-thumb" src="${evt.target.result}" alt="Preview" class="w-12 h-12 rounded-full object-cover border border-slate-200">`;
                }
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
