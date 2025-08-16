<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Lapangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        if (Auth::user()->role === 'admin') {
            $bookings = Booking::with(['user', 'lapangan'])->latest()->get();
            return view('admin.booking.index', compact('bookings'));
        } else {
            $bookings = Booking::with('lapangan')->where('user_id', Auth::id())->latest()->get();
            return view('booking.index', compact('bookings'));
        }
    }

    public function create()
    {
        $lapangans = Lapangan::where('status', 'tersedia')->get();
        return view('booking.create', compact('lapangans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'lapangan_id' => 'required|exists:lapangans,id',
            'tanggal_main' => 'required|date',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai'
        ]);

        $lapangan = Lapangan::findOrFail($request->lapangan_id);
        $durasi = strtotime($request->jam_selesai) - strtotime($request->jam_mulai);
        $jam = $durasi / 3600;
        $total = $jam * $lapangan->harga_per_jam;

        Booking::create([
            'user_id' => Auth::id(),
            'lapangan_id' => $request->lapangan_id,
            'tanggal_booking' => now(),
            'tanggal_main' => $request->tanggal_main,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'total_biaya' => $total,
            'status_booking' => 'pending'
        ]);

        return redirect()->route('booking.index')->with('success', 'Booking berhasil dibuat, silakan lakukan pembayaran.');
    }
}