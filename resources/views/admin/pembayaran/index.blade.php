@extends('layouts.admin')

@section('title', 'Daftar Pembayaran')

@section('content')
<div class="max-w-6xl mx-auto py-8">
    <h2 class="text-2xl font-semibold mb-6">Daftar Pembayaran</h2>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="min-w-full text-sm text-left text-gray-600">
            <thead class="bg-gray-100 text-gray-700 text-sm uppercase">
                <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="px-4 py-3">Pemesan</th>
                    <th class="px-4 py-3">Lapangan</th>
                    <th class="px-4 py-3">Tanggal Main</th>
                    <th class="px-4 py-3">Jam</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Metode</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($pembayarans as $pembayaran)
                    <tr>
                        <td class="px-4 py-3">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3">{{ $pembayaran->booking->user->name }}</td>
                        <td class="px-4 py-3">{{ $pembayaran->booking->lapangan->nama }}</td>
                        <td class="px-4 py-3">{{ \Carbon\Carbon::parse($pembayaran->booking->tanggal_main)->format('d M Y') }}</td>
                        <td class="px-4 py-3">{{ $pembayaran->booking->jam_mulai }} - {{ $pembayaran->booking->jam_selesai }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($pembayaran->booking->total_biaya, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 capitalize">{{ $pembayaran->metode }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-xs rounded 
                                {{ $pembayaran->status_pembayaran == 'completed' 
                                    ? 'bg-green-100 text-green-700' 
                                    : 'bg-yellow-100 text-yellow-700' }}">
                                {{ ucfirst($pembayaran->status_pembayaran) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('pembayaran.show', $pembayaran->id) }}" 
                               class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded">
                                Lihat & Verifikasi
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-4 py-6 text-center text-gray-500">
                            Belum ada pembayaran masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection