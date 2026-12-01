@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Welcome Header -->
    <div class="bg-gradient-to-r from-[#1d4f9f] to-[#0f2e63] rounded-3xl p-8 text-white shadow-xl relative overflow-hidden">
        <div class="absolute -right-6 -bottom-6 opacity-10">
            <img src="{{ asset('images/bara.png') }}" class="w-64 h-64 object-contain" alt="Bara">
        </div>
        <div class="relative z-10">
            <span class="bg-[#f47b20] text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Admin Portal</span>
            <h1 class="text-3xl font-black mt-3">Dashboard Administrator</h1>
            <p class="text-blue-100 mt-1 max-w-xl text-sm leading-relaxed">
                Kelola pengajuan peminjaman ruangan, status persetujuan, dan data ruangan GKM FILKOM UB secara real-time.
            </p>
        </div>
    </div>

    <!-- Statistik Cards with Counting Animation -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1: Total Ruangan -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center justify-between transition hover:shadow-md">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Total Ruangan</p>
                <h3 class="text-3xl font-black text-gray-800 mt-2 stat-counter" data-target="{{ $totalRooms }}">0</h3>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-blue-50 text-[#1d4f9f] flex items-center justify-center text-2xl shadow-inner">
                <i class="fa-solid fa-door-open"></i>
            </div>
        </div>

        <!-- Card 2: Menunggu Persetujuan -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center justify-between transition hover:shadow-md">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Menunggu</p>
                <h3 class="text-3xl font-black text-amber-600 mt-2 stat-counter" data-target="{{ $totalMenunggu }}">0</h3>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl shadow-inner">
                <i class="fa-solid fa-clock"></i>
            </div>
        </div>

        <!-- Card 3: Disetujui -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center justify-between transition hover:shadow-md">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Disetujui</p>
                <h3 class="text-3xl font-black text-emerald-600 mt-2 stat-counter" data-target="{{ $totalDisetujui }}">0</h3>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl shadow-inner">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>

        <!-- Card 4: Ditolak -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center justify-between transition hover:shadow-md">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Ditolak</p>
                <h3 class="text-3xl font-black text-rose-600 mt-2 stat-counter" data-target="{{ $totalDitolak }}">0</h3>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-2xl shadow-inner">
                <i class="fa-solid fa-circle-xmark"></i>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Chart 1: Status Doughnut -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 flex flex-col justify-between">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Distribusi Status Pengajuan</h3>
                <p class="text-xs text-gray-500 mt-0.5">Perbandingan status seluruh peminjaman</p>
            </div>
            <div class="my-6 relative h-64 flex items-center justify-center">
                <canvas id="statusChart"></canvas>
            </div>
            <div class="flex justify-center space-x-4 text-xs font-semibold text-gray-600">
                <span class="flex items-center"><span class="w-3 h-3 rounded-full bg-amber-500 inline-block mr-1.5"></span> Menunggu</span>
                <span class="flex items-center"><span class="w-3 h-3 rounded-full bg-emerald-500 inline-block mr-1.5"></span> Disetujui</span>
                <span class="flex items-center"><span class="w-3 h-3 rounded-full bg-rose-500 inline-block mr-1.5"></span> Ditolak</span>
            </div>
        </div>

        <!-- Chart 2: Bar Pengajuan per Ruangan -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 lg:col-span-2 flex flex-col justify-between">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Statistik Peminjaman per Ruangan</h3>
                <p class="text-xs text-gray-500 mt-0.5">Jumlah total pengajuan masuk untuk setiap ruangan</p>
            </div>
            <div class="my-6 relative h-64">
                <canvas id="roomChart"></canvas>
            </div>
            <div class="text-right">
                <a href="{{ route('admin.approvals') }}" class="text-xs font-bold text-[#1d4f9f] hover:underline">Kelola semua pengajuan &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Daftar Pengajuan Terbaru -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Pengajuan Peminjaman Terbaru</h3>
                <p class="text-xs text-gray-500 mt-0.5">Daftar 5 pengajuan peminjaman terakhir yang masuk</p>
            </div>
            <a href="{{ route('admin.approvals') }}" class="bg-blue-50 text-[#1d4f9f] hover:bg-blue-100 px-4 py-2 rounded-xl text-xs font-bold transition">
                Lihat Semua
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 text-xs font-bold text-gray-400 uppercase">
                        <th class="py-3 px-4">Peminjam</th>
                        <th class="py-3 px-4">Ruangan</th>
                        <th class="py-3 px-4">Tanggal & Slot</th>
                        <th class="py-3 px-4">Kegiatan</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    @forelse($recentBookings as $booking)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3 px-4">
                                <div class="font-bold text-gray-800">{{ $booking->user->name ?? '-' }}</div>
                                <div class="text-xs text-gray-500">{{ $booking->user->nim ?? '-' }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-[#1d4f9f]">{{ $booking->room->nama ?? '-' }}</div>
                                <div class="text-xs text-gray-400">Kode: {{ $booking->room->kode ?? '-' }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-medium text-gray-800">{{ date('d M Y', strtotime($booking->tanggal)) }}</div>
                                <div class="text-xs text-gray-500">{{ $booking->slot }}</div>
                            </td>
                            <td class="py-3 px-4 font-semibold text-gray-700">
                                {{ $booking->nama_kegiatan }}
                            </td>
                            <td class="py-3 px-4">
                                @if($booking->status == 'menunggu')
                                    <span class="bg-amber-50 text-amber-700 text-xs font-bold px-3 py-1 rounded-full border border-amber-200">Menunggu</span>
                                @elseif($booking->status == 'disetujui')
                                    <span class="bg-emerald-50 text-emerald-700 text-xs font-bold px-3 py-1 rounded-full border border-emerald-200">Disetujui</span>
                                @else
                                    <span class="bg-rose-50 text-rose-700 text-xs font-bold px-3 py-1 rounded-full border border-rose-200">Ditolak</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('admin.approvals') }}" class="text-xs font-bold bg-gray-100 hover:bg-[#1d4f9f] hover:text-white px-3 py-1.5 rounded-lg transition">
                                    Proses
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-gray-400 font-medium">Belum ada pengajuan peminjaman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Counting animation for statistics
    document.addEventListener("DOMContentLoaded", function() {
        const counters = document.querySelectorAll('.stat-counter');
        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            let count = 0;
            const speed = target > 20 ? target / 20 : 1;
            
            const updateCount = () => {
                count += speed;
                if(count < target) {
                    counter.innerText = Math.ceil(count);
                    setTimeout(updateCount, 40);
                } else {
                    counter.innerText = target;
                }
            };
            updateCount();
        });

        // Chart.js Status Doughnut
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Menunggu', 'Disetujui', 'Ditolak'],
                datasets: [{
                    data: [{{ $statusCounts['menunggu'] }}, {{ $statusCounts['disetujui'] }}, {{ $statusCounts['ditolak'] }}],
                    backgroundColor: ['#f59e0b', '#10b981', '#f43f5e'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                cutout: '70%'
            }
        });

        // Chart.js Room Bar
        const roomCtx = document.getElementById('roomChart').getContext('2d');
        new Chart(roomCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($roomLabels) !!},
                datasets: [{
                    label: 'Jumlah Pengajuan',
                    data: {!! json_encode($roomCounts) !!},
                    backgroundColor: '#1d4f9f',
                    borderRadius: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        },
                        grid: {
                            color: '#f3f4f6'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    });
</script>
@endsection
