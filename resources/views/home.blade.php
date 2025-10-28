<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Tiket Wisata</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-teal-100 to-blue-300 min-h-screen flex items-center justify-center">

    <div class="bg-white shadow-2xl rounded-2xl p-10 w-[420px] text-center">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">
            🏝️ Pilih Tiket Wisata 🏞️
        </h1>

        <form id="formTiket" class="space-y-6">
            <div>
                <label for="tempat" class="block mb-2 text-lg font-semibold text-gray-700">Tempat Wisata</label>
                <select id="tempat" name="tempat" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-sky-400">
                    <option value="" disabled selected>Pilih Tempat</option>
                    @foreach ($wisataList as $w)
                        <option value="{{ Str::slug($w['nama'], '-') }}" data-harga="{{ $w['harga'] }}">
                            {{ $w['nama'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="harga" class="block mb-2 text-lg font-semibold text-gray-700">Harga Tiket (Rp)</label>
                <input type="text" id="harga" readonly class="w-full bg-gray-100 border border-gray-300 rounded-lg p-3 text-center font-semibold text-gray-700">
            </div>

            <button type="submit" class="w-full bg-sky-500 hover:bg-sky-600 text-white font-semibold py-3 rounded-lg shadow-md transition duration-200">
                Tampilkan Tiket
            </button>
        </form>

        <div class="mt-6 text-sm text-gray-500">
            © 2025 TiketWisata App
        </div>
    </div>

    <script>
        const tempatSelect = document.getElementById('tempat');
        const hargaInput = document.getElementById('harga');
        const form = document.getElementById('formTiket');

        // Tampilkan harga otomatis saat memilih tempat
        tempatSelect.addEventListener('change', function() {
            const selected = tempatSelect.options[tempatSelect.selectedIndex];
            hargaInput.value = parseInt(selected.getAttribute('data-harga')).toLocaleString('id-ID');
        });

        // Arahkan ke halaman tiket
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const tempat = tempatSelect.value;
            const harga = tempatSelect.options[tempatSelect.selectedIndex].getAttribute('data-harga');
            if (tempat && harga) {
                window.location.href = `/tiket/${tempat}/${harga}`;
            }
        });
    </script>

</body>
</html>
