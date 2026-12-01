@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-gray-800">Persetujuan Peminjaman</h1>
            <p class="text-sm text-gray-500 mt-1">Verifikasi, setujui, atau tolak pengajuan peminjaman ruangan mahasiswa.</p>
        </div>
        
        <!-- Filter and Search Form -->
        <form method="GET" action="{{ route('admin.approvals') }}" class="flex flex-wrap items-center gap-3">
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <i class="fa-solid fa-search"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari peminjam / kegiatan..." class="pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#1d4f9f] w-64 shadow-sm">
            </div>

            <select name="status" onchange="this.form.submit()" class="px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm font-semibold text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#1d4f9f] shadow-sm">
                <option value="">Semua Status</option>
                <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>

            @if(request('search') || request('status'))
                <a href="{{ route('admin.approvals') }}" class="text-sm text-gray-500 hover:text-gray-700 font-bold px-2 py-1">Reset</a>
            @endif
        </form>
    </div>

    <!-- Toast Notification container -->
    <div id="admin-toast" class="hidden fixed bottom-5 right-5 z-50 bg-gray-900 text-white px-6 py-3 rounded-2xl shadow-xl flex items-center space-x-3 transition transform translate-y-2">
        <i id="admin-toast-icon" class="fa-solid fa-circle-check text-emerald-400 text-xl"></i>
        <span id="admin-toast-message" class="text-sm font-semibold">Berhasil memperbarui status.</span>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/75 border-b border-gray-100 text-xs font-bold text-gray-400 uppercase">
                        <th class="py-4 px-6">Peminjam</th>
                        <th class="py-4 px-6">Ruangan</th>
                        <th class="py-4 px-6">Tanggal & Slot</th>
                        <th class="py-4 px-6">Kegiatan</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    @forelse($bookings as $booking)
                        <tr class="hover:bg-blue-50/30 transition cursor-pointer booking-row" data-booking='{!! json_encode($booking) !!}' data-user='{!! json_encode($booking->user) !!}' data-room='{!! json_encode($booking->room) !!}'>
                            <td class="py-4 px-6">
                                <div class="font-bold text-gray-800">{{ $booking->user->name ?? '-' }}</div>
                                <div class="text-xs text-gray-500">NIM: {{ $booking->user->nim ?? '-' }}</div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-bold text-[#1d4f9f]">{{ $booking->room->nama ?? '-' }}</div>
                                <div class="text-xs text-gray-400">Kode: {{ $booking->room->kode ?? '-' }}</div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-gray-800">{{ date('d M Y', strtotime($booking->tanggal)) }}</div>
                                <div class="text-xs text-gray-500">{{ $booking->slot }}</div>
                            </td>
                            <td class="py-4 px-6 font-semibold text-gray-700">
                                {{ $booking->nama_kegiatan }}
                                <div class="text-xs text-gray-400 font-normal">Peserta: {{ $booking->jumlah_peserta }} orang</div>
                            </td>
                            <td class="py-4 px-6">
                                <span id="status-badge-{{ $booking->id }}">
                                    @if($booking->status == 'menunggu')
                                        <span class="bg-amber-50 text-amber-700 text-xs font-bold px-3 py-1 rounded-full border border-amber-200">Menunggu</span>
                                    @elseif($booking->status == 'disetujui')
                                        <span class="bg-emerald-50 text-emerald-700 text-xs font-bold px-3 py-1 rounded-full border border-emerald-200">Disetujui</span>
                                    @else
                                        <span class="bg-rose-50 text-rose-700 text-xs font-bold px-3 py-1 rounded-full border border-rose-200">Ditolak</span>
                                    @endif
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right space-x-2" onclick="event.stopPropagation()">
                                <button onclick="openDetailModal({!! htmlspecialchars(json_encode($booking), ENT_QUOTES, 'UTF-8') !!}, {!! htmlspecialchars(json_encode($booking->user), ENT_QUOTES, 'UTF-8') !!}, {!! htmlspecialchars(json_encode($booking->room), ENT_QUOTES, 'UTF-8') !!})" class="bg-blue-50 text-[#1d4f9f] hover:bg-blue-100 px-3 py-1.5 rounded-xl text-xs font-bold transition">
                                    <i class="fa-solid fa-eye mr-1"></i> Detail
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-gray-400 font-medium">Tidak ada data pengajuan peminjaman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <!-- Pagination -->
        <div class="p-6 border-t border-gray-100">
            {{ $bookings->links() }}
        </div>
    </div>
</div>

<!-- Modal Detail & Aksi -->
<div id="booking-modal" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl border border-gray-100">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between sticky top-0 bg-white z-10">
            <div>
                <h3 class="text-xl font-bold text-gray-800">Detail Peminjaman Ruangan</h3>
                <p class="text-xs text-gray-500">Periksa kelengkapan data sebelum memberikan keputusan</p>
            </div>
            <button onclick="closeModal()" class="w-9 h-9 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-600 transition">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <div class="p-6 space-y-6">
            <!-- Grid Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-gray-50/75 p-5 rounded-2xl">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase">Nama Peminjam</p>
                    <p id="modal-nama-mhs" class="font-bold text-gray-800 text-base mt-0.5">-</p>
                    <p id="modal-nim-mhs" class="text-xs text-gray-500">-</p>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase">Kontak / No HP</p>
                    <p id="modal-nohp" class="font-bold text-gray-800 text-base mt-0.5">-</p>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase">Ruangan</p>
                    <p id="modal-nama-room" class="font-bold text-[#1d4f9f] text-base mt-0.5">-</p>
                    <p id="modal-kode-room" class="text-xs text-gray-500">-</p>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase">Tanggal & Slot Waktu</p>
                    <p id="modal-tanggal" class="font-bold text-gray-800 text-base mt-0.5">-</p>
                    <p id="modal-slot" class="text-xs text-gray-500">-</p>
                </div>
            </div>

            <!-- Detail Kegiatan -->
            <div class="space-y-4">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase">Nama Kegiatan</p>
                    <p id="modal-kegiatan" class="font-bold text-gray-800 text-lg mt-0.5">-</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase">Jumlah Peserta</p>
                        <p id="modal-peserta" class="font-semibold text-gray-700 mt-0.5">-</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase">Status Saat Ini</p>
                        <div id="modal-status-wrap" class="mt-0.5">-</div>
                    </div>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase">Keperluan Peminjaman</p>
                    <p id="modal-keperluan" class="text-sm text-gray-600 bg-gray-50 p-4 rounded-xl mt-1 border border-gray-100">-</p>
                </div>
            </div>

            <!-- KTM Preview -->
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase mb-2">Kartu Tanda Mahasiswa (KTM)</p>
                <div class="border border-gray-200 rounded-2xl overflow-hidden bg-gray-100 max-h-64 flex items-center justify-center relative group">
                    <img id="modal-ktm" src="" alt="KTM" class="object-contain max-h-60 w-full cursor-pointer transition transform group-hover:scale-105" onclick="zoomKTM(this.src)">
                    <div class="absolute bottom-2 right-2 bg-black/60 text-white text-[10px] px-2.5 py-1 rounded-lg backdrop-blur-sm pointer-events-none">
                        <i class="fa-solid fa-magnifying-glass-plus mr-1"></i> Klik untuk memperbesar
                    </div>
                </div>
            </div>

            <!-- Action Form (Only if waiting) -->
            <div id="action-section" class="border-t border-gray-100 pt-6 space-y-4">
                <input type="hidden" id="modal-booking-id">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Catatan Admin / Alasan (Opsional untuk setuju, Wajib jika ditolak)</label>
                    <textarea id="modal-catatan" rows="3" placeholder="Masukkan catatan atau alasan penolakan..." class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-[#1d4f9f]"></textarea>
                </div>
                <div class="flex items-center justify-end space-x-3">
                    <button type="button" onclick="submitDecision('ditolak')" class="bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white px-5 py-2.5 rounded-xl font-bold text-sm transition flex items-center">
                        <i class="fa-solid fa-xmark mr-2"></i> Tolak Peminjaman
                    </button>
                    <button type="button" onclick="submitDecision('disetujui')" class="bg-emerald-600 text-white hover:bg-emerald-700 px-6 py-2.5 rounded-xl font-bold text-sm transition flex items-center shadow-md">
                        <i class="fa-solid fa-check mr-2"></i> Setujui Peminjaman
                    </button>
                </div>
            </div>

            <div id="non-waiting-notice" class="hidden bg-blue-50 border border-blue-200 text-blue-800 p-4 rounded-2xl text-sm font-semibold text-center">
                Peminjaman ini sudah diputuskan (<span id="notice-status"></span>). Status tidak dapat diubah kembali.
            </div>
        </div>
    </div>
</div>

<!-- Modal Zoom KTM -->
<div id="ktm-zoom-modal" class="fixed inset-0 z-[60] hidden bg-black/90 backdrop-blur-md flex items-center justify-center p-4" onclick="this.classList.add('hidden')">
    <div class="relative max-w-4xl w-full max-h-[90vh] flex items-center justify-center">
        <img id="zoom-img-tag" src="" alt="Zoom KTM" class="max-w-full max-h-[85vh] object-contain rounded-2xl shadow-2xl">
        <button class="absolute top-4 right-4 text-white bg-black/50 hover:bg-black w-10 h-10 rounded-full flex items-center justify-center text-xl">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openDetailModal(booking, user, room) {
        document.getElementById('modal-booking-id').value = booking.id;
        document.getElementById('modal-nama-mhs').innerText = user.name || '-';
        document.getElementById('modal-nim-mhs').innerText = 'NIM: ' + (user.nim || '-');
        document.getElementById('modal-nohp').innerText = booking.no_hp || '-';
        document.getElementById('modal-nama-room').innerText = room.nama || '-';
        document.getElementById('modal-kode-room').innerText = 'Kode: ' + (room.kode || '-');
        document.getElementById('modal-tanggal').innerText = new Date(booking.tanggal).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
        document.getElementById('modal-slot').innerText = booking.slot;
        document.getElementById('modal-kegiatan').innerText = booking.nama_kegiatan;
        document.getElementById('modal-peserta').innerText = booking.jumlah_peserta + ' orang';
        document.getElementById('modal-keperluan').innerText = booking.keperluan;
        document.getElementById('modal-catatan').value = booking.catatan || '';

        const ktmImgUrl = booking.ktm ? '{{ asset("storage") }}/' + booking.ktm : '';
        document.getElementById('modal-ktm').src = ktmImgUrl;

        const statusWrap = document.getElementById('modal-status-wrap');
        const actionSection = document.getElementById('action-section');
        const nonWaitingNotice = document.getElementById('non-waiting-notice');
        const noticeStatus = document.getElementById('notice-status');

        if (booking.status === 'menunggu') {
            statusWrap.innerHTML = '<span class="bg-amber-50 text-amber-700 text-xs font-bold px-3 py-1 rounded-full border border-amber-200">Menunggu</span>';
            actionSection.classList.remove('hidden');
            nonWaitingNotice.classList.add('hidden');
        } else if (booking.status === 'disetujui') {
            statusWrap.innerHTML = '<span class="bg-emerald-50 text-emerald-700 text-xs font-bold px-3 py-1 rounded-full border border-emerald-200">Disetujui</span>';
            actionSection.classList.add('hidden');
            nonWaitingNotice.classList.remove('hidden');
            noticeStatus.innerText = 'Disetujui';
        } else {
            statusWrap.innerHTML = '<span class="bg-rose-50 text-rose-700 text-xs font-bold px-3 py-1 rounded-full border border-rose-200">Ditolak</span>';
            actionSection.classList.add('hidden');
            nonWaitingNotice.classList.remove('hidden');
            noticeStatus.innerText = 'Ditolak';
        }

        document.getElementById('booking-modal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('booking-modal').classList.add('hidden');
    }

    function zoomKTM(src) {
        if(!src) return;
        document.getElementById('zoom-img-tag').src = src;
        document.getElementById('ktm-zoom-modal').classList.remove('hidden');
    }

    // Row click event
    document.querySelectorAll('.booking-row').forEach(row => {
        row.addEventListener('click', function() {
            const booking = JSON.parse(this.getAttribute('data-booking'));
            const user = JSON.parse(this.getAttribute('data-user'));
            const room = JSON.parse(this.getAttribute('data-room'));
            openDetailModal(booking, user, room);
        });
    });

    function submitDecision(status) {
        const bookingId = document.getElementById('modal-booking-id').value;
        const catatan = document.getElementById('modal-catatan').value;

        if (status === 'ditolak' && !catatan.trim()) {
            alert('Catatan / alasan penolakan wajib diisi jika menolak peminjaman.');
            document.getElementById('modal-catatan').focus();
            return;
        }

        fetch(`/admin/bookings/${bookingId}/status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ status: status, catatan: catatan })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                closeModal();
                showToast(data.message, 'success');

                // Update badge in table instantly
                const badgeContainer = document.getElementById(`status-badge-${bookingId}`);
                if (badgeContainer) {
                    if (status === 'disetujui') {
                        badgeContainer.innerHTML = '<span class="bg-emerald-50 text-emerald-700 text-xs font-bold px-3 py-1 rounded-full border border-emerald-200">Disetujui</span>';
                    } else {
                        badgeContainer.innerHTML = '<span class="bg-rose-50 text-rose-700 text-xs font-bold px-3 py-1 rounded-full border border-rose-200">Ditolak</span>';
                    }
                }
            } else {
                showToast(data.message || 'Terjadi kesalahan.', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Terjadi kesalahan pada server.', 'error');
        });
    }

    function showToast(message, type) {
        const toast = document.getElementById('admin-toast');
        const toastMsg = document.getElementById('admin-toast-message');
        const toastIcon = document.getElementById('admin-toast-icon');

        toastMsg.innerText = message;
        if (type === 'success') {
            toastIcon.className = 'fa-solid fa-circle-check text-emerald-400 text-xl';
        } else {
            toastIcon.className = 'fa-solid fa-circle-exclamation text-rose-400 text-xl';
        }

        toast.classList.remove('hidden');
        setTimeout(() => {
            toast.classList.add('hidden');
        }, 4000);
    }
</script>
@endsection
