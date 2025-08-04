@extends('layouts.app')

@section('title', 'Edit Peminjam')

@section('content')
<div class="max-w-xl mx-auto mt-8">
    <h2 class="text-2xl font-bold mb-4">Edit Data Peminjam</h2>

    <form action="{{ route('peminjams.update', $peminjam->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="nama" class="block font-medium">Nama</label>
            <input type="text" name="nama" id="nama" value="{{ old('nama', $peminjam->nama) }}" class="w-full border p-2 rounded" required>
            @error('nama') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="alamat" class="block font-medium">Alamat</label>
            <textarea name="alamat" id="alamat" class="w-full border p-2 rounded" required>{{ old('alamat', $peminjam->alamat) }}</textarea>
            @error('alamat') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="foto" class="block font-medium">Foto Baru (Opsional)</label>
            <input type="file" name="foto" id="foto" class="w-full border p-2 rounded">
            @error('foto') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror

            @if($peminjam->foto)
                <p class="mt-2 text-sm text-gray-700">Foto saat ini:</p>
                <img src="{{ asset('storage/' . $peminjam->foto) }}" class="h-20 rounded mt-1">
            @endif
        </div>

        <div class="flex justify-between">
            <a href="{{ route('peminjams.index') }}" class="text-gray-600 hover:underline">Kembali</a>
            <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Update</button>
        </div>
    </form>
</div>
@endsection
