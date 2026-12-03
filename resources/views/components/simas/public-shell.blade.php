@props([
    'activeNav' => 'pelaporan',
    'title' => 'SIMAS Sekolah — Portal Layanan & QR',
])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen w-full bg-[#F6F7F9] text-[#111827] antialiased font-sans">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 py-5">
        <header class="flex flex-wrap items-center justify-between gap-3 mb-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#F05A28] text-white shadow-sm">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7M17 7H8M17 7V16"/></svg>
                </span>
                <div>
                    <div class="text-[15px] font-bold tracking-tight text-[#111827] leading-none">SIMAS SEKOLAH</div>
                    <div class="text-[11px] text-gray-400 mt-0.5">Portal Pelaporan &amp; QR • SMKN 1 Purwokerto</div>
                </div>
            </a>

            <nav class="flex items-center gap-1.5 rounded-full bg-white p-1.5 shadow-[0_2px_10px_rgba(0,0,0,0.03)] border border-gray-100">
                <a href="{{ route('home') }}" class="rounded-full px-4 py-1.5 text-[12.5px] font-medium transition {{ $activeNav === 'pelaporan' ? 'bg-[#1A1A1A] text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    Lapor Kerusakan
                </a>
                <a href="{{ route('scan') }}" class="rounded-full px-4 py-1.5 text-[12.5px] font-medium transition {{ $activeNav === 'scan' ? 'bg-[#1A1A1A] text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    Scan QR
                </a>
            </nav>
        </header>

        @if (session('success'))
            <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-[13px] font-medium text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-[13px] text-rose-800">
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <main>
            {{ $slot }}
        </main>
    </div>
</body>
</html>

