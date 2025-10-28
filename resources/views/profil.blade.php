<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-100 to-sky-300 min-h-screen flex items-center justify-center">

    <div class="bg-white shadow-2xl rounded-2xl p-10 w-[400px] text-center transform hover:scale-105 transition duration-300">
        <div class="mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-sky-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 2.28-1.72 4.11-3.94 4.41M12 11c0-2.28 1.72-4.11 3.94-4.41M12 11V3m0 8l4 4m-8 0l4-4" />
            </svg>
        </div>

        <h1 class="text-2xl font-bold text-gray-800 mb-4">
            👤 Profil Mahasiswa
        </h1>

        <p class="text-lg text-gray-700 mb-3">
            <span class="font-semibold text-sky-600">Nama Mahasiswa:</span> {{ ucwords($nama) }}
        </p>
        <p class="text-lg text-gray-700 mb-6">
            <span class="font-semibold text-sky-600">Produk yang Dipilih:</span> {{ ucfirst($produk) }}
        </p>

        <div class="bg-sky-100 rounded-xl p-4 mb-6">
            <p class="text-gray-600 text-sm italic">
                "Mahasiswa {{ ucwords($nama) }} sedang mempelajari sistem informasi terintegrasi dan memilih produk kategori <b>{{ ucfirst($produk) }}</b>."
            </p>
        </div>

        <a href="/" class="bg-sky-500 hover:bg-sky-600 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition duration-200">
            🔙 Kembali ke Beranda
        </a>

        <div class="mt-6 text-sm text-gray-500">
            © 2025 Workshop Sistem Terintegrasi
        </div>
    </div>

</body>
</html>
