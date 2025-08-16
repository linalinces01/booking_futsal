@extends('layouts.admin')

@section('title', 'Tambah Lapangan')

@section('content')
<h2 class="text-xl font-semibold mb-6">Form Tambah Lapangan</h2>
<form method="POST" action="{{ route('lapangan.store') }}" class="space-y-4" enctype="multipart/form-data">
    @csrf
    <div>
        <label class="block mb-1 font-medium">Nama Lapangan</label>
        <input type="text" name="nama" class="w-full px-4 py-2 border rounded" required>
    </div>
    <div>
        <label class="block mb-1 font-medium">Harga per Jam</label>
        <input type="number" name="harga_per_jam" class="w-full px-4 py-2 border rounded" required>
    </div>
    <div>
        <label class="block mb-1 font-medium">Gambar Lapangan</label>
        <input type="file" name="gambar" class="w-full px-4 py-2 border rounded" required>
    </div>
    <div>
        <label class="block mb-1 font-medium">Status</label>
        <select name="status" class="w-full px-4 py-2 border rounded" required>
            <option value="tersedia">Tersedia</option>
            <option value="penuh">Penuh</option>
        </select>
    </div>
    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Simpan</button>
</form>
@endsection