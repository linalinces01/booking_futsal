@extends('layouts.app') {{-- atau layouts.user jika kamu punya layout khusus --}}

@section('title', 'Daftar Lapangan')

@section('content')
<div class="container mx-auto py-8">
    <h2 class="text-2xl font-semibold mb-6">Daftar Lapangan Tersedia</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($lapangans as $lapangan)
        <div class="bg-white shadow-md rounded overflow-hidden border">
            @if($lapangan->gambar)
                <img src="{{ asset('storage/uploads/lapangan/' . $lapangan->gambar) }}" alt="Lapangan" class="w-full h-48 object-cover">
            @else
                <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-500">
                    <span>Tidak ada gambar</span>
                </div>
            @endif

            <div class="p-4">
                <h3 class="text-lg font-semibold">{{ $lapangan->nama }}</h3>
                <p class="text-sm text-gray-600">Status: {{ $lapangan->status }}</p>
                <p class="text-blue-600 font-bold mt-2">Rp {{ number_format($lapangan->harga_per_jam, 0, ',', '.') }} / jam</p>
                @auth
                    @if(Auth::user()->role == 'user' && $lapangan->status == 'tersedia')
                    <a href="{{ route('booking.create', ['lapangan_id' => $lapangan->id]) }}"
                       class="inline-block mt-4 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                        Booking Sekarang
                    </a>
                    @else
                    <span class="inline-block mt-4 bg-gray-300 text-gray-700 px-4 py-2 rounded">
                        Tidak Tersedia
                    </span>
                    @endif
                @endauth
            </div>
        </div>
        @empty
        <p class="col-span-3 text-center text-gray-500">Belum ada lapangan tersedia.</p>
        @endforelse
    </div>
</div>
@endsection