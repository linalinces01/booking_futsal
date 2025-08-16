@extends('layouts.app')

@section('content')
    {{-- Hero Section --}}
    <section class="w-full" style="position: relative; height: 26rem;">
      <img src="{{ asset('latar_lapangan.jpg') }}" alt="Latar Lapangan" class="w-full h-full object-cover" style="position: absolute; top: 0; left: 0;">
      <div class="absolute inset-0 flex items-center justify-center">
        <span class="text-white text-3xl font-bold shadow-inner bg-black bg-opacity-40 px-6 py-2 rounded">
          Selamat Datang di Booking Lapangan Futsal
        </span>
      </div>
    </section>

    {{-- Lapangan Cards --}}
    <div class="container mx-auto py-8 px-4">
        <div class="grid md:grid-cols-2 gap-6">

            @foreach($lapangans as $lapangan)
              <div class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col md:flex-row">
                <img class="w-full md:w-48 h-48 md:h-auto object-cover" src="{{ asset('storage/uploads/lapangan/' . $lapangan->gambar) ?? 'https://images.unsplash.com/photo-1601982551384-62f986f2e145' }}" alt="{{ $lapangan->nama }}">
                <div class="p-5 flex flex-col justify-between flex-1">
                  <div>
                    <h3 class="text-xl font-semibold mb-2">{{ $lapangan->nama }}</h3>
                    <p class="text-gray-600 mb-1">Status: {{ $lapangan->status }}</p>
                    <p class="text-gray-600 mb-3">Harga: Rp {{ number_format($lapangan->harga_per_jam, 0, ',', '.') }} / jam</p>
                  </div>
                  <a href="#" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Book Now</a>
                </div>
              </div>
            @endforeach

        </div>
    </div>
@endsection