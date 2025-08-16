@extends('layouts.admin')

@section('title', 'Data Lapangan')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-xl font-semibold">Daftar Lapangan</h2>
    <a href="{{ route('lapangan.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
        <i class="bi bi-plus-circle mr-2"></i> Tambah Lapangan
    </a>
</div>
<table class="min-w-full bg-white border border-gray-200 shadow rounded overflow-hidden">
    <thead class="bg-gray-100">
        <tr>
            <th class="py-2 px-4 border-b text-left">No</th>
            <th class="py-2 px-4 border-b text-left">Gambar</th>
            <th class="py-2 px-4 border-b text-left">Nama Lapangan</th>
            <th class="py-2 px-4 border-b text-left">Harga per Jam</th>
            <th class="py-2 px-4 border-b text-left">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($lapangans as $lapangan)
        <tr class="hover:bg-gray-50">
            <td class="py-2 px-4 border-b">{{ $loop->iteration }}</td>
            <td class="py-2 px-4 border-b">
                @if($lapangan->gambar)
                <img src="{{ asset('storage/uploads/lapangan/' . $lapangan->gambar) }}" alt="Gambar Lapangan" class="h-20 w-auto rounded shadow">
                @else
                <span class="text-gray-400 italic">Tidak ada gambar</span>
                @endif
            </td>
            <td class="py-2 px-4 border-b">{{ $lapangan->nama }}</td>
            <td class="py-2 px-4 border-b">Rp {{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}</td>
            <td class="py-2 px-4 border-b">
                <a href="{{ route('lapangan.edit', $lapangan->id) }}" class="inline-block text-yellow-600 hover:text-yellow-800">
                    <i class="bi bi-pencil"></i>
                </a>
                <form action="{{ route('lapangan.destroy', $lapangan->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus lapangan ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-800 ml-2">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
