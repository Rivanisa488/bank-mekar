@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Cicilan</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('cicilans.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="peminjam_id" class="form-label">Nama Peminjam</label>
            <select name="peminjam_id" id="peminjam_id" class="form-control" required>
                <option value="">-- Pilih Peminjam --</option>
                @foreach ($peminjams as $peminjam)
                    <option value="{{ $peminjam->id }}">{{ $peminjam->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="jumlah_pinjam" class="form-label">Jumlah Pinjam</label>
            <input type="number" name="jumlah_pinjam" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="jumlah_cicilan" class="form-label">Jumlah Cicilan</label>
            <input type="number" name="jumlah_cicilan" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="tanggal_pengembalian" class="form-label">Tanggal Pengembalian</label>
            <input type="date" name="tanggal_pengembalian" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('cicilans.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
