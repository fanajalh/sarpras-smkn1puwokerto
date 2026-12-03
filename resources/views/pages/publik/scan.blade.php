@if (auth()->check())
    <x-simas.app-shell title="Scan QR Aset & Ruangan — E-Sarpras" active-nav="aset">
        @include('pages.publik.partials.scan-content')
    </x-simas.app-shell>
@else
    <x-simas.public-shell title="Scan QR Aset & Ruangan — E-Sarpras" active-nav="scan">
        @include('pages.publik.partials.scan-content')
    </x-simas.public-shell>
@endif
