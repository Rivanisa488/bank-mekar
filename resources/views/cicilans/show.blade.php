@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Detail Cicilan</h2>

    <div class="mb-3">
        <strong>Nama Peminjam:</strong> {{ $cicilan->peminjam->nama }}
    </div>

    <div class="mb-3">
        <strong>Jumlah Cicilan:</strong> Rp {{ number_format($cicilan->jumlah, 0, ',', '.') }}
    </div>

    <div class="mb-3">
        <strong>Tanggal Bayar:</strong> {{ $cicilan->tanggal_bayar }}
    </div>

    <div class="mb-3">
        <strong>Keterangan:</strong> {{ $cicilan->keterangan }}
    </div>

    <a href="{{ route('cicilans.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
