@extends('layouts.admin')

@section('title', 'Data Booking')

@section('content')
<h4 class="mb-4 text-xl font-semibold">Riwayat Booking</h4>
<div class="overflow-x-auto">
    <table class="min-w-full border border-gray-300 divide-y divide-gray-200">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-2 text-left text-gray-700 font-medium">Nama Pemesan</th>
                <th class="px-4 py-2 text-left text-gray-700 font-medium">Lapangan</th>
                <th class="px-4 py-2 text-left text-gray-700 font-medium">Tanggal Booking</th>
                <th class="px-4 py-2 text-left text-gray-700 font-medium">Jam</th>
                <th class="px-4 py-2 text-left text-gray-700 font-medium">Status</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($bookings as $booking)
            <tr>
                <td class="px-4 py-2 whitespace-nowrap">{{ $booking->user->name }}</td>
                <td class="px-4 py-2 whitespace-nowrap">{{ $booking->lapangan->nama }}</td>
                <td class="px-4 py-2 whitespace-nowrap">{{ \Carbon\Carbon::parse($booking->tanggal)->format('d-m-Y') }}</td>
                <td class="px-4 py-2 whitespace-nowrap">{{ $booking->jam_mulai }} - {{ $booking->jam_selesai }}</td>
                <td class="px-4 py-2 whitespace-nowrap capitalize">
                    @if($booking->status_booking == 'pending')
                        <span class="text-yellow-600 font-semibold">Pending</span>
                    @elseif($booking->status_booking == 'confirmed')
                        <span class="text-green-600 font-semibold">Confirmed</span>
                    @elseif($booking->status_booking == 'cancelled')
                        <span class="text-red-600 font-semibold">Cancelled</span>
                    @else
                        {{ $booking->status_booking }}
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection