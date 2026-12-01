@extends('layouts.app')

@section('title', 'Dashboard Admin - Sistem Peminjaman')
@section('header-title', 'Dashboard Utama Administrator')

@section('content')
    <!-- 1. HEADER RINGKAS & AKSES CEPAT FITUR -->
    <div class="mb-6 bg-white border border-slate-200 rounded-xl p-5 sm:p-6 space-y-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-semibold mb-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                    <span>Administrator Aktif</span>
                </div>
                <h2 class="text-lg sm:text-xl font-bold tracking-tight text-slate-900">
                    Selamat Datang, {{ auth()->user()->name }}
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                    Pantau statistik operasional peminjaman alat dan log aktivitas sistem secara langsung.
                </p>
            </div>
        </div>

        <!-- Tombol Akses Cepat Semua Fitur Admin (Selain Profil Saya) -->
        <div class="pt-4 border-t border-slate-200 flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.alat.index') }}"
               class="inline-flex items-center gap-1.5 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold px-3.5 py-2 rounded-lg border border-slate-300 transition-colors">
                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>
                <span>Kelola Alat</span>
            </a>

            <a href="{{ route('admin.kategori.index') }}"
               class="inline-flex items-center gap-1.5 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold px-3.5 py-2 rounded-lg border border-slate-300 transition-colors">
                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                </svg>
                <span>Kelola Kategori</span>
            </a>

            <a href="{{ route('admin.user.index') }}"
               class="inline-flex items-center gap-1.5 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold px-3.5 py-2 rounded-lg border border-slate-300 transition-colors">
                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                <span>Kelola Pengguna</span>
            </a>

            <a href="{{ route('admin.peminjaman.index') }}"
               class="inline-flex items-center gap-1.5 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold px-3.5 py-2 rounded-lg border border-slate-300 transition-colors">
                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
                <span>Kelola Peminjaman</span>
            </a>

            <a href="{{ route('admin.pengembalian.index') }}"
               class="inline-flex items-center gap-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold px-3.5 py-2 rounded-lg transition-colors">
                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>Kelola Pengembalian</span>
            </a>
        </div>
    </div>

    <!-- 2. KARTU STATISTIK UTAMA -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl p-5 border border-slate-200 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Data Alat</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1 tabular-nums">{{ $totalAlat }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Item alat terdaftar</p>
            </div>
            <div class="w-11 h-11 rounded-lg bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Pengguna</p>
                <p class="text-2xl font-extrabold text-blue-700 mt-1 tabular-nums">{{ $totalUser }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Akun di sistem</p>
            </div>
            <div class="w-11 h-11 rounded-lg bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Peminjaman Aktif</p>
                <p class="text-2xl font-extrabold text-amber-600 mt-1 tabular-nums">{{ $totalDipinjam }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Sedang dipinjam saat ini</p>
            </div>
            <div class="w-11 h-11 rounded-lg bg-amber-50 border border-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Log Aktivitas</p>
                <p class="text-2xl font-extrabold text-emerald-700 mt-1 tabular-nums">{{ $totalLogs }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Total rekam aksi</p>
            </div>
            <div class="w-11 h-11 rounded-lg bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- 3. DIAGRAM STATISTIK -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Diagram 1: Status Peminjaman -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 flex flex-col justify-between">
            <div class="pb-3 mb-4 border-b border-slate-200">
                <h3 class="font-bold text-slate-900 text-sm sm:text-base">Diagram Status Peminjaman</h3>
                <p class="text-xs text-slate-500 mt-0.5">Persentase status permohonan & transaksi peminjaman</p>
            </div>

            <div class="relative flex items-center justify-center" style="min-height: 250px;">
                <canvas id="chartStatusPeminjaman"></canvas>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 pt-4 mt-3 border-t border-slate-200 text-center">
                <div class="p-2.5 rounded-lg bg-amber-50 border border-amber-200">
                    <span class="text-[10px] font-bold text-amber-800 uppercase block">Diajukan</span>
                    <span class="text-sm font-extrabold text-amber-700 tabular-nums">{{ $statusPeminjamanCounts['Diajukan'] }}</span>
                </div>
                <div class="p-2.5 rounded-lg bg-blue-50 border border-blue-200">
                    <span class="text-[10px] font-bold text-blue-800 uppercase block">Dipinjam</span>
                    <span class="text-sm font-extrabold text-blue-700 tabular-nums">{{ $statusPeminjamanCounts['Dipinjam'] }}</span>
                </div>
                <div class="p-2.5 rounded-lg bg-emerald-50 border border-emerald-200">
                    <span class="text-[10px] font-bold text-emerald-800 uppercase block">Selesai</span>
                    <span class="text-sm font-extrabold text-emerald-700 tabular-nums">{{ $statusPeminjamanCounts['Selesai'] }}</span>
                </div>
                <div class="p-2.5 rounded-lg bg-red-50 border border-red-200">
                    <span class="text-[10px] font-bold text-red-800 uppercase block">Ditolak</span>
                    <span class="text-sm font-extrabold text-red-700 tabular-nums">{{ $statusPeminjamanCounts['Ditolak'] }}</span>
                </div>
            </div>
        </div>

        <!-- Diagram 2: Frekuensi Peminjaman per Pengguna -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 flex flex-col justify-between">
            <div class="flex flex-wrap items-center justify-between gap-2 pb-3 mb-4 border-b border-slate-200">
                <div>
                    <h3 class="font-bold text-slate-900 text-sm sm:text-base">Frekuensi Peminjaman per Pengguna</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Jumlah transaksi peminjaman per pengguna</p>
                </div>
                <span class="inline-flex items-center gap-1.5 bg-indigo-50 text-indigo-700 text-xs font-semibold px-2.5 py-1 rounded-md border border-indigo-200 tabular-nums">
                    {{ $totalOrangMeminjam }} Orang Meminjam
                </span>
            </div>

            <div class="relative flex items-center justify-center w-full" style="min-height: 250px;">
                <canvas id="chartPeminjam"></canvas>
            </div>

            <div class="pt-4 mt-3 border-t border-slate-200 flex flex-wrap items-center justify-between text-xs text-slate-500 gap-2">
                <span>Total Peminjam: <strong class="text-slate-900">{{ $totalOrangMeminjam }} Pengguna</strong></span>
                <span>Peminjam Terbanyak: <strong class="text-indigo-700">{{ $peminjamLabels[0] ?? '-' }} ({{ $peminjamCounts[0] ?? 0 }}x)</strong></span>
            </div>
        </div>
    </div>

    <!-- 4. TABEL LOG AKTIVITAS REAL-TIME -->
    <div class="bg-white rounded-xl overflow-hidden border border-slate-200">
        <div class="px-5 py-4 border-b border-slate-200 bg-slate-50 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                <h3 class="text-sm font-bold text-slate-900">Log Aktivitas Sistem</h3>
            </div>
            <span class="text-xs text-slate-500">
                Menampilkan {{ $logs->count() }} aktivitas terakhir
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 uppercase tracking-wider font-semibold border-b border-slate-200 text-[11px]">
                        <th class="py-3 px-4 w-40">Waktu</th>
                        <th class="py-3 px-4 w-52">Pengguna</th>
                        <th class="py-3 px-4">Deskripsi Aktivitas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-slate-700">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="py-3 px-4 whitespace-nowrap">
                                <div class="font-semibold text-slate-900 tabular-nums">
                                    {{ \Carbon\Carbon::parse($log->created_at)->format('d M Y, H:i') }}
                                </div>
                                <div class="text-[11px] text-slate-500">
                                    {{ $log->created_at->diffForHumans() }}
                                </div>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-7 h-7 rounded-md bg-slate-200 text-slate-700 font-bold flex items-center justify-center text-xs shrink-0">
                                        {{ strtoupper(substr($log->user->name ?? 'S', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-900 leading-tight">
                                            {{ $log->user->name ?? 'Sistem' }}
                                        </div>
                                        @if(isset($log->user->role))
                                            <span class="inline-block mt-0.5 text-[9px] font-bold uppercase tracking-wider px-1.5 py-0.5 rounded
                                                @if($log->user->role == 'admin') bg-indigo-50 text-indigo-700 border border-indigo-200
                                                @elseif($log->user->role == 'petugas') bg-emerald-50 text-emerald-700 border border-emerald-200
                                                @else bg-orange-50 text-orange-700 border border-orange-200 @endif">
                                                {{ $log->user->role }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4 font-medium text-slate-800 leading-relaxed">
                                {{ $log->aktivitas }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-8 text-center text-slate-500">
                                Belum ada aktivitas yang tercatat dalam log sistem.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script src="{{ asset('chart.umd.min.js') }}"></script>
    <script>
        if (typeof Chart === 'undefined') {
            document.write('<script src="https://cdn.jsdelivr.net/npm/chart.js"><\/script>');
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const statusLabels = @json(array_keys($statusPeminjamanCounts));
            const statusData = @json(array_values($statusPeminjamanCounts));
            const totalStatus = statusData.reduce((a, b) => a + b, 0);

            const ctxStatus = document.getElementById('chartStatusPeminjaman').getContext('2d');
            new Chart(ctxStatus, {
                type: 'doughnut',
                data: {
                    labels: statusLabels,
                    datasets: [{
                        data: totalStatus === 0 ? [1, 0, 0, 0] : statusData,
                        backgroundColor: ['#f59e0b', '#3b82f6', '#10b981', '#ef4444'],
                        borderWidth: 2,
                        borderColor: '#ffffff',
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 12,
                                padding: 15,
                                font: { size: 11, weight: '600', family: 'inherit' },
                                color: '#475569'
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    if (totalStatus === 0) return ' Belum ada data';
                                    const value = context.parsed;
                                    const percent = ((value / totalStatus) * 100).toFixed(1);
                                    return ` ${context.label}: ${value} (${percent}%)`;
                                }
                            }
                        }
                    },
                    cutout: '64%'
                }
            });

            const peminjamLabels = @json($peminjamLabels);
            const peminjamData = @json($peminjamCounts);

            const ctxPeminjam = document.getElementById('chartPeminjam').getContext('2d');
            new Chart(ctxPeminjam, {
                type: 'bar',
                data: {
                    labels: peminjamLabels.length === 0 ? ['Belum ada peminjam'] : peminjamLabels,
                    datasets: [{
                        label: 'Frekuensi Peminjaman',
                        data: peminjamData.length === 0 ? [0] : peminjamData,
                        backgroundColor: '#4f46e5',
                        borderRadius: 6,
                        maxBarThickness: 38
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return ` ${context.parsed.y} kali transaksi peminjaman`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0,
                                stepSize: 1,
                                color: '#64748b',
                                font: { size: 11, family: 'inherit' }
                            },
                            grid: { color: '#f1f5f9' },
                            title: {
                                display: true,
                                text: 'Jumlah Transaksi',
                                color: '#94a3b8',
                                font: { size: 10, weight: '600' }
                            }
                        },
                        x: {
                            grid: { display: false },
                            ticks: {
                                color: '#334155',
                                font: { size: 11, weight: '600', family: 'inherit' }
                            }
                        }
                    }
                }
            });
        });
    </script>
@endsection
