@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb / Back -->
    <div class="flex items-center space-x-2 text-sm text-gray-500">
        <a href="{{ route('student.rooms') }}" class="hover:text-[#1d4f9f] flex items-center font-medium">
            <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali ke Daftar Ruangan
        </a>
    </div>

    <!-- Room Header Info -->
    <div class="bg-white rounded-2xl p-6 md:p-8 shadow-sm border border-gray-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="space-y-2">
            <div class="flex items-center space-x-3">
                <span class="bg-blue-50 text-[#1d4f9f] font-bold text-xs px-3 py-1 rounded-full uppercase tracking-wider">
                    {{ $room->kode }}
                </span>
                <span class="text-xs font-semibold text-gray-500 bg-gray-100 px-2.5 py-1 rounded-full">
                    <i class="fa-solid fa-building mr-1"></i> Lantai {{ $room->lantai }}
                </span>
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-gray-800">{{ $room->nama }}</h1>
            <p class="text-sm text-gray-600 flex items-center">
                <i class="fa-solid fa-users mr-1.5 text-gray-400"></i> Kapasitas Maksimal: <strong>{{ $room->kapasitas }} Orang</strong>
            </p>
            <p class="text-xs text-gray-500">
                <i class="fa-solid fa-toolbox mr-1.5 text-[#1d4f9f]"></i> <strong>Fasilitas:</strong> {{ $room->fasilitas }}
            </p>
        </div>

        <div>
            <button onclick="openBookingModal()" class="bg-[#f47b20] hover:bg-[#d86a18] text-white font-bold px-6 py-3 rounded-xl shadow transition flex items-center space-x-2 text-sm md:text-base">
                <i class="fa-solid fa-calendar-plus"></i>
                <span>Booking Ruangan Ini</span>
            </button>
        </div>
    </div>

    <!-- Slot ketersediaan via fetch JSON -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 space-y-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Ketersediaan Slot Waktu</h3>
                <p class="text-sm text-gray-500">Pilih tanggal untuk melihat slot yang tersedia.</p>
            </div>
            <div class="flex items-center space-x-3">
                <label for="check-date" class="text-sm font-semibold text-gray-600">Tanggal:</label>
                <input type="date" id="check-date" value="{{ $date ?? date('Y-m-d') }}" min="{{ date('Y-m-d') }}" class="border border-gray-300 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-[#1d4f9f] focus:outline-none">
                <button onclick="fetchSlots()" class="bg-[#1d4f9f] hover:bg-[#163d7d] text-white font-semibold px-4 py-2 rounded-xl text-sm transition">
                    Cek
                </button>
            </div>
        </div>

        <div id="slots-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Loaded via JS fetch -->
            <div class="col-span-full py-8 text-center text-gray-400">
                <i class="fa-solid fa-spinner fa-spin text-2xl mb-2"></i>
                <p class="text-sm">Memuat ketersediaan slot...</p>
            </div>
        </div>
    </div>
</div>

