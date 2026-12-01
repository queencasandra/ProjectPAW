@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header & Filter -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Daftar Ruangan GKM</h1>
            <p class="text-sm text-gray-500">Pilih ruangan yang tersedia di Gedung Kegiatan Mahasiswa FILKOM UB.</p>
        </div>

        <!-- Filter Lantai -->
        <div class="flex items-center space-x-2 bg-white p-1.5 rounded-xl border border-gray-200 shadow-sm">
            <span class="text-xs font-semibold text-gray-500 px-2"><i class="fa-solid fa-filter mr-1"></i> Lantai:</span>
            <a href="{{ route('student.rooms') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ !$lantai ? 'bg-[#1d4f9f] text-white shadow' : 'text-gray-600 hover:bg-gray-100' }}">Semua</a>
            <a href="{{ route('student.rooms', ['lantai' => 3]) }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $lantai == 3 ? 'bg-[#1d4f9f] text-white shadow' : 'text-gray-600 hover:bg-gray-100' }}">Lantai 3</a>
            <a href="{{ route('student.rooms', ['lantai' => 4]) }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $lantai == 4 ? 'bg-[#1d4f9f] text-white shadow' : 'text-gray-600 hover:bg-gray-100' }}">Lantai 4</a>
        </div>
    </div>

    <!-- Rooms Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($rooms as $room)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col justify-between hover:shadow-md transition">
                <div class="p-6 space-y-4">
                    <div class="flex justify-between items-start">
                        <span class="bg-blue-50 text-[#1d4f9f] font-bold text-xs px-3 py-1 rounded-full uppercase tracking-wider">
                            {{ $room->kode }}
                        </span>
                        <span class="text-xs font-semibold text-gray-500 bg-gray-100 px-2.5 py-1 rounded-full">
                            <i class="fa-solid fa-building mr-1"></i> Lantai {{ $room->lantai }}
                        </span>
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-gray-800 mb-1">{{ $room->nama }}</h3>
                        <p class="text-xs text-gray-500 flex items-center">
                            <i class="fa-solid fa-users mr-1.5 text-gray-400"></i> Kapasitas: <strong>{{ $room->kapasitas }} Orang</strong>
                        </p>
                    </div>

                    <div class="bg-gray-50 p-3 rounded-xl border border-gray-100">
                        <p class="text-xs font-semibold text-gray-600 mb-1"><i class="fa-solid fa-toolbox mr-1 text-[#1d4f9f]"></i> Fasilitas:</p>
                        <p class="text-xs text-gray-700">{{ $room->fasilitas }}</p>
                    </div>
                </div>

                <div class="p-6 pt-0">
                    <a href="{{ route('student.room.detail', $room->id) }}" class="w-full bg-[#1d4f9f] hover:bg-[#163d7d] text-white font-semibold py-2.5 px-4 rounded-xl text-center block text-sm transition shadow-sm">
                        <i class="fa-solid fa-calendar-days mr-1.5"></i> Cek Ketersediaan & Booking
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-3 py-12 text-center bg-white rounded-2xl border border-gray-100">
                <i class="fa-regular fa-building text-4xl text-gray-300 mb-3 block"></i>
                <p class="text-gray-500 font-medium">Tidak ada ruangan ditemukan untuk lantai ini.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
