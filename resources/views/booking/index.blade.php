@extends('layouts.app') {{-- atau layouts.user --}}

@section('title', 'Riwayat Booking')

@section('content')
<div class="max-w-5xl mx-auto py-8">
    <h2 class="text-2xl font-semibold mb-6">Riwayat Booking Anda</h2>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-200 shadow-md rounded">
            <thead class="bg-gray-100">
                <tr>
                    <th class="py-3 px-4 text-left border-b">Lapangan</th>
                    <th class="py-3 px-4 text-left border-b">Tanggal Main</th>
                    <th class="py-3 px-4 text-left border-b">Jam</th>
                    <th class="py-3 px-4 text-left border-b">Total Biaya</th>
                    <th class="py-3 px-4 text-left border-b">Status</th>
                    <th class="py-3 px-4 text-left border-b">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                <tr class="hover:bg-gray-50">
                    <td class="py-2 px-4 border-b">{{ $booking->lapangan->nama }}</td>
                    <td class="py-2 px-4 border-b">{{ \Carbon\Carbon::parse($booking->tanggal_main)->format('d M Y') }}</td>
                    <td class="py-2 px-4 border-b">
                        {{ \Carbon\Carbon::parse($booking->jam_mulai)->format('H:i') }} - 
                        {{ \Carbon\Carbon::parse($booking->jam_selesai)->format('H:i') }}
                    </td>
                    <td class="py-2 px-4 border-b">Rp {{ number_format($booking->total_biaya, 0, ',', '.') }}</td>
                    <td class="py-2 px-4 border-b">
                        <span class="inline-block px-2 py-1 rounded text-sm
                            @if($booking->status_booking === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($booking->status_booking === 'confirmed') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ ucfirst($booking->status_booking) }}
                        </span>
                    </td>
                    <td class="py-2 px-4 border-b">
                        @if($booking->status_booking === 'pending')
                            <a href="{{ route('pembayaran.create', $booking->id) }}" class="inline-block px-3 py-1 text-sm text-white bg-blue-500 rounded hover:bg-blue-600">Bayar</a>
                        @else
                            <span class="text-sm text-gray-500 italic">Sudah Dibayar</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-gray-500">Belum ada riwayat booking.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection