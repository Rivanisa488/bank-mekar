@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Daftar Cicilan</h1>

    <a href="{{ route('cicilans.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">+ Tambah Cicilan</a>

    <table class="min-w-full bg-white rounded shadow overflow-hidden">
        <thead class="bg-gray-200">
            <tr>
                <th class="px-4 py-2">Nama Peminjam</th>
                <th class="px-4 py-2">Jumlah Pinjam</th>
                <th class="px-4 py-2">Tanggal Kembali</th>
                <th class="px-4 py-2">Jumlah Cicilan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cicilans as $cicilan)
                <tr class="border-t">
                    <td class="px-4 py-2">{{ $cicilan->peminjam->nama ?? '-' }}</td>
                    <td class="px-4 py-2">Rp {{ number_format($cicilan->jumlah_pinjam, 0, ',', '.') }}</td>
                    <td class="px-4 py-2">{{ $cicilan->tanggal_kembali }}</td>
                    <td class="px-4 py-2">{{ $cicilan->jumlah_cicilan }}</td>
                    @if ($peminjam->foto)
    <img src="{{ asset('storage/' . $peminjam->foto) }}" alt="Foto" class="w-32 h-32 object-cover rounded">
@else
    <span class="text-gray-500">Tidak ada foto</span>
@endif

                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
