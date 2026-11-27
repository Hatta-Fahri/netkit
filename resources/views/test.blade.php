<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NetKit — Halaman Uji Frontend</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 dark:bg-gray-900 flex items-center justify-center p-6">

    <div class="max-w-lg w-full space-y-8">

        {{-- Test Tailwind CSS --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">
                ✅ Tailwind CSS Aktif
            </h1>
            <p class="text-gray-600 dark:text-gray-300">
                Jika teks ini memiliki gaya (font, warna, bayangan kartu), berarti Tailwind CSS berfungsi lewat Vite.
            </p>
        </div>

        {{-- Test Alpine.js --}}
        <div
            class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6"
            x-data="{ count: 0 }"
        >
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">
                ✅ Alpine.js Aktif
            </h2>
            <div class="flex items-center gap-4">
                <button
                    @click="count++"
                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors"
                >
                    Klik saya
                </button>
                <span class="text-lg text-gray-700 dark:text-gray-200">
                    Diklik: <strong x-text="count" class="text-blue-600 dark:text-blue-400">0</strong> kali
                </span>
            </div>
        </div>

        {{-- Test htmx --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">
                ✅ htmx Aktif
            </h2>
            <p class="text-gray-600 dark:text-gray-300 text-sm" x-data x-init="$el.textContent = window.htmx ? 'htmx versi ' + htmx.version + ' berhasil dimuat.' : '❌ htmx belum dimuat.'">
                Memuat...
            </p>
        </div>

    </div>

</body>
</html>
