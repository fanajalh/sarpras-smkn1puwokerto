<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — SIMAS Sekolah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen w-full bg-[#F6F7F9] flex items-center justify-center p-4 antialiased font-sans text-[#111827]">
    <div class="w-full max-w-[480px] card-soft p-7 md:p-8">
        <div class="flex items-center gap-2.5 mb-6">
            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#F05A28] text-white shadow-sm">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7M17 7H8M17 7V16"/></svg>
            </span>
            <div>
                <div class="text-[18px] font-bold tracking-tight leading-none">SIMAS SEKOLAH</div>
                <div class="text-[11.5px] text-gray-400 mt-1">SMK Negeri 1 Purwokerto</div>
            </div>
        </div>

        <h1 class="text-[24px] font-semibold tracking-tight text-[#111827]">Buat akun baru</h1>
        <p class="text-[13px] text-gray-500 mt-1 mb-5">Pendaftaran akun untuk Guru, Kajur, Wali Kelas, atau Staf Sarpras.</p>

        @if ($errors->any())
            <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-[12.5px] text-rose-800">
                <ul class="list-disc pl-4 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST" class="flex flex-col gap-3.5">
            @csrf
            <div>
                <label class="block text-[12px] font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Budi Santoso, S.Kom" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-4 py-2.5 text-[13px] text-gray-900 focus:outline-none focus:border-[#1A1A1A]" required />
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-700 mb-1">Email Sekolah</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@smk.sch.id" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-4 py-2.5 text-[13px] text-gray-900 focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-700 mb-1">Unit Kerja / Jurusan</label>
                    <select name="department_id" class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[13px]">
                        <option value="">-- Pilih Unit Kerja --</option>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->id }}" @selected(old('department_id') == $dept->id)>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-700 mb-1">Kata Sandi</label>
                    <input type="password" name="password" placeholder="Minimal 8 karakter" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-4 py-2.5 text-[13px] text-gray-900 focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-700 mb-1">Konfirmasi Sandi</label>
                    <input type="password" name="password_confirmation" placeholder="Ulangi kata sandi" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-4 py-2.5 text-[13px] text-gray-900 focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
            </div>
            <button type="submit" class="mt-2 w-full rounded-full bg-[#1A1A1A] py-3 text-[13.5px] font-semibold text-white hover:bg-black transition">
                Daftar Akun
            </button>
        </form>

        <div class="mt-5 pt-5 border-t border-gray-100 text-center text-[12.5px] text-gray-500">
            Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-[#111827] hover:underline">Masuk di sini</a>
        </div>
    </div>
</body>
</html>
