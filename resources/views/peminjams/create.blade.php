@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white p-4 rounded shadow">
    <h2 class="text-xl font-semibold mb-4">Tambah Peminjam</h2>

    <form action="{{ route('peminjams.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="block font-medium">Nama</label>
            <input type="text" name="nama" class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-3">
            <label class="block font-medium">Alamat</label>
            <textarea name="alamat" class="w-full border px-3 py-2 rounded" required></textarea>
        </div>

        <div class="mb-3">
            <label class="block font-medium">Foto</label>
            <input type="file" name="foto" class="w-full border px-3 py-2 rounded" accept="image/*" required>
        </div>

        <div class="mb-3">
            <label class="block font-medium">Jumlah Pinjam</label>
            <input type="number" name="jumlah_pinjam" class="w-full border px-3 py-2 rounded" required>
        </div>

        <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded">
            Simpan
        </button>
    </form>
</div>
@endsection
