@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-4">Dashboard</h1>
    <p class="text-gray-500 mb-6">Selamat datang di <strong>Bank Mekar</strong>. Kelola data peminjam dan cicilan dengan mudah.</p>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Total Peminjam -->
        <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div class="text-pink-600 text-4xl">👤</div>
                <div class="text-right">
                    <div class="text-2xl font-bold">{{ $totalPeminjam }}</div>
                    <div class="text-gray-600">Jumlah Peminjam</div>
                </div>
            </div>
        </div>

        <!-- Total Dana Dipinjam -->
        <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div class="text-purple-600 text-4xl">💰</div>
                <div class="text-right">
                    <div class="text-2xl font-bold">Rp {{ number_format($totalPinjaman, 0, ',', '.') }}</div>
                    <div class="text-gray-600">Total Dana Dipinjam</div>
                </div>
            </div>
        </div>

        <!-- Total Cicilan -->
        <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div class="text-indigo-600 text-4xl">📊</div>
                <div class="text-right">
                    <div class="text-2xl font-bold">{{ $totalCicilan }}</div>
                    <div class="text-gray-600">Jumlah Cicilan</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
