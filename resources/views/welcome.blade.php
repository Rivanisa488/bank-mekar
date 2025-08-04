<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome - {{ config('app.name', 'Laravel') }}</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Optional font -->
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
</head>
<body class="antialiased bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-white font-sans">

    <div class="flex items-center justify-center min-h-screen">
        <div class="text-center">
            <h1 class="text-4xl font-bold mb-4">Selamat Datang di {{ config('app.name', 'Laravel') }}</h1>
            <p class="mb-6 text-lg">Aplikasi anda sudah berhasil diinstal dan berjalan!</p>

            <div class="space-x-4">
                <a href="{{ route('login') }}"
                   class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                   Login
                </a>

                <a href="{{ route('register') }}"
                   class="px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 transition">
                   Register
                </a>
            </div>
        </div>
    </div>

</body>
</html>
