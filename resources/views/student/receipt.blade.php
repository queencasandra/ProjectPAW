<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Peminjaman - GKM FILKOM UB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @media print {
            body { print-color-adjust: exact; -webkit-print-color-adjust: exact; background: #fff; }
            .no-print { display: none !important; }
            .print-shadow { box-shadow: none !important; border: 1px solid #ccc !important; }
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen py-10 px-4 flex flex-col items-center justify-between">

    <!-- Action Buttons (No Print) -->
    <div class="no-print mb-6 w-full max-w-xl flex justify-between items-center">
        <a href="{{ route('student.history') }}" class="bg-white hover:bg-gray-50 text-gray-700 font-semibold px-4 py-2 rounded-xl text-sm shadow-sm border border-gray-200 transition">
            <i class="fa-solid fa-arrow-left mr-2"></i> Kembali
        </a>
        <button onclick="window.print()" class="bg-[#003366] hover:bg-indigo-900 text-white font-semibold px-6 py-2 rounded-xl text-sm shadow transition flex items-center space-x-2">
            <i class="fa-solid fa-print"></i>
            <span>Cetak / Unduh PDF</span>
        </button>
    </div>

    <!-- Receipt Card -->
    <div class="bg-white rounded-2xl print-shadow shadow-lg border border-gray-200 max-w-xl w-full p-8 space-y-6 relative overflow-hidden">
        <!-- Watermark / Top Banner -->
        <div class="absolute top-0 left-0 right-0 h-3 bg-gradient-to-r from-[#003366] via-[#4f46e5] to-[#FFB800]"></div>

        <!-- Header -->
        <div class="text-center border-b border-gray-100 pb-6 pt-2">
            <div class="flex items-center justify-center space-x-2 text-2xl font-black text-[#003366] mb-1">
                <i class="fa-solid fa-graduation-cap text-[#FFB800] mr-1"></i>
                <span>BARA GKM FILKOM UB</span>
            </div>
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-widest">Bukti Resmi Peminjaman Ruangan Kegiatan Mahasiswa</p>
        </div>

        <!-- Status Badge -->
        <div class="flex justify-between items-center bg-emerald-50 border border-emerald-200 rounded-xl p-4">
            <div>
                <span class="text-xs font-semibold text-emerald-800 uppercase tracking-wider block">Status Pengajuan</span>
                <span class="text-base font-bold text-emerald-900 flex items-center mt-0.5">
                    <i class="fa-solid fa-circle-check text-emerald-600 mr-2"></i>DISETUJUI (APPROVED)
                </span>
            </div>
            <div class="text-right">
                <span class="text-xs text-gray-400 block">ID Booking</span>
                <span class="text-sm font-mono font-bold text-gray-700">#GKM-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</span>
            </div>
        </div>

        <!-- Details Grid -->
        <div class="space-y-4 text-sm">
            <div class="grid grid-cols-3 border-b border-gray-50 pb-3">
                <span class="text-gray-500 font-medium">Nama Peminjam</span>
                <span class="col-span-2 font-bold text-gray-800">{{ $booking->user->name }} (NIM: {{ $booking->user->nim }})</span>
            </div>
            <div class="grid grid-cols-3 border-b border-gray-50 pb-3">
                <span class="text-gray-500 font-medium">No. HP / WhatsApp</span>
                <span class="col-span-2 font-bold text-gray-800">{{ $booking->no_hp }}</span>
            </div>
            <div class="grid grid-cols-3 border-b border-gray-50 pb-3">
                <span class="text-gray-500 font-medium">Ruangan</span>
                <span class="col-span-2 font-bold text-gray-800">{{ $booking->room->nama }} ({{ $booking->room->kode }} - Lantai {{ $booking->room->lantai }})</span>
            </div>
            <div class="grid grid-cols-3 border-b border-gray-50 pb-3">
                <span class="text-gray-500 font-medium">Tanggal Kegiatan</span>
                <span class="col-span-2 font-bold text-gray-800">{{ \Carbon\Carbon::parse($booking->tanggal)->translatedFormat('l, d F Y') }}</span>
            </div>
            <div class="grid grid-cols-3 border-b border-gray-50 pb-3">
                <span class="text-gray-500 font-medium">Slot Waktu</span>
                <span class="col-span-2 font-bold text-[#003366]"><i class="fa-regular fa-clock mr-1"></i>{{ $booking->slot }}</span>
            </div>
            <div class="grid grid-cols-3 border-b border-gray-50 pb-3">
                <span class="text-gray-500 font-medium">Nama Kegiatan</span>
                <span class="col-span-2 font-bold text-gray-800">{{ $booking->nama_kegiatan }}</span>
            </div>
            <div class="grid grid-cols-3 border-b border-gray-50 pb-3">
                <span class="text-gray-500 font-medium">Jumlah Peserta</span>
                <span class="col-span-2 font-bold text-gray-800">{{ $booking->jumlah_peserta }} Orang</span>
            </div>
            <div class="grid grid-cols-3 border-b border-gray-50 pb-3">
                <span class="text-gray-500 font-medium">Keperluan</span>
                <span class="col-span-2 text-gray-700">{{ $booking->keperluan }}</span>
            </div>
            <div class="grid grid-cols-3 pb-2">
                <span class="text-gray-500 font-medium">Catatan Admin</span>
                <span class="col-span-2 text-gray-700 font-semibold">{{ $booking->catatan ?? 'Gunakan ruangan dengan tertib dan jaga kebersihan.' }}</span>
            </div>
        </div>

        <!-- Footer Note / Signature Simulation -->
        <div class="border-t border-gray-100 pt-6 flex justify-between items-end text-xs text-gray-500">
            <div>
                <p class="font-semibold text-gray-700">Fakultas Ilmu Komputer UB</p>
                <p>Dokumen ini sah dan dicetak secara otomatis dari sistem BARA GKM.</p>
                <p class="mt-1 font-mono">Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }} WIB</p>
            </div>
            <div class="text-center">
                <div class="w-20 h-20 bg-gray-50 border border-dashed border-gray-300 rounded-lg flex items-center justify-center mx-auto mb-1 text-[10px] text-gray-400">
                    <i class="fa-solid fa-qrcode text-3xl text-gray-500"></i>
                </div>
                <span class="font-semibold text-gray-600">Verifikasi QR</span>
            </div>
        </div>
    </div>

    <!-- Bottom Spacing -->
    <div class="no-print h-10"></div>
</body>
</html>
