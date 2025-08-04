@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Cicilan</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('cicilans.update', $cicilan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="peminjam_id" class="form-label">Nama Peminjam</label>
            <select name="peminjam_id" id="peminjam_id" class="form-control" required>
                @foreach ($peminjams as $peminjam)
                    <option value="{{ $peminjam->id }}" {{ $cicilan->peminjam_id == $peminjam->id ? 'selected' : '' }}>
                        {{ $peminjam->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="jumlah" class="form-label">Jumlah Cicilan</label>
            <input type="number" name="jumlah" class="form-control" value="{{ $cicilan->jumlah }}" required>
        </div>

        <div class="mb-3">
            <label for="tanggal_bayar" class="form-label">Tanggal Bayar</label>
            <input type="date" name="tanggal_bayar" class="form-control" value="{{ $cicilan->tanggal_bayar }}" required>
        </div>

        <div class="mb-3">
            <label for="keterangan" class="form-label">Keterangan</label>
            <textarea name="keterangan" class="form-control">{{ $cicilan->keterangan }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('cicilans.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
