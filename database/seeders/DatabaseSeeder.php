<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Room;
use App\Models\Booking;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@gkm.test'],
            [
                'name' => 'Administrator GKM',
                'nim' => '00000000',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        // Create Mahasiswa User
        $mahasiswa = User::firstOrCreate(
            ['email' => 'mhs@gkm.test'],
            [
                'name' => 'Mahasiswa GKM',
                'nim' => '12345678',
                'role' => 'mahasiswa',
                'password' => Hash::make('password'),
            ]
        );

        // Create Rooms
        $room1 = Room::firstOrCreate(
            ['kode' => 'L3'],
            [
                'nama' => 'Ruang Kegiatan Lantai 3',
                'lantai' => 3,
                'kapasitas' => 50,
                'fasilitas' => 'Proyektor, Mic, Speaker',
            ]
        );

        $room2 = Room::firstOrCreate(
            ['kode' => 'L4.1'],
            [
                'nama' => 'Ruang Kegiatan 4.1',
                'lantai' => 4,
                'kapasitas' => 50,
                'fasilitas' => 'TV Monitor, Mic, Speaker',
            ]
        );

        $room3 = Room::firstOrCreate(
            ['kode' => 'L4.2'],
            [
                'nama' => 'Ruang Kegiatan 4.2',
                'lantai' => 4,
                'kapasitas' => 50,
                'fasilitas' => 'Proyektor, Mic, Speaker',
            ]
        );

        // Create initial Bookings if none exist
        if (Booking::count() === 0) {
            Booking::create([
                'user_id' => $mahasiswa->id,
                'room_id' => $room1->id,
                'tanggal' => now()->addDays(1)->toDateString(),
                'slot' => Booking::SLOT[0],
                'nama_kegiatan' => 'Diskusi Kelompok Besar',
                'jumlah_peserta' => 35,
                'keperluan' => 'Diskusi persiapan tugas akhir dan presentasi.',
                'no_hp' => '081234567890',
                'ktm' => 'ktm/sample_ktm.jpg',
                'status' => 'menunggu',
                'catatan' => null,
            ]);

            Booking::create([
                'user_id' => $mahasiswa->id,
                'room_id' => $room2->id,
                'tanggal' => now()->addDays(2)->toDateString(),
                'slot' => Booking::SLOT[1],
                'nama_kegiatan' => 'Seminar Kecil Organisasi',
                'jumlah_peserta' => 45,
                'keperluan' => 'Workshop internal pengurus.',
                'no_hp' => '081234567890',
                'ktm' => 'ktm/sample_ktm.jpg',
                'status' => 'disetujui',
                'catatan' => 'Silakan gunakan fasilitas dengan baik.',
            ]);
        }
    }
}
