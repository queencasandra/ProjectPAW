@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-gray-800">Kelola Data Ruangan</h1>
            <p class="text-sm text-gray-500 mt-1">Tambah, ubah, atau hapus data ruangan GKM FILKOM UB.</p>
        </div>
        <button onclick="openAddRoomModal()" class="bg-[#1d4f9f] text-white hover:bg-[#163d7d] px-5 py-2.5 rounded-2xl text-sm font-bold shadow-md transition flex items-center justify-center">
            <i class="fa-solid fa-plus mr-2"></i> Tambah Ruangan Baru
        </button>
    </div>

    <!-- Toast Notification container -->
    <div id="admin-toast" class="hidden fixed bottom-5 right-5 z-50 bg-gray-900 text-white px-6 py-3 rounded-2xl shadow-xl flex items-center space-x-3 transition">
        <i id="admin-toast-icon" class="fa-solid fa-circle-check text-emerald-400 text-xl"></i>
        <span id="admin-toast-message" class="text-sm font-semibold">Berhasil.</span>
    </div>

    <!-- Room Cards / Table Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($rooms as $room)
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 flex flex-col justify-between transition hover:shadow-md">
                <div class="space-y-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <span class="bg-blue-50 text-[#1d4f9f] text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Lantai {{ $room->lantai }}</span>
                            <h3 class="text-xl font-bold text-gray-800 mt-2">{{ $room->nama }}</h3>
                            <p class="text-xs font-semibold text-gray-400">Kode: {{ $room->kode }}</p>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-blue-50 text-[#1d4f9f] flex items-center justify-center text-xl shadow-inner">
                            <i class="fa-solid fa-door-open"></i>
                        </div>
                    </div>

                    <div class="space-y-2 text-sm text-gray-600">
                        <div class="flex items-center justify-between py-1 border-b border-gray-50">
                            <span class="text-gray-400 font-medium">Kapasitas</span>
                            <span class="font-bold text-gray-800">{{ $room->kapasitas }} orang</span>
                        </div>
                        <div class="flex items-center justify-between py-1 border-b border-gray-50">
                            <span class="text-gray-400 font-medium">Total Peminjaman</span>
                            <span class="font-bold text-[#1d4f9f]">{{ $room->bookings_count }} pengajuan</span>
                        </div>
                        <div>
                            <span class="text-gray-400 font-medium block mb-1">Fasilitas</span>
                            <p class="text-xs font-semibold text-gray-700 bg-gray-50 p-3 rounded-xl border border-gray-100">{{ $room->fasilitas }}</p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end space-x-2 pt-6 mt-6 border-t border-gray-100">
                    <button onclick='openEditRoomModal({!! json_encode($room) !!})' class="bg-blue-50 text-[#1d4f9f] hover:bg-blue-100 px-4 py-2 rounded-xl text-xs font-bold transition flex items-center">
                        <i class="fa-solid fa-pen-to-square mr-1.5"></i> Ubah
                    </button>
                    <button onclick='confirmDeleteRoom({{ $room->id }}, "{{ $room->nama }}")' class="bg-rose-50 text-rose-600 hover:bg-rose-100 px-4 py-2 rounded-xl text-xs font-bold transition flex items-center">
                        <i class="fa-solid fa-trash mr-1.5"></i> Hapus
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12 text-gray-400 font-medium bg-white rounded-3xl border border-gray-100">
                Belum ada data ruangan.
            </div>
        @endforelse
    </div>
</div>

<!-- Modal Form Tambah/Ubah Ruangan -->
<div id="room-modal" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full max-h-[90vh] overflow-y-auto shadow-2xl border border-gray-100">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between sticky top-0 bg-white z-10">
            <h3 id="modal-room-title" class="text-xl font-bold text-gray-800">Tambah Ruangan Baru</h3>
            <button onclick="closeRoomModal()" class="w-9 h-9 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-600 transition">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form id="room-form" method="POST" action="{{ route('admin.rooms.store') }}" class="p-6 space-y-4">
            @csrf
            <input type="hidden" id="room-method" name="_method" value="POST">

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Kode Ruangan</label>
                <input type="text" id="room-kode" name="kode" required placeholder="Contoh: L3, L4.1" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-[#1d4f9f]">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nama Ruangan</label>
                <input type="text" id="room-nama" name="nama" required placeholder="Contoh: Ruang Kegiatan Lantai 3" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-[#1d4f9f]">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Lantai</label>
                    <input type="number" id="room-lantai" name="lantai" required min="1" placeholder="3" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-[#1d4f9f]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Kapasitas (Orang)</label>
                    <input type="number" id="room-kapasitas" name="kapasitas" required min="1" placeholder="50" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-[#1d4f9f]">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Fasilitas</label>
                <textarea id="room-fasilitas" name="fasilitas" rows="3" required placeholder="Contoh: Proyektor, Mic, Speaker" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-[#1d4f9f]"></textarea>
            </div>

            <div class="pt-4 flex items-center justify-end space-x-3">
                <button type="button" onclick="closeRoomModal()" class="px-5 py-2.5 rounded-xl text-sm font-bold text-gray-600 hover:bg-gray-100 transition">Batal</button>
                <button type="submit" class="bg-[#1d4f9f] text-white hover:bg-[#163d7d] px-6 py-2.5 rounded-xl text-sm font-bold shadow-md transition">Simpan Ruangan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div id="delete-modal" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 text-center space-y-4 shadow-2xl border border-gray-100">
        <div class="w-16 h-16 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center text-3xl mx-auto shadow-inner">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-800">Hapus Ruangan?</h3>
        <p class="text-sm text-gray-500">Apakah Anda yakin ingin menghapus ruangan <strong id="delete-room-name" class="text-gray-800"></strong>? Tindakan ini tidak dapat dibatalkan.</p>
        
        <form id="delete-form" method="POST" class="pt-4 flex items-center justify-center space-x-3">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeDeleteModal()" class="px-5 py-2.5 rounded-xl text-sm font-bold text-gray-600 hover:bg-gray-100 transition">Batal</button>
            <button type="submit" class="bg-rose-600 text-white hover:bg-rose-700 px-6 py-2.5 rounded-xl text-sm font-bold shadow-md transition">Ya, Hapus</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openAddRoomModal() {
        document.getElementById('modal-room-title').innerText = 'Tambah Ruangan Baru';
        document.getElementById('room-form').action = '{{ route("admin.rooms.store") }}';
        document.getElementById('room-method').value = 'POST';
        document.getElementById('room-kode').value = '';
        document.getElementById('room-nama').value = '';
        document.getElementById('room-lantai').value = '';
        document.getElementById('room-kapasitas').value = '';
        document.getElementById('room-fasilitas').value = '';
        document.getElementById('room-modal').classList.remove('hidden');
    }

    function openEditRoomModal(room) {
        document.getElementById('modal-room-title').innerText = 'Ubah Data Ruangan';
        document.getElementById('room-form').action = `/admin/rooms/${room.id}`;
        document.getElementById('room-method').value = 'PUT';
        document.getElementById('room-kode').value = room.kode;
        document.getElementById('room-nama').value = room.nama;
        document.getElementById('room-lantai').value = room.lantai;
        document.getElementById('room-kapasitas').value = room.kapasitas;
        document.getElementById('room-fasilitas').value = room.fasilitas;
        document.getElementById('room-modal').classList.remove('hidden');
    }

    function closeRoomModal() {
        document.getElementById('room-modal').classList.add('hidden');
    }

    function confirmDeleteRoom(roomId, roomName) {
        document.getElementById('delete-room-name').innerText = roomName;
        document.getElementById('delete-form').action = `/admin/rooms/${roomId}`;
        document.getElementById('delete-modal').classList.remove('hidden');
    }

    function closeDeleteModal() {
        document.getElementById('delete-modal').classList.add('hidden');
    }
</script>
@endsection
