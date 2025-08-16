<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PembayaranController extends Controller
{
    public function index()
    {
        if (Auth::user()->role === 'admin') {
            $pembayarans = Pembayaran::with(['booking', 'booking.user', 'booking.lapangan'])->latest()->get();
            return view('admin.pembayaran.index', compact('pembayarans'));
        } else {
            return redirect()->route('booking.index');
        }
    }
    public function create($id)
    {
        $booking = Booking::findOrFail($id);
        return view('pembayaran.create', compact('booking'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:booking,id',
            'metode' => 'required|in:transfer,qris',
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $buktiPath = $request->file('bukti_pembayaran')->store('uploads/bukti', 'public');

        $booking = Booking::findOrFail($request->booking_id);

        Pembayaran::create([
            'booking_id' => $request->booking_id,
            'user_id' => Auth::id(),
            'jumlah_pembayaran' => $booking->total_biaya,
            'metode_pembayaran' => $request->metode,
            'tanggal_pembayaran' => now(),
            'bukti_pembayaran' => basename($buktiPath),
            'status_pembayaran' => 'pending'
        ]);

        //update status booking
        $booking->update(['status_booking' => 'waiting_for_confirmation']);

        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran berhasil dibuat.');
    }
        
    public function show($id)
    {
        $pembayaran = Pembayaran::with(['booking.user', 'booking.lapangan'])->findOrFail($id);

        return view('admin.pembayaran.show', compact('pembayaran'));
    }


    public function verifikasi($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->update([
            'status_pembayaran' => 'completed',
            'tanggal_pembayaran' => now()
        ]);

        $pembayaran->booking->update(['status_booking' => 'confirmed']);

        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran berhasil diverifikasi.');
    }
}
