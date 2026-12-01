@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Riwayat & Status Peminjaman</h1>
            <p class="text-sm text-gray-500">Pantau status pengajuan peminjaman ruangan Anda secara real-time.</p>
        </div>
        <div>
            <a href="{{ route('student.rooms') }}" class="bg-[#1d4f9f] hover:bg-[#163d7d] text-white font-semibold px-4 py-2.5 rounded-xl text-sm transition shadow-sm flex items-center space-x-2">
                <i class="fa-solid fa-plus-circle"></i>
                <span>Booking Ruangan Lain</span>
            </a>
        </div>
    </div>

    <!-- Bookings List with Stepper & Status -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider font-semibold">
                        <th class="py-3 px-6">Ruangan & Kegiatan</th>
                        <th class="py-3 px-6">Waktu & Tanggal</th>
                        <th class="py-3 px-6">Status / Stepper</th>
                        <th class="py-3 px-6">Catatan Admin</th>
                        <th class="py-3 px-6 text-center">Aksi / Bukti</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($bookings as $booking)
                        <tr class="hover:bg-gray-50/50 transition align-top">
                            <td class="py-4 px-6">
                                <div class="font-bold text-gray-800">{{ $booking->room->nama }}</div>
                                <div class="text-xs text-[#1d4f9f] font-semibold">{{ $booking->nama_kegiatan }}</div>
                                <div class="text-xs text-gray-400 mt-0.5">Peserta: {{ $booking->jumlah_peserta }} orang</div>
                            </td>
                            <td class="py-4 px-6 text-gray-600">
                                <div class="font-medium">{{ \Carbon\Carbon::parse($booking->tanggal)->translatedFormat('d M Y') }}</div>
                                <div class="text-xs text-gray-500"><i class="fa-regular fa-clock mr-1"></i>{{ $booking->slot }}</div>
                            </td>
                            <td class="py-4 px-6">
                                <!-- Stepper / Status Indicator -->
                                <div class="space-y-2 min-w-[200px]">
                                    @if($booking->status == 'menunggu')
                                        <div class="flex items-center space-x-2">
                                            <div class="w-6 h-6 rounded-full bg-amber-500 text-white flex items-center justify-center text-xs font-bold"><i class="fa-solid fa-check"></i></div>
                                            <span class="text-xs font-bold text-amber-700">Pengajuan Dikirim</span>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <div class="w-6 h-6 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center text-xs font-bold animate-pulse">2</div>
                                            <span class="text-xs font-semibold text-amber-600">Menunggu Review Admin</span>
                                        </div>
                                        <div class="flex items-center space-x-2 opacity-40">
                                            <div class="w-6 h-6 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center text-xs font-bold">3</div>
                                            <span class="text-xs font-medium text-gray-500">Selesai / Disetujui</span>
                                        </div>
                                    @elseif($booking->status == 'disetujui')
                                        <div class="flex items-center space-x-2">
                                            <div class="w-6 h-6 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs font-bold"><i class="fa-solid fa-check"></i></div>
                                            <span class="text-xs font-bold text-emerald-700">Pengajuan Dikirim</span>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <div class="w-6 h-6 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs font-bold"><i class="fa-solid fa-check"></i></div>
                                            <span class="text-xs font-semibold text-emerald-700">Disetujui Admin</span>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <div class="w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center text-xs font-bold"><i class="fa-solid fa-qrcode"></i></div>
                                            <span class="text-xs font-bold text-emerald-800">Bukti Booking Siap</span>
                                        </div>
                                    @else
                                        <div class="flex items-center space-x-2">
                                            <div class="w-6 h-6 rounded-full bg-rose-500 text-white flex items-center justify-center text-xs font-bold"><i class="fa-solid fa-xmark"></i></div>
                                            <span class="text-xs font-bold text-rose-700">Ditolak oleh Admin</span>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="py-4 px-6 text-gray-600 text-xs">
                                {{ $booking->catatan ?? '-' }}
                            </td>
                            <td class="py-4 px-6 text-center">
                                @if($booking->status == 'disetujui')
                                    <a href="{{ route('student.receipt', $booking->id) }}" target="_blank" class="inline-flex items-center space-x-1.5 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 font-semibold px-3.5 py-2 rounded-xl text-xs transition shadow-sm">
                                        <i class="fa-solid fa-print"></i>
                                        <span>Cetak Bukti</span>
                                    </a>
                                @else
                                    <span class="text-xs text-gray-400 italic">Belum tersedia</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-gray-400">
                                <i class="fa-regular fa-clock text-4xl mb-2 block"></i>
                                Belum ada riwayat peminjaman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bookings->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
