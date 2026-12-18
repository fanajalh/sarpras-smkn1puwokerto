<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Department;
use App\Models\MonitoringPeriod;
use App\Models\Setting;
use App\Models\User;
use App\Support\SimasLookup;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Activitylog\Models\Activity;

class SettingController extends Controller
{
    /** @var list<string> */
    private const VALID_ROLES = ['waka_sarpras', 'operator_sarpras', 'teknisi', 'kepala_sekolah'];

    public function index(Request $request): View
    {
        $rawRoleFilter = trim((string) $request->query('role', ''));
        $roleFilter = in_array($rawRoleFilter, self::VALID_ROLES, true) ? $rawRoleFilter : '';

        $settings = [
            'school_name' => Setting::getValue('school_name', 'SMK Negeri 1 Purwokerto'),
            'school_npsn' => Setting::getValue('school_npsn', '20301928'),
            'asset_code_prefix' => Setting::getValue('asset_code_prefix', 'AST-SMK1-'),
            'school_address' => Setting::getValue('school_address', 'Jl. Dr. Soeparno No. 29 Purwokerto'),
            'maintenance_budget_total' => Setting::getValue('maintenance_budget_total', '0'),
        ];

        $periods = MonitoringPeriod::query()->latest('start_date')->get();
        $departments = Department::query()
            ->where('is_active', true)
            ->withCount(['rooms', 'users', 'budgetProposals'])
            ->orderBy('name')
            ->get();
        $categories = Category::query()
            ->where('is_active', true)
            ->withCount('assets')
            ->orderBy('name')
            ->get();

        $usersQuery = User::query()->with(['roles', 'department'])->orderBy('name');
        if ($roleFilter !== '') {
            $usersQuery->role($roleFilter);
        }

        $users = $usersQuery->get();

        return view('pages.sistem.pengaturan', compact(
            'settings',
            'periods',
            'departments',
            'categories',
            'users',
            'roleFilter',
        ));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'school_name' => ['required', 'string', 'max:255'],
            'school_npsn' => ['required', 'string', 'max:30'],
            'asset_code_prefix' => ['required', 'string', 'max:30'],
            'maintenance_budget_total' => ['nullable', 'numeric', 'min:0'],
            'active_period_id' => ['nullable', 'exists:monitoring_periods,id'],
        ]);

        Setting::setValue('school_name', $validated['school_name'], 'school', 'string', 'Nama Sekolah');
        Setting::setValue('school_npsn', $validated['school_npsn'], 'school', 'string', 'NPSN');
        Setting::setValue('asset_code_prefix', $validated['asset_code_prefix'], 'asset', 'string', 'Prefix Kode Aset');
        if ($request->has('maintenance_budget_total')) {
            $budgetVal = max(0, (int) round((float) ($validated['maintenance_budget_total'] ?? 0)));
            Setting::setValue('maintenance_budget_total', (string) $budgetVal, 'budget', 'integer', 'Plafon Anggaran Pemeliharaan');
        }

        if (! empty($validated['active_period_id'])) {
            MonitoringPeriod::query()->where('status', 'aktif')->update(['status' => 'ditutup', 'closed_at' => now()]);
            MonitoringPeriod::query()->where('id', $validated['active_period_id'])->update(['status' => 'aktif', 'closed_at' => null]);
        }

        activity('Pengaturan')
            ->causedBy($request->user())
            ->event('updated')
            ->log(($request->user()?->name ?? 'Waka Sarpras').' memperbarui profil sekolah, kop laporan & periode aktif');

        return back()->with('success', 'Konfigurasi sekolah dan periode aktif berhasil disimpan.');
    }

    public function storePeriod(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('createPeriod', [
            'name' => ['required', 'string', 'max:150'],
            'period_type' => ['required', 'in:semester,triwulan,tahunan,khusus'],
            'academic_year' => ['nullable', 'string', 'max:20'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'activate_now' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama periode wajib diisi.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'end_date.required' => 'Tanggal selesai wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
        ]);

        $activateNow = $request->boolean('activate_now');

        if ($activateNow) {
            MonitoringPeriod::query()
                ->where('status', 'aktif')
                ->update([
                    'status' => 'ditutup',
                    'closed_at' => now(),
                    'closed_by' => $request->user()?->id,
                ]);
        }

        $period = MonitoringPeriod::query()->create([
            'name' => trim($validated['name']),
            'period_type' => $validated['period_type'],
            'academic_year' => ! empty($validated['academic_year']) ? trim($validated['academic_year']) : null,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'status' => $activateNow ? 'aktif' : 'draft',
            'created_by' => $request->user()?->id,
        ]);

        activity('Pengaturan')
            ->causedBy($request->user())
            ->performedOn($period)
            ->event('created')
            ->log(($request->user()?->name ?? 'Waka Sarpras').' menambahkan periode pemeriksaan "'.$period->name.'"'.($activateNow ? ' (diaktifkan)' : ''));

        return back()->with('success', 'Periode pemeriksaan "'.$period->name.'" berhasil ditambahkan.');
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('createUser', [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:waka_sarpras,operator_sarpras,teknisi,kepala_sekolah'],
            'password' => ['required', 'string', 'min:8', 'max:255'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'role.required' => 'Role sistem wajib dipilih.',
            'role.in' => 'Role sistem tidak valid.',
            'password.required' => 'Password wajib diisi minimal 8 karakter.',
            'password.min' => 'Password minimal harus diisi 8 karakter.',
        ]);

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'username' => Str::before($validated['email'], '@').'-'.Str::lower(Str::random(3)),
            'password' => $validated['password'],
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        $user->assignRole($validated['role']);
        SimasLookup::flush();

        activity('Pengaturan')
            ->causedBy($request->user())
            ->performedOn($user)
            ->event('user_created')
            ->log(($request->user()?->name ?? 'Waka Sarpras').' menambahkan akun '.$user->name.' ('.$user->email.') dengan role '.$validated['role']);

        return back()->with('success', 'Pengguna '.$user->name.' berhasil ditambahkan.');
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validateWithBag('editUser', [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', 'in:waka_sarpras,operator_sarpras,teknisi,kepala_sekolah'],
            'is_active' => ['required', 'boolean'],
            'password' => ['nullable', 'string', 'min:8', 'max:255'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan pengguna lain.',
            'role.required' => 'Role sistem wajib dipilih.',
            'role.in' => 'Role sistem tidak valid.',
            'password.min' => 'Password baru minimal harus diisi 8 karakter.',
        ]);

        if ($user->id === $request->user()?->id) {
            if (! (bool) $validated['is_active']) {
                return back()->withInput()->withErrors(['is_active' => 'Tidak dapat menonaktifkan akun yang sedang Anda gunakan.'], 'editUser');
            }
            if ($validated['role'] !== 'waka_sarpras') {
                return back()->withInput()->withErrors(['role' => 'Tidak dapat menurunkan role akun Waka Sarpras Anda sendiri.'], 'editUser');
            }
        }

        $oldRole = $user->getRoleNames()->first() ?? '-';
        $wasActive = (bool) $user->is_active;
        $newActive = (bool) $validated['is_active'];
        $passwordChanged = ! empty($validated['password']);

        $updates = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'is_active' => $newActive,
        ];

        if ($passwordChanged) {
            $updates['password'] = $validated['password'];
        }

        $user->update($updates);
        $user->syncRoles([$validated['role']]);

        if (! $newActive || $passwordChanged || $oldRole !== $validated['role']) {
            $user->forceFill(['remember_token' => Str::random(60)])->save();
        }

        if ((! $newActive || $passwordChanged) && $user->id !== $request->user()?->id) {
            $this->purgeUserSessions($user);
        }

        SimasLookup::flush();

        $changes = [];
        if ($oldRole !== $validated['role']) {
            $changes[] = "role {$oldRole} -> {$validated['role']}";
        }
        if ($wasActive !== $newActive) {
            $changes[] = $newActive ? 'diaktifkan' : 'dinonaktifkan';
        }
        if ($passwordChanged) {
            $changes[] = 'kata sandi direset';
        }

        activity('Pengaturan')
            ->causedBy($request->user())
            ->performedOn($user)
            ->event('user_updated')
            ->log(($request->user()?->name ?? 'Waka Sarpras').' memperbarui akun '.$user->name.(! empty($changes) ? ' ('.implode(', ', $changes).')' : ''));

        return back()->with('success', 'Data pengguna '.$user->name.' berhasil diperbarui.');
    }

    public function destroyUser(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()?->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->hasRole('waka_sarpras') && User::role('waka_sarpras')->where('is_active', true)->whereKeyNot($user->id)->doesntExist()) {
            return back()->with('error', 'Tidak dapat menghapus satu-satunya akun Waka Sarpras yang aktif.');
        }

        $name = $user->name;
        $email = $user->email;
        $this->purgeUserSessions($user);
        $user->forceFill(['is_active' => false, 'remember_token' => Str::random(60)])->save();
        $user->delete();
        SimasLookup::flush();

        activity('Pengaturan')
            ->causedBy($request->user())
            ->event('user_deleted')
            ->log(($request->user()?->name ?? 'Waka Sarpras').' menghapus akun '.$name.' ('.$email.')');

        return back()->with('success', 'Pengguna '.$name.' berhasil dihapus.');
    }

    private function purgeUserSessions(User $user): void
    {
        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))
                ->where('user_id', $user->id)
                ->delete();
        }
    }

    public function auditLog(Request $request): View
    {
        $module = Str::limit(trim((string) $request->query('module', '')), 80, '');
        $rawRole = trim((string) $request->query('role', ''));
        $role = ($rawRole === 'sistem' || in_array($rawRole, self::VALID_ROLES, true)) ? $rawRole : '';
        $rawDate = trim((string) $request->query('date', ''));
        $date = (preg_match('/^\d{4}-\d{2}-\d{2}$/', $rawDate) && Carbon::canBeCreatedFromFormat($rawDate, 'Y-m-d')) ? $rawDate : '';
        $search = Str::limit(trim((string) $request->query('search', '')), 100, '');

        $logsQuery = Activity::query()
            ->with(['causer.roles'])
            ->latest('created_at')
            ->latest('id');

        if ($module !== '') {
            $logsQuery->where('log_name', $module);
        }

        if ($role !== '') {
            if ($role === 'sistem') {
                $logsQuery->whereNull('causer_id');
            } else {
                $logsQuery->whereHasMorph('causer', [User::class], fn ($q) => $q->role($role));
            }
        }

        if ($date !== '') {
            $logsQuery->whereDate('created_at', $date);
        }

        if ($search !== '') {
            $escapedSearch = addcslashes($search, '%_\\');
            $logsQuery->where(function ($query) use ($escapedSearch): void {
                $query->where('description', 'like', "%{$escapedSearch}%")
                    ->orWhere('log_name', 'like', "%{$escapedSearch}%")
                    ->orWhereHas('causer', fn ($c) => $c->where('name', 'like', "%{$escapedSearch}%"));
            });
        }

        $logs = $logsQuery->paginate(20)->withQueryString();
        $modules = collect(Cache::remember('simas.audit.modules', 120, function (): array {
            return Activity::query()
                ->select('log_name')
                ->distinct()
                ->pluck('log_name')
                ->filter()
                ->values()
                ->all();
        }));

        return view('pages.sistem.audit-log', compact('logs', 'modules', 'module', 'role', 'date', 'search'));
    }
}
