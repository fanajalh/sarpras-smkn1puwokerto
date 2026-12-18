@props([
    'userName' => auth()->user()->name ?? 'Pengguna E-Sarpras',
    'userEmail' => auth()->user()->email ?? '',
    'activeNav' => 'overview',
    'title' => 'E-Sarpras',
])

@php
    $authUser = auth()->user();
    $isWakaOrOperator = $authUser?->hasAnyRole(['waka_sarpras', 'operator_sarpras']) ?? false;
    $isTeknisiOnly = ($authUser?->hasRole('teknisi') ?? false) && ! $isWakaOrOperator;
    $isKepsekOnly = ($authUser?->hasRole('kepala_sekolah') ?? false) && ! $isWakaOrOperator;

    $homeRoute = match (true) {
        $isTeknisiOnly => route('teknisi.dashboard'),
        $isKepsekOnly => route('pimpinan.dashboard'),
        default => route('dashboard'),
    };

    $readAtRaw = session('notifications_read_at');
    $navCounts = \App\Http\Controllers\NotificationController::navbarCountsFor(
        $authUser,
        $readAtRaw ? \Illuminate\Support\Carbon::parse($readAtRaw) : null,
    );
    $unreadNotifCount = $navCounts['unread'];
    $incomingReportCount = $navCounts['incoming_reports'];
    $isLaporanMasukRoute = request()->routeIs('laporan-masuk.index') || ($activeNav === 'perbaikan' && request('status') === 'dilaporkan');

    $allNavItems = [
        'overview' => [
            'label' => $isTeknisiOnly ? 'Tugas Saya' : ($isKepsekOnly ? 'Ringkasan' : 'Beranda'),
            'route' => $homeRoute,
            'visible' => true,
        ],
        'lokasi' => ['label' => 'Ruangan', 'route' => route('lokasi.index'), 'visible' => $isWakaOrOperator],
        'denah' => ['label' => $isTeknisiOnly ? 'Denah Lokasi' : 'Denah', 'route' => route('denah.index'), 'visible' => true],
        'aset' => ['label' => 'Aset', 'route' => route('aset.index'), 'visible' => $isWakaOrOperator],
        'monitoring' => ['label' => 'Cek Kondisi', 'route' => route('monitoring.index'), 'visible' => $isWakaOrOperator || $isTeknisiOnly],
        'perbaikan' => [
            'label' => 'Tiket & Perbaikan',
            'route' => route('perbaikan.index'),
            'visible' => $isWakaOrOperator,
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
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"></noscript>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen w-full bg-[#F6F7F9] antialiased text-[#111827] font-sans">
    <div id="simasAppRoot" class="min-h-screen w-full px-4 py-4 md:px-7 md:py-5 {{ $isTeknisiOnly ? 'pb-24 md:pb-5' : '' }} flex flex-col">
        <!-- Top Floating Pill Header -->
        <header class="flex items-center justify-between gap-2 sm:gap-4 {{ $isTeknisiOnly ? 'mb-4 md:mb-6' : 'mb-6' }} print:hidden">
            <div class="flex items-center gap-2 min-w-0">
                <a href="{{ $homeRoute }}" class="flex items-center gap-2 pl-0.5 min-w-0">
                    <x-simas.logo size="w-8 h-8 sm:w-9 sm:h-9 shrink-0" />
                    <span class="text-[15.5px] sm:text-[18px] font-bold tracking-tight text-[#111827] whitespace-nowrap truncate">E-Sarpras</span>
                </a>
            </div>

            <nav class="hidden xl:flex items-center gap-0.5 rounded-full bg-white p-1.5 shadow-[0_2px_8px_rgba(0,0,0,0.03)] border border-gray-100" aria-label="Navigasi Utama">
                @foreach ($navItems as $key => $item)
                    <a href="{{ $item['route'] }}" class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-2 text-[12.5px] font-medium whitespace-nowrap transition {{ $activeNav === $key ? 'bg-[#1A1A1A] text-white px-4' : 'text-gray-500 hover:text-gray-900' }}">
                        <span>{{ $item['label'] }}</span>
                        @if ($key === 'perbaikan' && $incomingReportCount > 0)
                            <span class="rounded-full bg-[#F05A28] px-1.5 py-0.5 text-[10px] font-semibold text-white leading-none">{{ $incomingReportCount }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                <div class="flex items-center gap-0.5 sm:gap-1 rounded-full bg-white p-1 sm:p-1.5 shadow-[0_2px_8px_rgba(0,0,0,0.03)] border border-gray-100">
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

                <a href="{{ route('profil') }}" class="flex items-center gap-2.5 rounded-full bg-white p-1 sm:py-1.5 sm:pl-1.5 sm:pr-3.5 shadow-[0_2px_8px_rgba(0,0,0,0.03)] border border-gray-100 hover:bg-gray-50 transition">
                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-[#1A1A1A] text-xs font-semibold text-white">
                        {{ strtoupper(substr($userName, 0, 2)) }}
                    </div>
                    <div class="hidden sm:block text-left leading-tight">
                        <div class="text-[12.5px] font-semibold text-gray-900">{{ $userName }}</div>
                        <div class="text-[10.5px] text-gray-400">{{ $userEmail }}</div>
                    </div>
                    <svg class="hidden sm:block w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg>
                </a>

                <form action="{{ route('logout') }}" method="POST" class="md:hidden">
                    @csrf
                    <button type="submit" title="Keluar" aria-label="Keluar" class="flex h-10 w-10 items-center justify-center rounded-full bg-white text-rose-600 shadow-[0_2px_8px_rgba(0,0,0,0.03)] border border-gray-100 hover:bg-rose-50 transition">
                        <x-simas.icon name="logout" class="w-4 h-4" />
                    </button>
                </form>
            </div>
        </header>

        <!-- Mobile / Tablet Quick Nav (untuk teknisi di HP diganti Bottom Nav ala APK) -->
        <nav class="{{ $isTeknisiOnly ? 'hidden md:flex' : 'flex' }} xl:hidden items-center gap-1.5 overflow-x-auto pb-3 mb-2 print:hidden">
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
                            <span class="sidebar-label text-[11px] font-bold uppercase tracking-[0.02em] text-gray-500">Menu Utama</span>
                            <button id="sidebarToggleBtn" type="button" class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#F3F4F6] text-gray-600 hover:bg-gray-200 hover:text-gray-900 transition" title="Perkecil / Perbesar Menu">
                                <svg id="sidebarToggleIcon" class="w-4 h-4 shrink-0 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></svg>
                            </button>
                        </div>

                        <!-- Main Navigation Items (Collapsible Dropdown Groups by Function) -->
                        <nav class="flex flex-col gap-0.5" aria-label="Menu Samping">
                            @php
                                $isScanRoute = request()->routeIs('scan');
                                $isNotifRoute = request()->routeIs('notifikasi.*');
                            @endphp

                            <div>
                                <button type="button" data-sidebar-group="utama" class="sidebar-group-toggle sidebar-label flex w-full items-center justify-between px-3 pt-1 pb-1.5 text-[10.5px] font-bold uppercase tracking-[0.02em] text-gray-500 hover:text-gray-800 transition">
                                    <span>Utama</span>
                                    <x-simas.icon name="chevron-down" class="sidebar-group-chevron w-3.5 h-3.5 transition-transform duration-150" />
                                </button>
                                <div class="sidebar-group-items flex flex-col gap-0.5" data-sidebar-group-panel="utama">
                                    <a href="{{ $homeRoute }}" class="sidebar-item flex items-center h-9 px-3 rounded-xl text-[13px] font-medium transition {{ $activeNav === 'overview' && ! $isScanRoute && ! $isNotifRoute ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F3F4F6] hover:text-gray-900' }}" title="{{ $isTeknisiOnly ? 'Tugas Saya' : ($isKepsekOnly ? 'Ringkasan' : 'Beranda') }}">
                                        <x-simas.icon name="dashboard" />
                                        <span class="sidebar-label ml-3 whitespace-nowrap">{{ $isTeknisiOnly ? 'Tugas Saya' : ($isKepsekOnly ? 'Ringkasan' : 'Beranda') }}</span>
                                    </a>

                                    <a href="{{ route('notifikasi.index') }}" class="sidebar-item flex items-center justify-between h-9 px-3 rounded-xl text-[13px] font-medium transition {{ $isNotifRoute ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F3F4F6] hover:text-gray-900' }}" title="Notifikasi">
                                        <span class="flex items-center">
                                            <x-simas.icon name="bell" />
                                            <span class="sidebar-label ml-3 whitespace-nowrap">Notifikasi</span>
                                        </span>
                                        @if ($unreadNotifCount > 0)
                                            <span class="sidebar-label rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $isNotifRoute ? 'bg-[#F05A28] text-white' : 'bg-rose-50 text-rose-600' }}">{{ $unreadNotifCount }}</span>
                                        @endif
                                    </a>
                                </div>
                            </div>

                            <div class="my-1 border-t border-gray-100"></div>
                            <div>
                                <button type="button" data-sidebar-group="inventaris" class="sidebar-group-toggle sidebar-label flex w-full items-center justify-between px-3 pt-1 pb-1.5 text-[10.5px] font-bold uppercase tracking-[0.02em] text-gray-500 hover:text-gray-800 transition">
                                    <span>Inventaris &amp; Lokasi</span>
                                    <x-simas.icon name="chevron-down" class="sidebar-group-chevron w-3.5 h-3.5 transition-transform duration-150" />
                                </button>
                                <div class="sidebar-group-items flex flex-col gap-0.5" data-sidebar-group-panel="inventaris">
                                    @if ($isWakaOrOperator)
                                        <a href="{{ route('lokasi.index') }}" class="sidebar-item flex items-center h-9 px-3 rounded-xl text-[13px] font-medium transition {{ $activeNav === 'lokasi' ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F3F4F6] hover:text-gray-900' }}" title="Ruangan">
                                            <x-simas.icon name="layers" />
                                            <span class="sidebar-label ml-3 whitespace-nowrap">Ruangan</span>
                                        </a>
                                    @endif

                                    <a href="{{ route('denah.index') }}" class="sidebar-item flex items-center h-9 px-3 rounded-xl text-[13px] font-medium transition {{ $activeNav === 'denah' ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F3F4F6] hover:text-gray-900' }}" title="{{ $isTeknisiOnly ? 'Denah Lokasi' : 'Denah' }}">
                                        <x-simas.icon name="map" />
                                        <span class="sidebar-label ml-3 whitespace-nowrap">{{ $isTeknisiOnly ? 'Denah Lokasi' : 'Denah' }}</span>
                                    </a>

                                    @if ($isWakaOrOperator)
                                        <a href="{{ route('aset.index') }}" class="sidebar-item flex items-center h-9 px-3 rounded-xl text-[13px] font-medium transition {{ $activeNav === 'aset' && ! $isScanRoute ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F3F4F6] hover:text-gray-900' }}" title="Aset">
                                            <x-simas.icon name="qr-grid" />
                                            <span class="sidebar-label ml-3 whitespace-nowrap">Aset</span>
                                        </a>
                                    @endif

                                    @if ($isWakaOrOperator || $isTeknisiOnly)
                                        <a href="{{ route('monitoring.index') }}" class="sidebar-item flex items-center h-9 px-3 rounded-xl text-[13px] font-medium transition {{ $activeNav === 'monitoring' ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F3F4F6] hover:text-gray-900' }}" title="Cek Kondisi">
                                            <x-simas.icon name="calendar" />
                                            <span class="sidebar-label ml-3 whitespace-nowrap">Cek Kondisi</span>
                                        </a>
                                    @endif
                                </div>
                            </div>

                            @if ($isWakaOrOperator)
                                <div class="my-1 border-t border-gray-100"></div>
                                <div>
                                    <button type="button" data-sidebar-group="aduan" class="sidebar-group-toggle sidebar-label flex w-full items-center justify-between px-3 pt-1 pb-1.5 text-[10.5px] font-bold uppercase tracking-[0.02em] text-gray-500 hover:text-gray-800 transition">
                                        <span>Aduan &amp; Perbaikan</span>
                                        <x-simas.icon name="chevron-down" class="sidebar-group-chevron w-3.5 h-3.5 transition-transform duration-150" />
                                    </button>
                                    <div class="sidebar-group-items flex flex-col gap-0.5" data-sidebar-group-panel="aduan">
                                        <a href="{{ route('perbaikan.index') }}" class="sidebar-item flex items-center justify-between h-9 px-3 rounded-xl text-[13px] font-medium transition {{ $activeNav === 'perbaikan' ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F3F4F6] hover:text-gray-900' }}" title="Tiket & Perbaikan">
                                            <span class="flex items-center">
                                                <x-simas.icon name="wrench" />
                                                <span class="sidebar-label ml-3 whitespace-nowrap">Tiket &amp; Perbaikan</span>
                                            </span>
                                            @if ($incomingReportCount > 0)
                                                <span class="sidebar-label rounded-full bg-[#F05A28] px-1.5 py-0.5 text-[10px] font-semibold text-white leading-none">{{ $incomingReportCount }}</span>
                                            @endif
                                        </a>
                                    </div>
                                </div>
                            @endif

                            @if ($isWakaOrOperator || $isKepsekOnly)
                                <div class="my-1 border-t border-gray-100"></div>
                                <div>
                                    <button type="button" data-sidebar-group="keuangan" class="sidebar-group-toggle sidebar-label flex w-full items-center justify-between px-3 pt-1 pb-1.5 text-[10.5px] font-bold uppercase tracking-[0.02em] text-gray-500 hover:text-gray-800 transition">
                                        <span>Anggaran &amp; Rekap</span>
                                        <x-simas.icon name="chevron-down" class="sidebar-group-chevron w-3.5 h-3.5 transition-transform duration-150" />
                                    </button>
                                    <div class="sidebar-group-items flex flex-col gap-0.5" data-sidebar-group-panel="keuangan">
                                        <a href="{{ route('anggaran.index') }}" class="sidebar-item flex items-center h-9 px-3 rounded-xl text-[13px] font-medium transition {{ $activeNav === 'anggaran' ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F3F4F6] hover:text-gray-900' }}" title="Anggaran">
                                            <x-simas.icon name="dollar" />
                                            <span class="sidebar-label ml-3 whitespace-nowrap">{{ $isKepsekOnly ? 'ACC Anggaran' : 'Anggaran' }}</span>
                                        </a>
                                        <a href="{{ route('laporan.index') }}" class="sidebar-item flex items-center h-9 px-3 rounded-xl text-[13px] font-medium transition {{ $activeNav === 'laporan' ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F3F4F6] hover:text-gray-900' }}" title="Laporan">
                                            <x-simas.icon name="file-text" />
                                            <span class="sidebar-label ml-3 whitespace-nowrap">Laporan</span>
                                        </a>
                                    </div>
                                </div>
                            @endif

                            <div class="my-1 border-t border-gray-100"></div>
                            <div>
                                <button type="button" data-sidebar-group="sistem" class="sidebar-group-toggle sidebar-label flex w-full items-center justify-between px-3 pt-1 pb-1.5 text-[10.5px] font-bold uppercase tracking-[0.02em] text-gray-500 hover:text-gray-800 transition">
                                    <span>Alat &amp; Sistem</span>
                                    <x-simas.icon name="chevron-down" class="sidebar-group-chevron w-3.5 h-3.5 transition-transform duration-150" />
                                </button>
                                <div class="sidebar-group-items flex flex-col gap-0.5" data-sidebar-group-panel="sistem">
                                    <a href="{{ route('scan') }}" class="sidebar-item flex items-center h-9 px-3 rounded-xl text-[13px] font-medium transition {{ $isScanRoute ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F3F4F6] hover:text-gray-900' }}" title="Scan QR">
                                        <x-simas.icon name="scan" />
                                        <span class="sidebar-label ml-3 whitespace-nowrap">Scan QR</span>
                                    </a>

                                    @if ($authUser?->hasRole('waka_sarpras'))
                                        <a href="{{ route('pengaturan.index') }}" class="sidebar-item flex items-center h-9 px-3 rounded-xl text-[13px] font-medium transition {{ $activeNav === 'pengaturan' ? 'bg-[#1A1A1A] text-white shadow-sm' : 'text-gray-600 hover:bg-[#F3F4F6] hover:text-gray-900' }}" title="Pengaturan">
                                            <x-simas.icon name="settings" />
                                            <span class="sidebar-label ml-3 whitespace-nowrap">Pengaturan</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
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

        @if ($isTeknisiOnly)
            @php
                $teknisiBottomNav = [
                    'overview' => ['label' => 'Tugas', 'route' => route('teknisi.dashboard'), 'icon' => 'dashboard'],
                    'denah' => ['label' => 'Denah', 'route' => route('denah.index'), 'icon' => 'map'],
                    'monitoring' => ['label' => 'Kondisi', 'route' => route('monitoring.index'), 'icon' => 'calendar'],
                    'scan' => ['label' => 'Scan QR', 'route' => route('scan'), 'icon' => 'scan'],
                ];
            @endphp
            <nav class="fixed inset-x-4 bottom-[calc(0.85rem+env(safe-area-inset-bottom))] z-40 md:hidden print:hidden" aria-label="Navigasi Bawah Teknisi">
                <div class="mx-auto max-w-sm rounded-full bg-white/95 backdrop-blur-md border border-gray-200/80 shadow-[0_12px_32px_rgba(15,23,42,0.12)] px-2.5 py-2 flex items-center justify-between gap-1">
                    @foreach ($teknisiBottomNav as $navKey => $navItem)
                        @php
                            $isBottomActive = $navKey === 'scan'
                                ? request()->routeIs('scan')
                                : ($activeNav === $navKey && ! request()->routeIs('scan') && ! request()->routeIs('notifikasi.*'));
                        @endphp
                        <a href="{{ $navItem['route'] }}" aria-label="{{ $navItem['label'] }}" class="inline-flex items-center justify-center rounded-full transition-all duration-200 active:scale-95 {{ $isBottomActive ? 'bg-[#1A1A1A] text-white px-4 py-2.5 gap-2 font-semibold shadow-sm' : 'text-gray-700 hover:text-[#111827] px-3.5 py-2.5' }}">
                            <x-simas.icon :name="$navItem['icon']" class="w-5 h-5 shrink-0" />
                            @if ($isBottomActive)
                                <span class="text-[12.5px] leading-none whitespace-nowrap">{{ $navItem['label'] }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </nav>
        @endif
    </div>

    <script data-simas-shell-script="1">
        (function () {
            const initSidebar = () => {
            const sidebar = document.getElementById('simasSidebar');
            const toggleBtn = document.getElementById('sidebarToggleBtn');
            const toggleIcon = document.getElementById('sidebarToggleIcon');
            if (!sidebar || !toggleBtn || sidebar.dataset.bound === '1') return;
            sidebar.dataset.bound = '1';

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

                sidebar.querySelectorAll('[data-sidebar-group-panel]').forEach(panel => {
                    if (collapsed) {
                        panel.classList.remove('hidden');
                    } else {
                        syncGroupVisual(panel.dataset.sidebarGroupPanel);
                    }
                });

                toggleBtn.parentElement.classList.toggle('justify-center', collapsed);
                toggleBtn.parentElement.classList.toggle('justify-between', !collapsed);
                toggleIcon.style.transform = collapsed ? 'rotate(180deg)' : 'rotate(0deg)';
            };

            const STORAGE_KEY = 'simas_sidebar_groups_collapsed';
            let collapsedGroups = {};
            try {
                collapsedGroups = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}') || {};
            } catch (e) {
                collapsedGroups = {};
            }

            const syncGroupVisual = (groupKey) => {
                const toggle = sidebar.querySelector(`[data-sidebar-group="${groupKey}"]`);
                const panel = sidebar.querySelector(`[data-sidebar-group-panel="${groupKey}"]`);
                if (!toggle || !panel) return;

                const isHidden = Boolean(collapsedGroups[groupKey]);
                panel.classList.toggle('hidden', isHidden);
                const chevron = toggle.querySelector('.sidebar-group-chevron');
                if (chevron) {
                    chevron.style.transform = isHidden ? 'rotate(-90deg)' : 'rotate(0deg)';
                }
            };

            sidebar.querySelectorAll('[data-sidebar-group-panel]').forEach(panel => {
                const key = panel.dataset.sidebarGroupPanel;
                if (panel.querySelector('a.text-white')) {
                    delete collapsedGroups[key];
                }
                syncGroupVisual(key);
            });

            sidebar.querySelectorAll('[data-sidebar-group]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const key = btn.dataset.sidebarGroup;
                    collapsedGroups[key] = !collapsedGroups[key];
                    localStorage.setItem(STORAGE_KEY, JSON.stringify(collapsedGroups));
                    syncGroupVisual(key);
                });
            });

            let isCollapsed = localStorage.getItem('simas_sidebar_collapsed') === '1';
            applyState(isCollapsed);

            toggleBtn.addEventListener('click', () => {
                isCollapsed = !isCollapsed;
                localStorage.setItem('simas_sidebar_collapsed', isCollapsed ? '1' : '0');
                applyState(isCollapsed);
            });
            };
            initSidebar();
            document.addEventListener('simas:spa-loaded', initSidebar);
        })();

        // Global Modal Controller
        (function () {
            if (window.__simasModalControllerReady) return;
            window.__simasModalControllerReady = true;
            let pendingConfirmForm = null;

            const hoistModals = () => {
                document.querySelectorAll('.simas-modal').forEach(m => {
                    if (m.parentElement !== document.body) {
                        document.body.appendChild(m);
                    }
                });
            };
            hoistModals();
            document.addEventListener('simas:spa-loaded', hoistModals);

            const openModal = (id) => {
                const el = document.getElementById(id);
                if (!el) return;
                if (el.parentElement !== document.body) {
                    document.body.appendChild(el);
                }
                el.classList.remove('hidden');
                el.classList.add('flex');
                const body = el.querySelector('.simas-modal-body');
                if (body) body.scrollTop = 0;
                document.body.classList.add('overflow-hidden');
            };

            const closeAll = () => {
                document.querySelectorAll('.simas-modal').forEach(m => {
                    m.classList.add('hidden');
                    m.classList.remove('flex');
                });
                document.body.classList.remove('overflow-hidden');
                pendingConfirmForm = null;
            };

            document.addEventListener('submit', (e) => {
                const form = e.target.closest('form[data-confirm]');
                if (!form || form.dataset.confirmed === '1') return;
                e.preventDefault();
                pendingConfirmForm = form;
                const titleEl = document.getElementById('simasConfirmModal-title');
                const msgEl = document.getElementById('simasConfirmMessage');
                const okEl = document.getElementById('simasConfirmOk');
                if (titleEl) titleEl.textContent = form.dataset.confirmTitle || 'Konfirmasi Hapus';
                if (msgEl) msgEl.textContent = form.dataset.confirm || 'Yakin ingin melanjutkan tindakan ini?';
                if (okEl) okEl.textContent = form.dataset.confirmOk || 'Ya, Hapus';
                openModal('simasConfirmModal');
            });

            window.simasModal = {
                open: openModal,
                closeAll: closeAll,
            };

            document.addEventListener('click', (e) => {
                if (e.target.closest('#simasConfirmOk')) {
                    if (!pendingConfirmForm) return;
                    const formToSubmit = pendingConfirmForm;
                    formToSubmit.dataset.confirmed = '1';
                    closeAll();
                    const triggerSubmitBtn = formToSubmit.querySelector('button[type="submit"], input[type="submit"]');
                    if (typeof formToSubmit.requestSubmit === 'function') {
                        try {
                            formToSubmit.requestSubmit(triggerSubmitBtn || undefined);
                        } catch {
                            formToSubmit.requestSubmit();
                        }
                    } else {
                        formToSubmit.submit();
                    }
                    return;
                }
                const lbTrigger = e.target.closest('[data-lightbox-src]');
                if (lbTrigger) {
                    e.preventDefault();
                    const lbImg = document.getElementById('simasLightboxImg');
                    const lbCap = document.getElementById('simasLightboxCaption');
                    if (lbImg) lbImg.src = lbTrigger.getAttribute('data-lightbox-src');
                    if (lbCap) lbCap.textContent = lbTrigger.getAttribute('data-lightbox-caption') || '';
                    openModal('simasImageLightbox');
                    return;
                }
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

    <x-simas.modal id="simasConfirmModal" title="Konfirmasi Hapus" maxWidth="max-w-md">
        <div class="flex flex-col gap-4">
            <p id="simasConfirmMessage" class="text-[13.5px] text-gray-600 leading-relaxed"></p>
            <div class="flex justify-end gap-2 pt-1">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="button" id="simasConfirmOk" class="rounded-full bg-rose-600 px-5 py-2 text-[12.5px] font-medium text-white hover:bg-rose-700 transition">Ya, Hapus</button>
            </div>
        </div>
    </x-simas.modal>
    <x-simas.modal id="simasImageLightbox" title="Pratinjau Foto" maxWidth="max-w-3xl">
        <div class="flex flex-col items-center gap-3">
            <img id="simasLightboxImg" src="" alt="Pratinjau Foto" class="max-h-[72vh] w-auto rounded-2xl object-contain bg-[#F8F9FB] border border-gray-100" />
            <p id="simasLightboxCaption" class="text-[12px] text-gray-500 text-center empty:hidden"></p>
        </div>
    </x-simas.modal>
</body>
</html>
