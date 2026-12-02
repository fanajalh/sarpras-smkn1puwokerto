<x-simas.app-shell title="Portal Pelaporan Kerusakan — SIMAS Sekolah" active-nav="perbaikan" user-name="Budi Santoso" user-email="budi.rpl@smk.sch.id">
    <div class="mb-5">
        <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Pelaporan Kerusakan Fasilitas</h1>
        <p class="text-[13.5px] text-gray-500 mt-1">Laporkan barang atau ruangan rusak secara langsung dan pantau status penanganannya.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <!-- Form Pelaporan Langsung -->
        <section class="lg:col-span-5 card-soft p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-[15px] font-semibold text-[#111827]">Kirim Laporan Baru</h2>
                <button type="button" class="rounded-full bg-[#F3F4F6] px-3 py-1 text-[11.5px] font-medium text-gray-700 hover:bg-gray-200">
                    Scan QR
                </button>
            </div>
            <form action="#" method="POST" enctype="multipart/form-data" class="flex flex-col gap-3.5">
                @csrf
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Ruangan / Lokasi</label>
                    <select class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[12.5px]">
                        <option>Lab RPL 1 — Gedung A</option>
                        <option>Lab TKJ 2 — Gedung A</option>
                        <option>Bengkel Pengelasan — Gedung B</option>
                        <option>Ruang Kelas XII RPL 2 — Gedung C</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Aset Spesifik (Opsional)</label>
                    <select class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[12.5px]">
                        <option>-- Pilih Barang atau Kosongkan jika Kerusakan Ruang --</option>
                        <option>AST-RPL-0042 — Proyektor Epson EB-X500</option>
                        <option>AST-RPL-0043 — PC Workstation Core i7</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Tingkat Urgensi</label>
                    <select class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[12.5px]">
                        <option>Rendah (Tidak mengganggu KBM)</option>
                        <option>Sedang (Perlu segera ditangani)</option>
                        <option>Tinggi (Mengganggu praktik/KBM)</option>
                        <option>Darurat (Berbahaya / Korsleting / Bocor parah)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Judul &amp; Deskripsi Kerusakan</label>
                    <input type="text" placeholder="Judul singkat masalah..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] mb-2 focus:outline-none focus:border-[#1A1A1A]" required />
                    <textarea rows="3" placeholder="Jelaskan kondisi kerusakan saat ini..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]"></textarea>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Foto Bukti Kerusakan</label>
                    <input type="file" multiple accept="image/*" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3 py-2 text-[12px] text-gray-600" />
                </div>
                <button type="submit" class="mt-1 w-full rounded-full bg-[#F05A28] py-2.5 text-[13px] font-semibold text-white hover:bg-[#DF4819] transition">
                    Kirim Laporan Kerusakan
                </button>
            </form>
        </section>

        <!-- Riwayat Laporan Saya -->
        <section class="lg:col-span-7 card-soft p-5">
            <h2 class="text-[15px] font-semibold text-[#111827] mb-4">Riwayat Laporan Saya</h2>
            <div class="flex flex-col gap-3">
                @foreach ([
                    ['code' => 'TKT_000076', 'title' => 'Proyektor Epson Lab RPL 1 Buram', 'date' => '17 Apr 2026', 'status' => 'Selesai', 'note' => 'Lensa dibersihkan & kabel HDMI diganti oleh CV Mitra Servis.', 'dot' => 'bg-emerald-500', 'text' => 'text-emerald-600'],
                    ['code' => 'TKT_000071', 'title' => 'Stop Kontak Meja 4 Mati', 'date' => '14 Apr 2026', 'status' => 'Dalam Perbaikan', 'note' => 'Sedang ditangani oleh Hendra (Teknisi Internal).', 'dot' => 'bg-amber-500', 'text' => 'text-amber-600'],
                    ['code' => 'TKT_000064', 'title' => 'Kunci Pintu Lab RPL 1 Macet', 'date' => '02 Apr 2026', 'status' => 'Diverifikasi', 'note' => 'Sudah diverifikasi Operator TU, menunggu jadwal teknisi.', 'dot' => 'bg-gray-500', 'text' => 'text-gray-700'],
                ] as $my)
                    <div class="rounded-2xl bg-[#F8F9FB] p-4 border border-gray-100">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                            <span class="text-[12px] font-semibold text-gray-500 tabular-nums">{{ $my['code'] }} • {{ $my['date'] }}</span>
                            <span class="inline-flex items-center gap-1.5 text-[12px] font-semibold {{ $my['text'] }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $my['dot'] }}"></span>{{ $my['status'] }}
                            </span>
                        </div>
                        <div class="text-[14px] font-semibold text-gray-900">{{ $my['title'] }}</div>
                        <p class="text-[12px] text-gray-600 mt-1">{{ $my['note'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</x-simas.app-shell>

