<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/bara.png') }}">
    <title>Daftar Akun - GKM Booking FILKOM UB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        filkom: {
                            blue: '#1d4f9f',
                            dark: '#0f2e63',
                            orange: '#f47b20',
                            bg: '#f3f6fc'
                        }
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="bg-[#f3f6fc] font-sans min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl border border-gray-100 p-8 space-y-6 relative overflow-hidden">
        <!-- Decorative subtle accent -->
        <div class="absolute -top-10 -right-10 w-28 h-28 bg-[#f47b20] opacity-10 rounded-full pointer-events-none"></div>

        <!-- Bara Image (No background) + Title -->
        <div class="text-center space-y-3">
            <div class="flex justify-center">
                <img src="{{ asset('images/bara.png') }}" alt="Bara FILKOM UB" style="height: 130px; width: auto; background: transparent !important;" class="bara-img">
            </div>
            <div>
                <h1 class="text-2xl font-black tracking-tight">
                    <span class="text-[#1d4f9f]">GKM</span> <span class="text-[#f47b20]">Booking</span>
                </h1>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-0.5">Pendaftaran Mahasiswa FILKOM UB</p>
            </div>
        </div>

        @if($errors->any())
            <div class="bg-rose-50 border-l-4 border-rose-500 p-3 rounded-r-xl text-xs text-rose-800 font-semibold space-y-1">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama Lengkap Anda" class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#1d4f9f] focus:outline-none transition">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nomor Induk Mahasiswa (NIM)</label>
                <input type="text" name="nim" value="{{ old('nim') }}" required placeholder="Contoh: 215150... " class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#1d4f9f] focus:outline-none transition">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Email UB</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@student.ub.ac.id" class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#1d4f9f] focus:outline-none transition">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Kata Sandi</label>
                <input type="password" name="password" required placeholder="Minimal 8 karakter" class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#1d4f9f] focus:outline-none transition">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" required placeholder="Ulangi kata sandi" class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#1d4f9f] focus:outline-none transition">
            </div>

            <button type="submit" class="w-full bg-[#f47b20] hover:bg-[#d86a18] text-white font-bold py-3 rounded-xl text-sm transition shadow-md">
                Daftar Sekarang
            </button>
        </form>

        <div class="text-center pt-4 border-t border-gray-100 text-xs text-gray-500">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-[#1d4f9f] hover:underline font-bold">Masuk di sini</a>
        </div>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
