@props([
    'userName' => auth()->user()->name ?? 'Arfan Pratama',
    'userEmail' => auth()->user()->email ?? 'waka.sarpras@smk.sch.id',
    'activeNav' => 'overview',
    'title' => 'SIMAS Sekolah',
])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen w-full bg-[#F6F7F9] antialiased text-[#111827] font-sans">
    <div class="min-h-screen w-full px-4 py-4 md:px-7 md:py-5 flex flex-col">
        <!-- Top Floating Pill Header -->
        <header class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 pl-1">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#F05A28] text-white shadow-sm">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7M17 7H8M17 7V16"/></svg>
                    </span>
                    <span class="text-[18px] font-bold tracking-tight text-[#111827]">SIMAS</span>
                </a>
                <span class="hidden sm:inline-flex items-center rounded-full bg-white px-3 py-1 text-[11px] font-medium text-gray-500 border border-gray-100">
                    SMK Negeri 1 Purwokerto
                </span>
            </div>

            @php
                $navItems = [
                    'overview' => ['label' => 'Overview', 'route' => route('dashboard')],
                    'lokasi' => ['label' => 'Lokasi', 'route' => route('lokasi.index')],
                    'aset' => ['label' => 'Aset', 'route' => route('aset.index')],
                    'monitoring' => ['label' => 'Monitoring', 'route' => route('monitoring.index')],
                    'perbaikan' => ['label' => 'Perbaikan', 'route' => route('perbaikan.index')],
                    'anggaran' => ['label' => 'Anggaran', 'route' => route('anggaran.index')],
                    'laporan' => ['label' => 'Laporan', 'route' => route('laporan.index')],
                ];
            @endphp

            <nav class="hidden xl:flex items-center gap-1 rounded-full bg-white p-1.5 shadow-[0_2px_8px_rgba(0,0,0,0.03)] border border-gray-100" aria-label="Navigasi Utama">
                @foreach ($navItems as $key => $item)
                    <a href="{{ $item['route'] }}" class="rounded-full px-4 py-2 text-[13px] font-medium transition {{ $activeNav === $key ? 'bg-[#1A1A1A] text-white px-5' : 'text-gray-500 hover:text-gray-900' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-2.5">
                <div class="flex items-center gap-1 rounded-full bg-white p-1.5 shadow-[0_2px_8px_rgba(0,0,0,0.03)] border border-gray-100">
                    <button type="button" class="flex h-8 w-8 items-center justify-center rounded-full text-gray-600 hover:bg-gray-100 transition" title="Cari">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    </button>
                    <button type="button" class="relative flex h-8 w-8 items-center justify-center rounded-full text-gray-600 hover:bg-gray-100 transition" title="Notifikasi">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                        <span class="absolute top-1.5 right-2 h-1.5 w-1.5 rounded-full bg-[#F05A28]"></span>
                    </button>
                    <a href="{{ route('pengaturan.index') }}" class="flex h-8 w-8 items-center justify-center rounded-full text-gray-600 hover:bg-gray-100 transition" title="Pengaturan Sistem">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
                    </a>
                </div>

                <a href="{{ route('pengaturan.index') }}" class="flex items-center gap-2.5 rounded-full bg-white py-1.5 pl-1.5 pr-3.5 shadow-[0_2px_8px_rgba(0,0,0,0.03)] border border-gray-100 hover:bg-gray-50 transition">
                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-[#1A1A1A] text-xs font-semibold text-white">
                        {{ strtoupper(substr($userName, 0, 2)) }}
                    </div>
                    <div class="hidden sm:block text-left leading-tight">
                        <div class="text-[12.5px] font-semibold text-gray-900">{{ $userName }}</div>
                        <div class="text-[10.5px] text-gray-400">{{ $userEmail }}</div>
                    </div>
                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg>
                </a>
            </div>
        </header>

        <!-- Mobile Quick Nav -->
        <nav class="flex lg:hidden items-center gap-1.5 overflow-x-auto pb-3 mb-2">
            @foreach ($navItems as $key => $item)
                <a href="{{ $item['route'] }}" class="shrink-0 rounded-full px-4 py-1.5 text-[12.5px] font-medium {{ $activeNav === $key ? 'bg-[#1A1A1A] text-white' : 'bg-white text-gray-600 border border-gray-100' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
            <a href="{{ route('pengaturan.index') }}" class="shrink-0 rounded-full px-4 py-1.5 text-[12.5px] font-medium {{ $activeNav === 'pengaturan' ? 'bg-[#1A1A1A] text-white' : 'bg-white text-gray-600 border border-gray-100' }}">
                Pengaturan
            </a>
        </nav>

        <div class="flex flex-1 gap-6">
            <!-- Expanded Left Sidebar (w-60) -->
            <aside class="hidden lg:flex flex-col justify-between w-60 shrink-0 gap-4">
                <div class="flex flex-col gap-4">
                    <!-- Main Menu Card -->
                    <div class="rounded-[24px] bg-white p-3 shadow-[0_2px_10px_rgba(17,24,39,0.02)] border border-gray-900/5">
                        <div class="px-3 pt-1 pb-2 text-[11px] font-semibold uppercase tracking-wider text-gray-400">
                            Menu Utama
                        </div>
                        <div class="flex flex-col gap-1">
                            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-full px-3.5 py-2.5 text-[13px] font-medium transition {{ $activeNav === 'overview' ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F6F7F9] hover:text-gray-900' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="7" height="7" x="3" y="3" rx="1.5"/><rect width="7" height="7" x="14" y="3" rx="1.5"/><rect width="7" height="7" x="14" y="14" rx="1.5"/><rect width="7" height="7" x="3" y="14" rx="1.5"/></svg>
                                <span>Dashboard</span>
                            </a>
                            <a href="{{ route('lokasi.index') }}" class="flex items-center gap-3 rounded-full px-3.5 py-2.5 text-[13px] font-medium transition {{ $activeNav === 'lokasi' ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F6F7F9] hover:text-gray-900' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83Z"/><path d="m22 17.65-9.17 4.16a2 2 0 0 1-1.66 0L2 17.65"/><path d="m22 12.65-9.17 4.16a2 2 0 0 1-1.66 0L2 12.65"/></svg>
                                <span>Master Lokasi</span>
                            </a>
                            <a href="{{ route('aset.index') }}" class="flex items-center gap-3 rounded-full px-3.5 py-2.5 text-[13px] font-medium transition {{ $activeNav === 'aset' ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F6F7F9] hover:text-gray-900' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M7 7h.01M17 7h.01M7 17h.01M17 17h.01"/></svg>
                                <span>Inventaris Aset</span>
                            </a>
                            <a href="{{ route('monitoring.index') }}" class="flex items-center gap-3 rounded-full px-3.5 py-2.5 text-[13px] font-medium transition {{ $activeNav === 'monitoring' ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F6F7F9] hover:text-gray-900' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                                <span>Monitoring Kondisi</span>
                            </a>
                            <a href="{{ route('perbaikan.index') }}" class="flex items-center justify-between rounded-full px-3.5 py-2.5 text-[13px] font-medium transition {{ $activeNav === 'perbaikan' ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F6F7F9] hover:text-gray-900' }}">
                                <span class="flex items-center gap-3">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76Z"/></svg>
                                    <span>Kerusakan &amp; Servis</span>
                                </span>
                                <span class="rounded-full px-2 py-0.5 text-[10.5px] font-semibold {{ $activeNav === 'perbaikan' ? 'bg-[#F05A28] text-white' : 'bg-rose-50 text-rose-600' }}">3</span>
                            </a>
                            <a href="{{ route('anggaran.index') }}" class="flex items-center gap-3 rounded-full px-3.5 py-2.5 text-[13px] font-medium transition {{ $activeNav === 'anggaran' ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F6F7F9] hover:text-gray-900' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                                <span>Usulan Anggaran</span>
                            </a>
                            <a href="{{ route('laporan.index') }}" class="flex items-center gap-3 rounded-full px-3.5 py-2.5 text-[13px] font-medium transition {{ $activeNav === 'laporan' ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F6F7F9] hover:text-gray-900' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8M16 13H8M16 17H8"/></svg>
                                <span>Laporan &amp; Analisis</span>
                            </a>
                            <a href="{{ route('pengaturan.index') }}" class="flex items-center gap-3 rounded-full px-3.5 py-2.5 text-[13px] font-medium transition {{ $activeNav === 'pengaturan' ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F6F7F9] hover:text-gray-900' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
                                <span>Pengaturan Sistem</span>
                            </a>
                        </div>
                    </div>

                    <!-- Quick Period Status Card -->
                    <div class="rounded-[24px] bg-gradient-to-br from-[#27272A] to-[#111113] p-4 text-white">
                        <div class="flex items-center justify-between mb-2">
                            <span class="rounded-full bg-white/15 px-2.5 py-0.5 text-[10px] font-semibold">Periode Aktif</span>
                            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        </div>
                        <div class="text-[13px] font-semibold">Ganjil 2026/2027</div>
                        <div class="text-[11px] text-gray-400 mt-0.5">18 / 24 ruang diperiksa</div>
                    </div>
                </div>

                <!-- Bottom Account Actions -->
                <div class="rounded-[24px] bg-white p-2.5 shadow-[0_2px_10px_rgba(17,24,39,0.02)] border border-gray-900/5 flex flex-col gap-1">
                    <a href="{{ route('login') }}" class="flex items-center gap-3 rounded-full px-3.5 py-2 text-[13px] font-medium text-rose-600 hover:bg-rose-50 transition">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                        <span>Keluar / Login</span>
                    </a>
                </div>
            </aside>

            <main class="flex-1 min-w-0">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
