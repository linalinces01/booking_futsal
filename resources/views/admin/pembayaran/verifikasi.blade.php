@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran')

@section('content')
<div class="max-w-3xl mx-auto py-8">
    <h2 class="text-2xl font-semibold mb-6">Verifikasi Pembayaran</h2>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow rounded-lg p-6 space-y-6">
        {{-- Detail Booking --}}
        <div>
            <h3 class="text-lg font-semibold mb-2">Detail Booking</h3>
            <p><strong>Nama Pemesan:</strong> {{ $pembayaran->booking->user->name }}</p>
            <p><strong>Lapangan:</strong> {{ $pembayaran->booking->lapangan->nama }}</p>
            <p><strong>Tanggal Main:</strong> {{ \Carbon\Carbon::parse($pembayaran->booking->tanggal_main)->format('d M Y') }}</p>
            <p><strong>Jam:</strong> {{ $pembayaran->booking->jam_mulai }} - {{ $pembayaran->booking->jam_selesai }}</p>
            <p><strong>Total Biaya:</strong> Rp {{ number_format($pembayaran->booking->total_biaya, 0, ',', '.') }}</p>
            <p><strong>Status Booking:</strong> 
                <span class="px-2 py-1 text-sm rounded 
                    {{ $pembayaran->booking->status_booking == 'confirmed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                    {{ ucfirst($pembayaran->booking->status_booking) }}
                </span>
            </p>
        </div>

        {{-- Detail Pembayaran --}}
        <div>
            <h3 class="text-lg font-semibold mb-2">Detail Pembayaran</h3>
            <p><strong>Metode:</strong> {{ ucfirst($pembayaran->metode) }}</p>
            <p><strong>Status:</strong> 
                <span class="px-2 py-1 text-sm rounded 
                    {{ $pembayaran->status_pembayaran == 'completed' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    {{ ucfirst($pembayaran->status_pembayaran) }}
                </span>
            </p>
            <p><strong>Tanggal Pembayaran:</strong> 
                {{ $pembayaran->tanggal_pembayaran ? \Carbon\Carbon::parse($pembayaran->tanggal_pembayaran)->format('d M Y H:i') : '-' }}
            </p>

            {{-- Bukti Upload --}}
            <div class="mt-3">
                <p class="font-medium">Bukti Pembayaran:</p>
                @if($pembayaran->bukti_pembayaran)
                    <img src="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}" alt="Bukti Pembayaran" class="mt-2 rounded-lg border max-h-64">
                @else
                    <p class="text-red-600">Belum ada bukti pembayaran.</p>
                @endif
            </div>
        </div>

        {{-- Tombol Verifikasi --}}
        @if($pembayaran->status_pembayaran !== 'completed')
            <form action="{{ route('pembayaran.verifikasi', $pembayaran->id) }}" method="POST" class="text-right">
                @csrf
                @method('PUT')
                <button type="submit" 
                        class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded">
                    Verifikasi Pembayaran
                </button>
            </form>
        @else
            <div class="p-3 bg-green-50 text-green-700 rounded text-center">
                Pembayaran sudah diverifikasi ✅
            </div>
        @endif
    </div>
</div>
@endsection