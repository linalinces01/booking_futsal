@extends('layouts.app')

@section('title', 'Booking Lapangan')

@section('content')
<div class="max-w-3xl mx-auto py-8">
    <h2 class="text-2xl font-semibold mb-6">Form Booking Lapangan</h2>

    @if($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white shadow-md rounded-lg px-6 py-5">
        <form action="{{ route('booking.store') }}" method="POST">
            @csrf

            {{-- Pilih Lapangan --}}
            <div class="mb-4">
                <label for="lapangan_id" class="block mb-1 font-medium">Pilih Lapangan</label>
                <select name="lapangan_id" id="lapangan_id" 
                        class="w-full border-gray-300 rounded px-3 py-2 focus:ring focus:ring-blue-200" required>
                    <option value="">-- Pilih Lapangan --</option>
                    @foreach($lapangans as $lapangan)
                        <option value="{{ $lapangan->id }}" {{ old('lapangan_id') == $lapangan->id ? 'selected' : '' }}>
                            {{ $lapangan->nama }} - Rp {{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}/jam
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Tanggal Booking (otomatis hari ini) --}}
            <div class="mb-4">
                <label class="block mb-1 font-medium">Tanggal Booking</label>
                <input type="text" value="{{ now()->format('d-m-Y') }}" 
                       class="w-full border-gray-300 rounded px-3 py-2 bg-gray-100" readonly>
                <input type="hidden" name="tanggal_booking" value="{{ now()->toDateString() }}">
            </div>

            {{-- Tanggal Main --}}
            <div class="mb-4">
                <label for="tanggal_main" class="block mb-1 font-medium">Tanggal Main</label>
                <input type="date" name="tanggal_main" id="tanggal_main" 
                       class="w-full border-gray-300 rounded px-3 py-2" 
                       value="{{ old('tanggal_main') }}" required>
            </div>

            {{-- Jam Mulai --}}
            <div class="mb-4">
                <label for="jam_mulai" class="block mb-1 font-medium">Jam Mulai</label>
                <input type="time" name="jam_mulai" id="jam_mulai" 
                       class="w-full border-gray-300 rounded px-3 py-2" 
                       value="{{ old('jam_mulai') }}" required>
            </div>

            {{-- Jam Selesai --}}
            <div class="mb-4">
                <label for="jam_selesai" class="block mb-1 font-medium">Jam Selesai</label>
                <input type="time" name="jam_selesai" id="jam_selesai" 
                       class="w-full border-gray-300 rounded px-3 py-2" 
                       value="{{ old('jam_selesai') }}" required>
            </div>

            {{-- Total Biaya (otomatis dihitung di backend) --}}
            <div class="mb-4">
                <label class="block mb-1 font-medium">Total Biaya</label>
                <input type="text" value="Akan dihitung otomatis" 
                       class="w-full border-gray-300 rounded px-3 py-2 bg-gray-100" readonly>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded-lg shadow">
                    Booking Sekarang
                </button>
            </div>
        </form>
    </div>
</div>
@endsection