<!-- Modal Booking Form -->
<div id="booking-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden overflow-y-auto p-4">
    <div class="bg-white rounded-2xl max-w-2xl w-full p-6 md:p-8 shadow-2xl relative my-8 max-h-[90vh] overflow-y-auto">
        <button onclick="closeBookingModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 text-xl">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div class="mb-6">
            <h3 class="text-xl font-bold text-gray-800">Formulir Peminjaman Ruangan</h3>
            <p class="text-sm text-gray-500">{{ $room->nama }} ({{ $room->kode }})</p>
        </div>

        <form action="{{ route('student.booking.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="hidden" name="room_id" value="{{ $room->id }}">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Tanggal Peminjaman *</label>
                    <input type="date" name="tanggal" id="modal-tanggal" value="{{ $date ?? date('Y-m-d') }}" min="{{ date('Y-m-d') }}" required class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#1d4f9f] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Slot Waktu *</label>
                    <select name="slot" id="modal-slot" required class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#1d4f9f] focus:outline-none">
                        <option value="">-- Pilih Slot Waktu --</option>
                        <option value="08:00 - 10:00">08:00 - 10:00</option>
                        <option value="10:00 - 12:00">10:00 - 12:00</option>
                        <option value="13:00 - 15:00">13:00 - 15:00</option>
                        <option value="15:00 - 17:00">15:00 - 17:00</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Kegiatan *</label>
                <input type="text" name="nama_kegiatan" placeholder="Contoh: Diskusi Kelompok Tugas Besar Pemweb" required class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#1d4f9f] focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Jumlah Peserta *</label>
                    <input type="number" name="jumlah_peserta" min="1" max="{{ $room->kapasitas }}" placeholder="Max: {{ $room->kapasitas }}" required class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#1d4f9f] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">No. HP / WhatsApp *</label>
                    <input type="text" name="no_hp" placeholder="Contoh: 081234567890" required class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#1d4f9f] focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Keperluan Peminjaman *</label>
                <textarea name="keperluan" rows="3" placeholder="Jelaskan secara singkat keperluan kegiatan..." required class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#1d4f9f] focus:outline-none"></textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Upload Foto KTM (Kartu Tanda Mahasiswa) *</label>
                <input type="file" name="ktm" id="ktm-input" accept="image/png, image/jpeg, image/jpg" required onchange="previewKTM(event)" class="w-full border border-gray-300 rounded-xl px-4 py-2 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-[#1d4f9f] hover:file:bg-blue-100">
                <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, maksimal 2MB.</p>
                <div id="ktm-preview-container" class="mt-3 hidden">
                    <p class="text-xs font-semibold text-gray-600 mb-1">Preview KTM:</p>
                    <img id="ktm-preview" src="#" alt="Preview KTM" class="max-h-40 rounded-xl border border-gray-200 shadow-sm">
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t border-gray-100">
                <button type="button" onclick="closeBookingModal()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-5 py-2.5 rounded-xl text-sm transition">
                    Batal
                </button>
                <button type="submit" class="bg-[#f47b20] hover:bg-[#d86a18] text-white font-bold px-6 py-2.5 rounded-xl text-sm transition shadow">
                    Ajukan Booking
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const roomId = {{ $room->id }};

    function fetchSlots() {
        const date = document.getElementById('check-date').value;
        const container = document.getElementById('slots-container');
        container.innerHTML = `<div class="col-span-full py-8 text-center text-gray-400"><i class="fa-solid fa-spinner fa-spin text-2xl mb-2"></i><p class="text-sm">Memuat ketersediaan slot...</p></div>`;

        fetch(`{{ route('student.room.detail', $room->id) }}?date=${date}&json=1`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            let html = '';
            data.slots.forEach(item => {
                if (item.booked) {
                    html += `
                        <div class="bg-rose-50 border border-rose-200 rounded-2xl p-5 flex flex-col justify-between opacity-75">
                            <div>
                                <span class="bg-rose-100 text-rose-800 text-xs font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">Terisi</span>
                                <h4 class="text-lg font-bold text-rose-900 mt-3"><i class="fa-regular fa-clock mr-1.5"></i>${item.slot}</h4>
                            </div>
                            <div class="mt-4">
                                <span class="text-xs text-rose-600 font-semibold block text-center bg-rose-100 py-1.5 rounded-lg">Tidak Tersedia</span>
                            </div>
                        </div>
                    `;
                } else {
                    html += `
                        <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-5 flex flex-col justify-between hover:shadow-sm transition">
                            <div>
                                <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">Tersedia</span>
                                <h4 class="text-lg font-bold text-emerald-900 mt-3"><i class="fa-regular fa-clock mr-1.5"></i>${item.slot}</h4>
                            </div>
                            <div class="mt-4">
                                <button onclick="selectSlotAndBook('${date}', '${item.slot}')" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2 rounded-xl text-xs transition shadow-sm">
                                    Booking Slot Ini
                                </button>
                            </div>
                        </div>
                    `;
                }
            });
            container.innerHTML = html;
        })
        .catch(err => {
            console.error(err);
            container.innerHTML = `<div class="col-span-full py-8 text-center text-red-500 text-sm">Gagal memuat slot. Silakan coba lagi.</div>`;
        });
    }

    function openBookingModal(date = null, slot = null) {
        const modal = document.getElementById('booking-modal');
        modal.classList.remove('hidden');
        if (date) {
            document.getElementById('modal-tanggal').value = date;
        } else {
            document.getElementById('modal-tanggal').value = document.getElementById('check-date').value;
        }
        if (slot) {
            document.getElementById('modal-slot').value = slot;
        }
    }

    function closeBookingModal() {
        document.getElementById('booking-modal').classList.add('hidden');
    }

    function selectSlotAndBook(date, slot) {
        openBookingModal(date, slot);
    }

    function previewKTM(event) {
        const [file] = event.target.files;
        if (file) {
            const preview = document.getElementById('ktm-preview');
            preview.src = URL.createObjectURL(file);
            document.getElementById('ktm-preview-container').classList.remove('hidden');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        fetchSlots();
        document.getElementById('check-date').addEventListener('change', fetchSlots);
    });
</script>
@endsection
