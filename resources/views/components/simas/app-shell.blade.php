@props([
    'userName' => auth()->user()->name ?? 'Pengguna SIMAS',
    'userEmail' => auth()->user()->email ?? '',
    'activeNav' => 'overview',
    'title' => 'SIMAS Sekolah',
])

@php
    $authUser = auth()->user();
    $isWakaOrOperator = $authUser?->hasAnyRole(['waka_sarpras', 'operator_sarpras']) ?? false;
    $isTeknisiOnly = ($authUser?->hasRole('teknisi') ?? false) && ! $isWakaOrOperator;
    $isKepsekOnly = ($authUser?->hasRole('kepala_sekolah') ?? false) && ! $isWakaOrOperator;
    $isPelaporOnly = ($authUser?->hasRole('pelapor') ?? false) && ! $isWakaOrOperator;

    $homeRoute = match (true) {
        $isTeknisiOnly => route('teknisi.dashboard'),
        $isKepsekOnly => route('pimpinan.dashboard'),
        $isPelaporOnly => route('pelaporan'),
        default => route('dashboard'),
    };

    $readAtRaw = session('notifications_read_at');
    $unreadNotifCount = \App\Http\Controllers\NotificationController::buildNotificationsFor(
        $authUser,
        $readAtRaw ? \Illuminate\Support\Carbon::parse($readAtRaw) : null,
    )->where('is_unread', true)->count();

    $allNavItems = [
        'overview' => [
            'label' => $isTeknisiOnly ? 'Tugas Saya' : ($isKepsekOnly ? 'Ringkasan' : 'Beranda'),
            'route' => $homeRoute,
            'visible' => true,
        ],
        'lokasi' => ['label' => 'Ruangan', 'route' => route('lokasi.index'), 'visible' => $isWakaOrOperator],
        'denah' => ['label' => $isTeknisiOnly ? 'Denah Lokasi' : 'Denah', 'route' => route('denah.index'), 'visible' => true],
        'aset' => ['label' => 'Aset', 'route' => route('aset.index'), 'visible' => $isWakaOrOperator],
        'monitoring' => ['label' => 'Cek Kondisi', 'route' => route('monitoring.index'), 'visible' => $isWakaOrOperator],
        'perbaikan' => [
            'label' => $isPelaporOnly ? 'Lapor Rusak' : 'Perbaikan',
            'route' => $isPelaporOnly ? route('pelaporan') : route('perbaikan.index'),
            'visible' => $isWakaOrOperator || $isPelaporOnly,
        ],
        'anggaran' => ['label' => $isKepsekOnly ? 'ACC Anggaran' : 'Anggaran', 'route' => route('anggaran.index'), 'visible' => $isWakaOrOperator || $isKepsekOnly],
        'laporan' => ['label' => 'Laporan', 'route' => route('laporan.index'), 'visible' => $isWakaOrOperator || $isKepsekOnly],
    ];

    $navItems = array_filter($allNavItems, fn ($item) => ! empty($item['visible']));
