@if (auth()->check())
    <x-simas.app-shell title="Portal Pelaporan Kerusakan — SIMAS Sekolah" active-nav="perbaikan">
        @include('pages.publik.partials.pelaporan-content')
    </x-simas.app-shell>
@else
    <x-simas.public-shell title="Portal Pelaporan Kerusakan — SIMAS Sekolah" active-nav="pelaporan">
        @include('pages.publik.partials.pelaporan-content')
    </x-simas.public-shell>
@endif
