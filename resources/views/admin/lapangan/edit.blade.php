@extends('layouts.admin')

@section('title', 'Edit Lapangan')

@section('content')
<h2 class="text-xl font-semibold mb-6">Edit Data Lapangan</h2>
<form method="POST" action="{{ route('lapangan.update', $lapangan->id) }}" class="space-y-4" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div>
        <label class="block mb-1 font-medium">Nama Lapangan</label>
        <input type="text" name="nama" value="{{ old('nama', $lapangan->nama) }}" class="w-full px-4 py-2 border rounded" required>
    </div>
    <div>
        <label class="block mb-1 font-medium">Harga per Jam</label>
        <input type="number" name="harga_per_jam" value="{{ old('harga_per_jam', $lapangan->harga_per_jam) }}" class="w-full px-4 py-2 border rounded" required>
    </div>
    <div>
        <label class="block mb-1 font-medium">Gambar Lapangan</label>
        <input type="file" name="gambar" class="w-full px-4 py-2 border rounded">
    </div>
    @if($lapangan->gambar)
        <div>
            <label class="block mb-1 font-medium">Gambar Saat Ini</label>
            <img src="{{ asset('storage/uploads/lapangan/' . $lapangan->gambar) }}" alt="Gambar Lapangan" class="h-32 mb-2">
        </div>
    @endif
    <div>
        <label class="block mb-1 font-medium">Status</label>
        <select name="status" class="w-full px-4 py-2 border rounded" required>
            <option value="tersedia" {{ old('status', $lapangan->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
            <option value="penuh" {{ old('status', $lapangan->status) == 'penuh' ? 'selected' : '' }}>Penuh</option>
        </select>
    </div>
    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Simpan</button>
</form>
@endsection