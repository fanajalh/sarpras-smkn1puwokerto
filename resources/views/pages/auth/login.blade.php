<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | E-Sarpras</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"></noscript>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen w-full bg-[#F6F7F9] flex items-center justify-center p-4 antialiased font-sans text-[#111827]">
    <div class="w-full max-w-[440px] card-soft p-7 md:p-8">
        <div class="flex items-center gap-2.5 mb-6">
            <x-simas.logo size="w-10 h-10" />
            <div>
                <div class="text-[18px] font-bold tracking-tight leading-none">E-SARPRAS</div>
                <div class="text-[11.5px] text-gray-400 mt-1">SMK Negeri 1 Purwokerto</div>
            </div>
        </div>

        <h1 class="text-[24px] font-semibold tracking-tight text-[#111827]">Selamat datang kembali</h1>
        <p class="text-[13px] text-gray-500 mt-1 mb-5">Masuk menggunakan akun Sarpras, Teknisi, atau Pimpinan.</p>

        @if (session('success'))
            <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-[12.5px] text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-[12.5px] text-rose-800">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.attempt') }}" method="POST" class="flex flex-col gap-4">
            @csrf
            <div>
                <label class="block text-[12px] font-medium text-gray-700 mb-1.5">Email / NIP</label>
                <input type="text" name="identity" value="{{ old('identity') }}" placeholder="nama@smk.sch.id atau NIP" autocomplete="username" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-4 py-2.5 text-[13px] text-gray-900 focus:outline-none focus:border-[#1A1A1A]" required />
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-700 mb-1.5">Kata Sandi</label>
                <div class="relative">
                    <input id="loginPasswordInput" type="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] pl-4 pr-11 py-2.5 text-[13px] text-gray-900 focus:outline-none focus:border-[#1A1A1A]" required />
                    <button type="button" id="toggleLoginPassword" aria-label="Tampilkan atau sembunyikan kata sandi" class="absolute right-2.5 top-1/2 -translate-y-1/2 flex h-8 w-8 items-center justify-center rounded-lg text-gray-400 hover:text-gray-700 transition">
                        <svg id="eyeOpenIcon" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg id="eyeClosedIcon" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg>
                    </button>
                </div>
            </div>
            <div class="flex items-center justify-between text-[12px]">
                <label class="flex items-center gap-2 text-gray-600 cursor-pointer">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember', false)) class="rounded border-gray-300 accent-[#1A1A1A]" />
                    <span>Ingat perangkat ini</span>
                </label>
            </div>
            <button type="submit" class="mt-2 w-full rounded-full bg-[#1A1A1A] py-3 text-[13.5px] font-semibold text-white hover:bg-black transition">
                Masuk ke Dashboard
            </button>
        </form>

        <div class="mt-5 pt-5 border-t border-gray-100 text-center text-[12px] text-gray-400">
            Lupa kata sandi atau butuh akun? Hubungi Waka Sarpras.
        </div>
    </div>
    <script>
        (function () {
            const input = document.getElementById('loginPasswordInput');
            const btn = document.getElementById('toggleLoginPassword');
            const eyeOpen = document.getElementById('eyeOpenIcon');
            const eyeClosed = document.getElementById('eyeClosedIcon');
            if (!input || !btn) return;
            btn.addEventListener('click', () => {
                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                eyeOpen?.classList.toggle('hidden', isHidden);
                eyeClosed?.classList.toggle('hidden', !isHidden);
            });
        })();
    </script>
</body>
</html>
