<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 Halaman Tidak Ditemukan — SIMAS Sekolah</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen w-full bg-[#F6F7F9] flex items-center justify-center p-4 antialiased font-sans text-[#111827]">
    <div class="w-full max-w-[440px] card-soft p-8 text-center">
        <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-[#F3F4F6] text-[#111827] text-[18px] font-bold mb-4">404</span>
        <h1 class="text-[22px] font-semibold text-[#111827]">Halaman Tidak Ditemukan</h1>
        <p class="text-[13px] text-gray-500 mt-1.5 mb-6">Tautan yang Anda buka mungkin sudah dipindahkan atau tidak tersedia.</p>
        <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center rounded-full bg-[#1A1A1A] px-6 py-2.5 text-[13px] font-medium text-white hover:bg-black transition">
            Kembali ke Dashboard
        </a>
    </div>
</body>
</html>

