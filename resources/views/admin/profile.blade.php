@extends('layouts.app')

@section('content')
    <div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
        <h2 class="text-2xl font-bold mb-4">Profil Admin</h2>

        <div class="mb-4">
            <label class="block text-gray-700">Nama:</label>
            <p class="text-lg">{{ $user->name }}</p>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700">Email:</label>
            <p class="text-lg">{{ $user->email }}</p>
        </div>
    </div>
@endsection
