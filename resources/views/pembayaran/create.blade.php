@extends('layouts.app')

@section('title', 'Pembayaran Booking')

@section('content')
<div class="max-w-xl mx-auto py-8">
    <h2 class="text-2xl font-semibold mb-6">Pembayaran Booking Lapangan</h2>

    <div class="mb-6 p-4 border rounded bg-gray-50">
        <p><strong>Lapangan:</strong> {{ $booking->lapangan->nama }}</p>
        <p><strong>Tanggal Main:</strong> {{ $booking->tanggal_main }}</p>
        <p><strong>Jam:</strong> {{ $booking->jam_mulai }} - {{ $booking->jam_selesai }}</p>
        <p><strong>Total:</strong> Rp {{ number_format($booking->total_biaya, 0, ',', '.') }}</p>
    </div>

    <form action="{{ route('pembayaran.store', $booking->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <input type="hidden" name="booking_id" value="{{ $booking->id }}">
        <div>
            <label class="block mb-1 font-medium">Metode Pembayaran</label>
            <select name="metode" class="w-full px-4 py-2 border rounded" required>
                <option value="transfer">Transfer Bank</option>
                <option value="qris">QRIS</option>
            </select>
        </div>
        <div>
            <label class="block mb-1 font-medium">Upload Bukti Pembayaran</label>
            <input type="file" name="bukti_pembayaran" class="w-full px-4 py-2 border rounded bg-white" required>
        </div>
        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Kirim Bukti</button>
    </form>
</div>
@endsection
