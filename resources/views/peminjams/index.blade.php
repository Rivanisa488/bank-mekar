@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-4">Daftar Biodata Peminjam</h1>

    @if (session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('peminjams.create') }}" class="mb-4 inline-block bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">+ Tambah Peminjam</a>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($peminjams as $peminjam)
            <div class="bg-white shadow rounded p-4">
                @if ($peminjam->foto)
                    <img src="{{ asset('storage/' . $peminjam->foto) }}" alt="Foto {{ $peminjam->nama }}" class="w-full h-48 object-cover rounded mb-4">
                @else
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center rounded mb-4 text-gray-500">Tidak ada foto</div>
                @endif

                <h2 class="text-xl font-semibold">{{ $peminjam->nama }}</h2>
                <p class="text-gray-700 mb-1"><strong>Alamat:</strong> {{ $peminjam->alamat }}</p>
                <p class="text-gray-700 mb-3"><strong>Jumlah Pinjam:</strong> Rp{{ number_format($peminjam->jumlah_pinjam, 0, ',', '.') }}</p>

                <div class="flex gap-2">
                    <a href="{{ route('peminjams.edit', $peminjam) }}" class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">Edit</a>

                    <form action="{{ route('peminjams.destroy', $peminjam) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus peminjam ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="col-span-3 text-gray-500">Belum ada data peminjam.</p>
        @endforelse
    </div>
</div>
@endsection
