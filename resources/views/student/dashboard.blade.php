@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Hero Banner with Bara on the right and orange decorative circle -->
    <div class="bg-gradient-to-r from-[#0f2e63] to-[#1d4f9f] rounded-2xl p-6 md:p-8 text-white shadow-lg relative overflow-hidden flex flex-col md:flex-row justify-between items-center">
        <!-- Decorative orange circle in corner -->
        <div class="absolute -bottom-16 -right-16 w-48 h-48 bg-[#f47b20] opacity-20 rounded-full pointer-events-none"></div>

        <div class="space-y-3 z-10 mb-6 md:mb-0 max-w-xl">
            <span class="bg-[#f47b20] text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Portal Mahasiswa</span>
            <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">
                Halo, {{ auth()->user()->name }}! Mau pinjam ruangan apa hari ini?
            </h1>
            <p class="text-blue-100 text-sm md:text-base">
                Sistem Peminjaman Ruangan Kegiatan Mahasiswa (GKM) FILKOM UB. Pilih ruangan favoritmu dan ajukan peminjaman dengan cepat.
            </p>
            <div class="pt-2">
                <a href="{{ route('student.rooms') }}" class="inline-flex items-center space-x-2 bg-[#f47b20] hover:bg-[#d86a18] text-white font-bold px-6 py-3 rounded-xl shadow transition text-sm md:text-base">
                    <i class="fa-solid fa-plus-circle"></i>
                    <span>Booking Ruangan Sekarang</span>
                </a>
            </div>
        </div>

        <!-- Bara on right side with float animation -->
        <div class="z-10 flex justify-center">
            <img src="{{ asset('images/bara.png') }}" alt="Bara FILKOM UB" style="height: 190px; width: auto; background: transparent !important;" class="bara-float bara-img">
        </div>
    </div>

    <!-- Quick Stats Grid (Simple cards with orange left border, no colored icon box) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 border-l-4 border-l-[#f47b20] flex flex-col justify-between">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Booking Saya</p>
            <div class="flex items-baseline justify-between mt-3">
                <h3 class="text-3xl font-black text-gray-800">{{ $totalBookings }}</h3>
                <span class="text-xs text-gray-400 font-medium"><i class="fa-solid fa-calendar mr-1"></i> Seluruhnya</span>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 border-l-4 border-l-[#1d4f9f] flex flex-col justify-between">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Booking Aktif / Pending</p>
            <div class="flex items-baseline justify-between mt-3">
                <h3 class="text-3xl font-black text-gray-800">{{ $activeBookings }}</h3>
                <span class="text-xs text-amber-600 font-semibold"><i class="fa-solid fa-clock mr-1"></i> Menunggu/Disetujui</span>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 border-l-4 border-l-emerald-500 flex flex-col justify-between">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Disetujui</p>
            <div class="flex items-baseline justify-between mt-3">
                <h3 class="text-3xl font-black text-gray-800">{{ $approvedBookings }}</h3>
                <span class="text-xs text-emerald-600 font-semibold"><i class="fa-solid fa-circle-check mr-1"></i> Siap Pakai</span>
            </div>
        </div>
    </div>

    <!-- Recent Bookings Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Aktivitas Peminjaman Terbaru</h3>
                <p class="text-xs text-gray-500">Daftar pengajuan booking ruangan terakhir Anda.</p>
            </div>
            <a href="{{ route('student.history') }}" class="text-sm font-bold text-[#1d4f9f] hover:underline flex items-center">
                Lihat Semua <i class="fa-solid fa-arrow-right ml-1 text-xs"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider font-semibold">
                        <th class="py-3 px-6">Ruangan</th>
                        <th class="py-3 px-6">Kegiatan</th>
                        <th class="py-3 px-6">Tanggal & Slot</th>
                        <th class="py-3 px-6">Status</th>
                        <th class="py-3 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($recentBookings as $booking)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-4 px-6 font-semibold text-gray-800">
                                {{ $booking->room->nama }} <br>
                                <span class="text-xs font-normal text-gray-500">Lantai {{ $booking->room->lantai }}</span>
                            </td>
                            <td class="py-4 px-6 text-gray-700">
                                {{ $booking->nama_kegiatan }} <br>
                                <span class="text-xs text-gray-400">{{ $booking->jumlah_peserta }} peserta</span>
                            </td>
                            <td class="py-4 px-6 text-gray-600">
                                <div class="font-medium">{{ \Carbon\Carbon::parse($booking->tanggal)->translatedFormat('d M Y') }}</div>
                                <div class="text-xs text-gray-500"><i class="fa-regular fa-clock mr-1"></i>{{ $booking->slot }}</div>
                            </td>
                            <td class="py-4 px-6">
                                @if($booking->status == 'menunggu')
                                    <span class="bg-amber-100 text-amber-800 text-xs font-semibold px-2.5 py-1 rounded-full"><i class="fa-solid fa-clock mr-1"></i> Menunggu</span>
                                @elseif($booking->status == 'disetujui')
                                    <span class="bg-emerald-100 text-emerald-800 text-xs font-semibold px-2.5 py-1 rounded-full"><i class="fa-solid fa-check mr-1"></i> Disetujui</span>
                                @else
                                    <span class="bg-rose-100 text-rose-800 text-xs font-semibold px-2.5 py-1 rounded-full"><i class="fa-solid fa-xmark mr-1"></i> Ditolak</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-center">
                                <a href="{{ route('student.history') }}" class="text-[#1d4f9f] hover:text-[#0f2e63] font-semibold text-xs bg-blue-50 px-3 py-1.5 rounded-lg">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-400">
                                <i class="fa-regular fa-folder-open text-3xl mb-2 block"></i>
                                Belum ada riwayat peminjaman ruangan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