@endphp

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
<body class="min-h-screen w-full bg-[#F6F7F9] antialiased text-[#111827] font-sans">
    <div class="min-h-screen w-full px-4 py-4 md:px-7 md:py-5 flex flex-col">
        <!-- Top Floating Pill Header -->
        <header class="flex flex-wrap items-center justify-between gap-4 mb-6 print:hidden">
            <div class="flex items-center gap-3">
                <a href="{{ $homeRoute }}" class="flex items-center gap-2.5 pl-1">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#F05A28] text-white shadow-sm">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7M17 7H8M17 7V16"/></svg>
                    </span>
                    <span class="text-[18px] font-bold tracking-tight text-[#111827]">SIMAS</span>
                </a>
            </div>

            <nav class="hidden xl:flex items-center gap-1 rounded-full bg-white p-1.5 shadow-[0_2px_8px_rgba(0,0,0,0.03)] border border-gray-100" aria-label="Navigasi Utama">
                @foreach ($navItems as $key => $item)
                    <a href="{{ $item['route'] }}" class="rounded-full px-4 py-2 text-[13px] font-medium transition {{ $activeNav === $key ? 'bg-[#1A1A1A] text-white px-5' : 'text-gray-500 hover:text-gray-900' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-2.5">
                <div class="flex items-center gap-1 rounded-full bg-white p-1.5 shadow-[0_2px_8px_rgba(0,0,0,0.03)] border border-gray-100">
                    <a href="{{ route('scan') }}" class="flex h-8 w-8 items-center justify-center rounded-full text-gray-600 hover:bg-gray-100 transition" title="Scan QR Aset & Ruang">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/><rect width="10" height="10" x="7" y="7" rx="1"/></svg>
                    </a>
                    <a href="{{ route('notifikasi.index') }}" class="relative flex h-8 w-8 items-center justify-center rounded-full {{ request()->routeIs('notifikasi.*') ? 'bg-[#1A1A1A] text-white' : 'text-gray-600 hover:bg-gray-100' }} transition" title="Pusat Notifikasi">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                        @if ($unreadNotifCount > 0)
                            <span class="absolute top-1.5 right-2 h-1.5 w-1.5 rounded-full bg-[#F05A28]"></span>
                        @endif
                    </a>
                    @if ($authUser?->hasRole('waka_sarpras'))
                        <a href="{{ route('pengaturan.index') }}" class="flex h-8 w-8 items-center justify-center rounded-full text-gray-600 hover:bg-gray-100 transition" title="Pengaturan Sistem">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
                        </a>
                    @endif
                </div>

                <a href="{{ route('profil') }}" class="flex items-center gap-2.5 rounded-full bg-white py-1.5 pl-1.5 pr-3.5 shadow-[0_2px_8px_rgba(0,0,0,0.03)] border border-gray-100 hover:bg-gray-50 transition">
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
        <nav class="flex xl:hidden items-center gap-1.5 overflow-x-auto pb-3 mb-2 print:hidden">
            @foreach ($navItems as $key => $item)
                <a href="{{ $item['route'] }}" class="shrink-0 rounded-full px-4 py-1.5 text-[12.5px] font-medium {{ $activeNav === $key ? 'bg-[#1A1A1A] text-white' : 'bg-white text-gray-600 border border-gray-100' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
            <a href="{{ route('scan') }}" class="shrink-0 rounded-full px-4 py-1.5 text-[12.5px] font-medium bg-white text-gray-600 border border-gray-100">
                Scan QR
            </a>
        </nav>

        <div class="flex flex-1 gap-5">
            <!-- User-Friendly Collapsible Sidebar (Expanded by Default) -->
            <aside id="simasSidebar" class="hidden md:flex flex-col shrink-0 w-56 transition-all duration-200 print:hidden">
                <div class="sticky top-5 rounded-[22px] bg-white p-2.5 shadow-[0_2px_10px_rgba(15,23,42,0.03)] border border-gray-100 flex flex-col justify-between min-h-[calc(100vh-8.5rem)]">
                    <div>
                        <!-- Sidebar Header & Collapse Toggle -->
                        <div class="flex items-center justify-between px-2 pt-1 pb-2.5 mb-2 border-b border-gray-100">
                            <span class="sidebar-label text-[11px] font-semibold uppercase tracking-wider text-gray-400">Menu Utama</span>
                            <button id="sidebarToggleBtn" type="button" class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#F3F4F6] text-gray-600 hover:bg-gray-200 hover:text-gray-900 transition" title="Perkecil / Perbesar Menu">
                                <svg id="sidebarToggleIcon" class="w-4 h-4 shrink-0 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></svg>
                            </button>
                        </div>

                        <!-- Main Navigation Items -->
                        <nav class="flex flex-col gap-1" aria-label="Menu Samping">
                            @php
                                $isScanRoute = request()->routeIs('scan');
                                $isNotifRoute = request()->routeIs('notifikasi.*');
                            @endphp

                            <a href="{{ $homeRoute }}" class="sidebar-item flex items-center h-10 px-3 rounded-xl text-[13px] font-medium transition {{ $activeNav === 'overview' && ! $isScanRoute && ! $isNotifRoute ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F3F4F6] hover:text-gray-900' }}" title="{{ $isTeknisiOnly ? 'Tugas Saya' : ($isKepsekOnly ? 'Ringkasan' : 'Beranda') }}">
                                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><rect width="7" height="7" x="3" y="3" rx="1.5"/><rect width="7" height="7" x="14" y="3" rx="1.5"/><rect width="7" height="7" x="14" y="14" rx="1.5"/><rect width="7" height="7" x="3" y="14" rx="1.5"/></svg>
                                <span class="sidebar-label ml-3 whitespace-nowrap">{{ $isTeknisiOnly ? 'Tugas Saya' : ($isKepsekOnly ? 'Ringkasan' : 'Beranda') }}</span>
                            </a>

                            @if ($isWakaOrOperator)
                                <a href="{{ route('lokasi.index') }}" class="sidebar-item flex items-center h-10 px-3 rounded-xl text-[13px] font-medium transition {{ $activeNav === 'lokasi' ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F3F4F6] hover:text-gray-900' }}" title="Ruangan">
                                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path d="m12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83Z"/><path d="m22 17.65-9.17 4.16a2 2 0 0 1-1.66 0L2 17.65"/><path d="m22 12.65-9.17 4.16a2 2 0 0 1-1.66 0L2 12.65"/></svg>
                                    <span class="sidebar-label ml-3 whitespace-nowrap">Ruangan</span>
                                </a>
                            @endif

                            <a href="{{ route('denah.index') }}" class="sidebar-item flex items-center h-10 px-3 rounded-xl text-[13px] font-medium transition {{ $activeNav === 'denah' ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F3F4F6] hover:text-gray-900' }}" title="{{ $isTeknisiOnly ? 'Denah Lokasi' : 'Denah' }}">
                                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21"/><line x1="9" x2="9" y1="3" y2="18"/><line x1="15" x2="15" y1="6" y2="21"/></svg>
                                <span class="sidebar-label ml-3 whitespace-nowrap">{{ $isTeknisiOnly ? 'Denah Lokasi' : 'Denah' }}</span>
                            </a>

                            @if ($isWakaOrOperator)
                                <a href="{{ route('aset.index') }}" class="sidebar-item flex items-center h-10 px-3 rounded-xl text-[13px] font-medium transition {{ $activeNav === 'aset' && ! $isScanRoute ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F3F4F6] hover:text-gray-900' }}" title="Aset">
                                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M7 7h.01M17 7h.01M7 17h.01M17 17h.01"/></svg>
                                    <span class="sidebar-label ml-3 whitespace-nowrap">Aset</span>
                                </a>
                                <a href="{{ route('monitoring.index') }}" class="sidebar-item flex items-center h-10 px-3 rounded-xl text-[13px] font-medium transition {{ $activeNav === 'monitoring' ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F3F4F6] hover:text-gray-900' }}" title="Cek Kondisi">
                                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                                    <span class="sidebar-label ml-3 whitespace-nowrap">Cek Kondisi</span>
                                </a>
                            @endif

                            @if ($isWakaOrOperator || $isPelaporOnly)
                                <a href="{{ $isPelaporOnly ? route('pelaporan') : route('perbaikan.index') }}" class="sidebar-item flex items-center h-10 px-3 rounded-xl text-[13px] font-medium transition {{ $activeNav === 'perbaikan' ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F3F4F6] hover:text-gray-900' }}" title="{{ $isPelaporOnly ? 'Lapor Rusak' : 'Perbaikan' }}">
                                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76Z"/></svg>
                                    <span class="sidebar-label ml-3 whitespace-nowrap">{{ $isPelaporOnly ? 'Lapor Rusak' : 'Perbaikan' }}</span>
                                </a>
                            @endif

                            @if ($isWakaOrOperator || $isKepsekOnly)
                                <a href="{{ route('anggaran.index') }}" class="sidebar-item flex items-center h-10 px-3 rounded-xl text-[13px] font-medium transition {{ $activeNav === 'anggaran' ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F3F4F6] hover:text-gray-900' }}" title="Anggaran">
                                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                                    <span class="sidebar-label ml-3 whitespace-nowrap">{{ $isKepsekOnly ? 'ACC Anggaran' : 'Anggaran' }}</span>
                                </a>
                                <a href="{{ route('laporan.index') }}" class="sidebar-item flex items-center h-10 px-3 rounded-xl text-[13px] font-medium transition {{ $activeNav === 'laporan' ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F3F4F6] hover:text-gray-900' }}" title="Laporan">
                                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8M16 13H8M16 17H8"/></svg>
                                    <span class="sidebar-label ml-3 whitespace-nowrap">Laporan</span>
                                </a>
                            @endif

                            <a href="{{ route('notifikasi.index') }}" class="sidebar-item flex items-center justify-between h-10 px-3 rounded-xl text-[13px] font-medium transition {{ $isNotifRoute ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F3F4F6] hover:text-gray-900' }}" title="Notifikasi">
                                <span class="flex items-center">
                                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                                    <span class="sidebar-label ml-3 whitespace-nowrap">Notifikasi</span>
                                </span>
                                @if ($unreadNotifCount > 0)
                                    <span class="sidebar-label rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $isNotifRoute ? 'bg-[#F05A28] text-white' : 'bg-rose-50 text-rose-600' }}">{{ $unreadNotifCount }}</span>
                                @endif
                            </a>

                            <a href="{{ route('scan') }}" class="sidebar-item flex items-center h-10 px-3 rounded-xl text-[13px] font-medium transition {{ $isScanRoute ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F3F4F6] hover:text-gray-900' }}" title="Scan QR">
                                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/><rect width="10" height="10" x="7" y="7" rx="1"/></svg>
                                <span class="sidebar-label ml-3 whitespace-nowrap">Scan QR</span>
                            </a>

                            @if ($authUser?->hasRole('waka_sarpras'))
                                <a href="{{ route('pengaturan.index') }}" class="sidebar-item flex items-center h-10 px-3 rounded-xl text-[13px] font-medium transition {{ $activeNav === 'pengaturan' ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F3F4F6] hover:text-gray-900' }}" title="Pengaturan">
                                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
                                    <span class="sidebar-label ml-3 whitespace-nowrap">Pengaturan</span>
                                </a>
                            @endif
                        </nav>
                    </div>

                    <!-- Bottom Logout Section -->
                    <div class="pt-3 mt-4 border-t border-gray-100">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="sidebar-item flex items-center w-full h-10 px-3 rounded-xl text-[13px] font-medium text-gray-600 hover:text-rose-600 hover:bg-rose-50 transition" title="Keluar">
                                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                                <span class="sidebar-label ml-3 whitespace-nowrap">Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <main class="flex-1 min-w-0 simas-page-enter">
                @if (session('success'))
                    <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-[13px] font-medium text-emerald-800 print:hidden">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-[13px] font-medium text-rose-800 print:hidden">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-[12.5px] text-rose-800 print:hidden">
                        <div class="font-semibold mb-1">Periksa kembali input Anda:</div>
                        <ul class="list-disc pl-5 space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('simasSidebar');
            const toggleBtn = document.getElementById('sidebarToggleBtn');
            const toggleIcon = document.getElementById('sidebarToggleIcon');
            if (!sidebar || !toggleBtn) return;

            const applyState = (collapsed) => {
                sidebar.classList.toggle('w-[62px]', collapsed);
                sidebar.classList.toggle('w-56', !collapsed);

                sidebar.querySelectorAll('.sidebar-item').forEach(el => {
                    el.classList.toggle('justify-center', collapsed);
                    el.classList.toggle('px-0', collapsed);
                    el.classList.toggle('px-3', !collapsed);
                });

                sidebar.querySelectorAll('.sidebar-label').forEach(el => {
                    el.classList.toggle('hidden', collapsed);
                });

                toggleBtn.parentElement.classList.toggle('justify-center', collapsed);
                toggleBtn.parentElement.classList.toggle('justify-between', !collapsed);
                toggleIcon.style.transform = collapsed ? 'rotate(180deg)' : 'rotate(0deg)';
            };

            let isCollapsed = localStorage.getItem('simas_sidebar_collapsed') === '1';
            applyState(isCollapsed);

            toggleBtn.addEventListener('click', () => {
                isCollapsed = !isCollapsed;
                localStorage.setItem('simas_sidebar_collapsed', isCollapsed ? '1' : '0');
                applyState(isCollapsed);
            });
        })();

        // Global Modal Controller
        (function () {
            document.querySelectorAll('.simas-modal').forEach(m => {
                if (m.parentElement !== document.body) {
                    document.body.appendChild(m);
                }
            });

            const openModal = (id) => {
                const el = document.getElementById(id);
                if (!el) return;
                if (el.parentElement !== document.body) {
                    document.body.appendChild(el);
                }
                el.classList.remove('hidden');
                el.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            };

            const closeAll = () => {
                document.querySelectorAll('.simas-modal').forEach(m => {
                    m.classList.add('hidden');
                    m.classList.remove('flex');
                });
                document.body.classList.remove('overflow-hidden');
            };

            document.addEventListener('click', (e) => {
                const trigger = e.target.closest('[data-modal-open]');
                if (trigger) {
                    e.preventDefault();
                    openModal(trigger.getAttribute('data-modal-open'));
                    return;
                }
                if (e.target.closest('[data-modal-close]') || e.target.classList.contains('simas-modal')) {
                    closeAll();
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !document.querySelector('.simas-dropdown-menu')) {
                    closeAll();
                }
            });
        })();
    </script>
</body>
</html>
