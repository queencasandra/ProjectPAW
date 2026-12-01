// Interactive Bara helper for tips
document.addEventListener('DOMContentLoaded', () => {
    const tips = {
        'dashboard': [
            "Halo! Mau pinjam ruangan apa hari ini? Jangan lupa cek jadwal dulu ya!",
            "Tips: Pastikan mengajukan booking minimal H-1 kegiatan agar disetujui admin.",
            "Semangat kuliah dan kegiatannya! GKM FILKOM UB siap mendukungmu."
        ],
        'rooms': [
            "Pilih lantai yang sesuai dengan kebutuhan kelompokmu ya!",
            "Setiap ruangan dilengkapi fasilitas proyektor dan AC yang nyaman.",
            "Klik 'Cek Ketersediaan & Booking' untuk melihat slot jam yang kosong."
        ],
        'history': [
            "Pantau terus status pengajuannya di sini. Kalau disetujui, langsung cetak buktinya!",
            "Jangan lupa membawa bukti peminjaman saat masuk ruangan.",
            "Hubungi admin GKM jika ada kendala seputar jadwal."
        ],
        'profile': [
            "Pastikan NIM dan nomor WhatsApp-mu aktif agar mudah dihubungi.",
            "Data profil yang valid memperlancar proses verifikasi peminjaman."
        ],
        'default': [
            "Halo! Aku Bara, maskot setia FILKOM UB. Ada yang bisa kubantu?",
            "Jaga kebersihan dan fasilitas ruangan setelah digunakan ya!",
            "Gunakan fasilitas dengan bijak untuk kemajuan bersama mahasiswa FILKOM."
        ]
    };

    document.querySelectorAll('.bara-img').forEach(img => {
        img.addEventListener('click', (e) => {
            e.stopPropagation();
            // Determine page context
            let path = window.location.pathname;
            let key = 'default';
            if (path.includes('dashboard')) key = 'dashboard';
            else if (path.includes('rooms')) key = 'rooms';
            else if (path.includes('history')) key = 'history';
            else if (path.includes('profile')) key = 'profile';

            const pageTips = tips[key] || tips['default'];
            const randomTip = pageTips[Math.floor(Math.random() * pageTips.length)];

            // Remove existing bubble if any
            const existingBubble = document.getElementById('bara-speech-bubble');
            if (existingBubble) existingBubble.remove();

            // Create speech bubble
            const bubble = document.createElement('div');
            bubble.id = 'bara-speech-bubble';
            bubble.className = 'absolute z-50 bg-white border border-[#1d4f9f] text-[#0f2e63] px-4 py-3 rounded-2xl shadow-xl text-xs sm:text-sm font-medium max-w-xs animate-bounce';
            bubble.style.bottom = '100% ';
            bubble.style.left = '50%';
            bubble.style.transform = 'translateX(-50%) translateY(-10px)';
            bubble.innerHTML = `<i class="fa-solid fa-comment-dots text-[#f47b20] mr-1.5"></i> ${randomTip}`;

            // Ensure parent has relative positioning
            if (getComputedStyle(img.parentElement).position === 'static') {
                img.parentElement.style.position = 'relative';
            }

            img.parentElement.appendChild(bubble);

            setTimeout(() => {
                bubble.remove();
            }, 4000);
        });
    });
});
