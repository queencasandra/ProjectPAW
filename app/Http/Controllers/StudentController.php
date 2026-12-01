<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $totalBookings = Booking::where('user_id', $user->id)->count();
        $activeBookings = Booking::where('user_id', $user->id)->whereIn('status', ['menunggu', 'disetujui'])->count();
        $approvedBookings = Booking::where('user_id', $user->id)->where('status', 'disetujui')->count();
        $recentBookings = Booking::with('room')->where('user_id', $user->id)->latest()->take(5)->get();

        return view('student.dashboard', compact('totalBookings', 'activeBookings', 'approvedBookings', 'recentBookings'));
    }

    public function rooms(Request $request)
    {
        $lantai = $request->input('lantai');
        $query = Room::query();
        if ($lantai) {
            $query->where('lantai', $lantai);
        }
        $rooms = $query->get();
        return view('student.rooms', compact('rooms', 'lantai'));
    }

    public function roomDetail(Room $room, Request $request)
    {
        $date = $request->input('date', now()->toDateString());
        return view('student.room-detail', compact('room', 'date'));
    }

    public function roomSlots(Room $room, Request $request)
    {
        $date = $request->input('tanggal', now()->toDateString());

        $bookedSlots = Booking::where('room_id', $room->id)
            ->where('tanggal', $date)
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->pluck('slot')
            ->toArray();

        $slots = [];
        foreach (Booking::SLOT as $slot) {
            $slots[] = [
                'slot' => $slot,
                'booked' => in_array($slot, $bookedSlots),
            ];
        }

        return response()->json([
            'room' => $room,
            'tanggal' => $date,
            'slots' => $slots,
        ]);
    }

    public function storeBooking(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'tanggal' => 'required|date|after_or_equal:today',
            'slot' => 'required|string',
            'nama_kegiatan' => 'required|string|max:255',
            'jumlah_peserta' => 'required|integer|min:1',
            'keperluan' => 'required|string',
            'no_hp' => 'required|string|max:20',
            'ktm' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Check if slot is already booked
        $existing = Booking::where('room_id', $request->room_id)
            ->where('tanggal', $request->tanggal)
            ->where('slot', $request->slot)
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->exists();

        if ($existing) {
            return back()->withErrors(['slot' => 'Slot waktu pada tanggal tersebut sudah dibooking.'])->withInput();
        }

        $ktmPath = $request->file('ktm')->store('ktm', 'public');

        Booking::create([
            'user_id' => auth()->id(),
            'room_id' => $request->room_id,
            'tanggal' => $request->tanggal,
            'slot' => $request->slot,
            'nama_kegiatan' => $request->nama_kegiatan,
            'jumlah_peserta' => $request->jumlah_peserta,
            'keperluan' => $request->keperluan,
            'no_hp' => $request->no_hp,
            'ktm' => $ktmPath,
            'status' => 'menunggu',
        ]);

        return redirect()->route('student.history')->with('success', 'Booking ruangan berhasil diajukan dan menunggu persetujuan admin.');
    }

    public function history()
    {
        $bookings = Booking::with('room')->where('user_id', auth()->id())->latest()->paginate(10);
        return view('student.history', compact('bookings'));
    }

    public function receipt(Booking $booking)
    {
        if ($booking->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403);
        }
        return view('student.receipt', compact('booking'));
    }

    public function profile()
    {
        $user = auth()->user();
        return view('student.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'name' => 'required|string|max:255',
            'nim' => 'required|string|max:50|unique:users,nim,' . $user->id,
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6|confirmed',
        ]);

        $user->name = $request->name;
        $user->nim = $request->nim;
        $user->email = $request->email;
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }
        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
