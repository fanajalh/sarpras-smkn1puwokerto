<x-simas.app-shell title="Audit Log Aktivitas | E-Sarpras" active-nav="pengaturan">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <a href="{{ route('pengaturan.index') }}" class="inline-flex items-center gap-1.5 text-[12px] font-medium text-gray-500 hover:text-gray-900">
                <x-simas.icon name="arrow-left" class="w-3.5 h-3.5" />
                <span>Kembali ke Pengaturan</span>
            </a>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight mt-1">Audit Log Aktivitas</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Rekam jejak seluruh aktivitas pengguna dari semua role secara realtime (WIB).</p>
        </div>
        <div class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-4 py-2 text-[12px] font-semibold text-emerald-800 tabular-nums">
            <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
            <span id="realtimeAuditClock">{{ now()->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i:s') }} WIB</span>
        </div>
    </div>

    <section class="card-soft p-5">
        <form method="GET" action="{{ route('audit-log') }}" class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div class="flex flex-wrap items-center gap-2">
                <select name="module" onchange="this.form.submit()" class="simas-select rounded-full px-4 py-1.5 text-[12px] font-medium">
                    <option value="">Semua Modul</option>
                    @foreach ($modules as $mod)
                        <option value="{{ $mod }}" @selected($module === $mod)>{{ $mod }}</option>
                    @endforeach
                </select>
                <select name="role" onchange="this.form.submit()" class="simas-select rounded-full px-4 py-1.5 text-[12px] font-medium">
                    <option value="">Semua Role</option>
                    <option value="waka_sarpras" @selected(($role ?? '') === 'waka_sarpras')>Waka Sarpras</option>
                    <option value="operator_sarpras" @selected(($role ?? '') === 'operator_sarpras')>Operator Sarpras</option>
                    <option value="teknisi" @selected(($role ?? '') === 'teknisi')>Teknisi</option>
                    <option value="kepala_sekolah" @selected(($role ?? '') === 'kepala_sekolah')>Kepala Sekolah</option>
                    <option value="sistem" @selected(($role ?? '') === 'sistem')>Sistem / Publik</option>
                </select>
                <input type="date" name="date" value="{{ $date }}" onchange="this.form.submit()" class="rounded-full border border-gray-200 bg-[#F8F9FB] px-3.5 py-1.5 text-[12px] text-gray-700 focus:outline-none" />
            </div>
            <div class="flex items-center gap-2">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama user atau aktivitas..." class="rounded-full border border-gray-200 bg-[#F8F9FB] px-4 py-1.5 text-[12px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:border-gray-400 w-64" />
                <button type="submit" class="rounded-full border border-gray-200 bg-white px-3.5 py-1.5 text-[12px] font-medium text-gray-700 hover:bg-gray-50">Cari</button>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8F9FB] text-[11.5px] font-medium text-gray-500">
                        <th class="py-3 pl-4 pr-3 rounded-l-xl">Waktu</th>
                        <th class="py-3 px-3">Pengguna</th>
                        <th class="py-3 px-3">Modul</th>
                        <th class="py-3 px-3">Aktivitas</th>
                        <th class="py-3 pr-4 rounded-r-xl text-right">Subjek</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-[12.5px]">
                    @forelse ($logs as $l)
                        @php
                            $causerName = $l->causer?->name ?? 'Sistem / Publik';
                            $causerRole = $l->causer instanceof \App\Models\User ? $l->causer->primaryRoleLabel() : 'Sistem / Publik';
                            $isGenericEvent = in_array(strtolower((string) $l->description), ['created', 'updated', 'deleted', 'restored'], true);
                            $activityText = $isGenericEvent && $l->subject_type
                                ? match (strtolower((string) $l->description)) {
                                    'created' => 'Menambahkan '.class_basename((string) $l->subject_type).' #'.$l->subject_id,
                                    'updated' => 'Memperbarui '.class_basename((string) $l->subject_type).' #'.$l->subject_id,
                                    'deleted' => 'Menghapus '.class_basename((string) $l->subject_type).' #'.$l->subject_id,
                                    default => ucfirst((string) $l->description).' '.class_basename((string) $l->subject_type).' #'.$l->subject_id,
                                }
                                : (string) $l->description;
                            $subjectLabel = $l->subject_type
                                ? class_basename((string) $l->subject_type).' #'.$l->subject_id
                                : ($l->event ?? '-');
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="py-3.5 pl-4 pr-3 text-gray-500 tabular-nums whitespace-nowrap">{{ $l->created_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i:s') }} WIB</td>
                            <td class="py-3.5 px-3">
                                <div class="font-semibold text-gray-900">{{ $causerName }}</div>
                                <div class="text-[11px] text-gray-400">{{ $causerRole }}</div>
                            </td>
                            <td class="py-3.5 px-3"><span class="rounded-full bg-[#F3F4F6] px-2.5 py-0.5 text-[11px] font-medium text-gray-700">{{ $l->log_name }}</span></td>
                            <td class="py-3.5 px-3 text-gray-700">{{ $activityText }}</td>
                            <td class="py-3.5 pr-4 text-right text-gray-400 tabular-nums whitespace-nowrap">{{ $subjectLabel }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-400">Belum ada catatan aktivitas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($logs->hasPages())
            <div class="mt-4">{{ $logs->links() }}</div>
        @endif
    </section>

    <script>
        (function () {
            const clockEl = document.getElementById('realtimeAuditClock');
            if (!clockEl) return;

            const fmt = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                day: '2-digit',
                month: 'short',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false,
            });

            const updateClock = () => {
                clockEl.textContent = fmt.format(new Date()).replace(/\./g, ':') + ' WIB';
            };
            updateClock();
            if (window.__simasAuditClockTimer) {
                clearInterval(window.__simasAuditClockTimer);
            }
            window.__simasAuditClockTimer = setInterval(updateClock, 1000);
        })();
    </script>
</x-simas.app-shell>
