<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Wisata - {{ $tempat }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-sky-100 to-blue-300 min-h-screen flex items-center justify-center">

    <div class="bg-white shadow-2xl rounded-2xl p-10 w-96 text-center transform hover:scale-105 transition duration-300">
        <div class="mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-sky-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2H5v2a2 2 0 002 2h2a2 2 0 002-2zM19 17v-2h-4v2a2 2 0 002 2h2a2 2 0 002-2zM9 7V5a2 2 0 012-2h2a2 2 0 012 2v2M5 11h14M7 11V9m10 2V9" />
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-gray-800 mb-4">
            🌴 Tiket Wisata 🌴
        </h1>
        <p class="text-lg text-gray-700 mb-2">
            <span class="font-semibold">Tempat Wisata:</span> {{ ucwords(str_replace('-', ' ', $tempat)) }}
        </p>
        <p class="text-lg text-gray-700 mb-6">
            <span class="font-semibold">Harga Tiket:</span> Rp {{ $harga }}
        </p>

        <a href="/" class="text-white bg-sky-500 hover:bg-sky-600 font-semibold py-2 px-4 rounded-lg shadow-md transition duration-200">
            🔙 Kembali ke Menu
        </a>

        <div class="mt-6 text-sm text-gray-500">
            © 2025 TiketWisata App
        </div>
    </div>

</body>
</html>
