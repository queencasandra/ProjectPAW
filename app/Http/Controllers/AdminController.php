<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalRooms = Room::count();
        $totalMenunggu = Booking::where('status', 'menunggu')->count();
        $totalDisetujui = Booking::where('status', 'disetujui')->count();
        $totalDitolak = Booking::where('status', 'ditolak')->count();

        $recentBookings = Booking::with(['user', 'room'])->latest()->take(5)->get();

        // Chart 1: Status distribution
        $statusCounts = [
            'menunggu' => $totalMenunggu,
            'disetujui' => $totalDisetujui,
            'ditolak' => $totalDitolak,
        ];

        // Chart 2: Bookings per room
        $rooms = Room::withCount('bookings')->get();
        $roomLabels = $rooms->pluck('kode');
        $roomCounts = $rooms->pluck('bookings_count');

        return view('admin.dashboard', compact(
            'totalRooms',
            'totalMenunggu',
            'totalDisetujui',
            'totalDitolak',
            'recentBookings',
            'statusCounts',
            'roomLabels',
            'roomCounts'
        ));
    }

    public function approvals(Request $request)
    {
        $query = Booking::with(['user', 'room']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_kegiatan', 'like', "%{$search}%")
                  ->orWhereHas('user', function($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%")
                        ->orWhere('nim', 'like', "%{$search}%");
                  })
                  ->orWhereHas('room', function($r) use ($search) {
                      $r->where('nama', 'like', "%{$search}%")
                        ->orWhere('kode', 'like', "%{$search}%");
                  });
            });
        }

        $bookings = $query->latest()->paginate(10)->withQueryString();

        return view('admin.approvals', compact('bookings'));
    }

    public function updateBookingStatus(Request $request, Booking $booking)
    {
        if ($booking->status !== 'menunggu') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya pengajuan dengan status menunggu yang dapat diputuskan.'
            ], 422);
        }

        $request->validate([
            'status' => 'required|in:disetujui,ditolak',
            'catatan' => 'nullable|string|max:500',
        ]);

        $booking->status = $request->status;
        $booking->catatan = $request->catatan;
        $booking->save();

        return response()->json([
            'success' => true,
            'message' => 'Status peminjaman berhasil diperbarui menjadi ' . ucfirst($booking->status),
            'status' => $booking->status,
            'status_label' => ucfirst($booking->status),
        ]);
    }

    public function rooms()
    {
        $rooms = Room::withCount('bookings')->get();
        return view('admin.rooms', compact('rooms'));
    }

    public function storeRoom(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|max:50|unique:rooms,kode',
            'nama' => 'required|string|max:255',
            'lantai' => 'required|integer|min:1',
            'kapasitas' => 'required|integer|min:1',
            'fasilitas' => 'required|string',
        ]);

        Room::create($request->all());

        return redirect()->route('admin.rooms')->with('success', 'Ruangan berhasil ditambahkan.');
    }

    public function updateRoom(Request $request, Room $room)
    {
        $request->validate([
            'kode' => 'required|string|max:50|unique:rooms,kode,' . $room->id,
            'nama' => 'required|string|max:255',
            'lantai' => 'required|integer|min:1',
            'kapasitas' => 'required|integer|min:1',
            'fasilitas' => 'required|string',
        ]);

        $room->update($request->all());

        return redirect()->route('admin.rooms')->with('success', 'Ruangan berhasil diperbarui.');
    }

    public function destroyRoom(Room $room)
    {
        $room->delete();
        return redirect()->route('admin.rooms')->with('success', 'Ruangan berhasil dihapus.');
    }
}
