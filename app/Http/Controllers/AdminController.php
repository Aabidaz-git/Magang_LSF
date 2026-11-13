<?php

namespace App\Http\Controllers;

use App\Models\LandingPageSetting;
use App\Models\User;
use App\Models\UserActivityLog;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Response;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    // ─── Dashboard ───────────────────────────────────────────────────────────

    public function dashboard()
    {
        $stats = [
            'total_users'      => User::count(),
            'total_films'      => Video::count(),
            'films_selesai'    => Video::where('submission_status', 'completed')->count(),
            'films_pending'    => Video::whereIn('submission_status', ['submitted', 'under_review'])->count(),
            'films_ditolak'    => Video::where('submission_status', 'rejected')->count(),
            'pengunjung_count' => User::where('role', 'pengunjung')->count(),
            'ts_count'         => User::where('role', 'tenaga_sensor')->count(),
        ];

        $recentActivity = UserActivityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $recentFilms = Video::orderBy('created_at', 'desc')->take(5)->get();

        // Distribusi rating
        $ratingDistribution = [
            'SU'  => Video::where('final_rating', 'SU')->count(),
            '13+' => Video::where('final_rating', '13+')->count(),
            '17+' => Video::where('final_rating', '17+')->count(),
            '21+' => Video::where('final_rating', '21+')->count(),
        ];

        // Data grafik bulanan (12 bulan terakhir)
        $monthlyData = $this->getMonthlySubmissions();

        return view('admin.dashboard', compact(
            'stats',
            'recentActivity',
            'recentFilms',
            'ratingDistribution',
            'monthlyData'
        ));
    }

    // ─── Manajemen Pengguna ───────────────────────────────────────────────────

    public function users(Request $request)
    {
        $query = User::query();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('nip', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'aktif');
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function userCreate()
    {
        return view('admin.users.create');
    }

    public function userStore(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email',
            'password'     => 'required|string|min:8|confirmed',
            'role'         => 'required|in:admin,tenaga_sensor,pengunjung',
            'nip'          => 'nullable|string|max:50',
            'organization' => 'nullable|string|max:255',
            'phone'        => 'nullable|string|max:20',
        ]);

        $words = explode(' ', trim($validated['name']));
        $initials = implode('', array_map(fn ($w) => strtoupper(mb_substr($w, 0, 1)), array_slice($words, 0, 2)));

        User::create([
            ...$validated,
            'password'        => Hash::make($validated['password']),
            'avatar_initials' => $initials,
            'is_active'       => true,
        ]);

        return redirect()->route('admin.users')
            ->with('success', 'Pengguna ' . $validated['name'] . ' berhasil ditambahkan.');
    }

    public function userEdit(int $id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function userUpdate(Request $request, int $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'role'         => 'required|in:admin,tenaga_sensor,pengunjung',
            'nip'          => 'nullable|string|max:50',
            'organization' => 'nullable|string|max:255',
            'phone'        => 'nullable|string|max:20',
            'is_active'    => 'boolean',
            'password'     => 'nullable|string|min:8|confirmed',
        ]);

        $data = [
            'name'         => $validated['name'],
            'email'        => $validated['email'],
            'role'         => $validated['role'],
            'nip'          => $validated['nip'] ?? null,
            'organization' => $validated['organization'] ?? null,
            'phone'        => $validated['phone'] ?? null,
            'is_active'    => $request->boolean('is_active'),
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users')
            ->with('success', 'Data pengguna ' . $user->name . ' berhasil diperbarui.');
    }

    public function userDestroy(int $id)
    {
        $user = User::findOrFail($id);
        $name = $user->name;
        $user->delete();

        return redirect()->route('admin.users')
            ->with('success', 'Pengguna ' . $name . ' berhasil dihapus.');
    }

    public function userImportCsv(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt,xlsx|max:5120',
        ]);

        $file = $request->file('csv_file');
        $content = file_get_contents($file->getRealPath());
        $rows = array_map('str_getcsv', explode("\n", trim($content)));
        $header = array_shift($rows);

        $imported = 0;
        $skipped  = 0;

        foreach ($rows as $row) {
            if (count($row) < 3) {
                $skipped++;
                continue;
            }

            $data = array_combine($header, $row);
            $email = trim($data['email'] ?? '');

            if (! $email || User::where('email', $email)->exists()) {
                $skipped++;
                continue;
            }

            $name = trim($data['name'] ?? '');
            $words = explode(' ', $name);
            $initials = implode('', array_map(fn ($w) => strtoupper(mb_substr($w, 0, 1)), array_slice($words, 0, 2)));

            User::create([
                'name'            => $name,
                'email'           => $email,
                'password'        => Hash::make($data['password'] ?? 'password123'),
                'role'            => in_array($data['role'] ?? '', ['admin', 'tenaga_sensor', 'pengunjung']) ? $data['role'] : 'pengunjung',
                'nip'             => trim($data['nip'] ?? '') ?: null,
                'organization'    => trim($data['organization'] ?? '') ?: null,
                'avatar_initials' => $initials,
                'is_active'       => true,
            ]);
            $imported++;
        }

        return redirect()->route('admin.users')
            ->with('success', "Import selesai: {$imported} pengguna ditambahkan, {$skipped} dilewati.");
    }

    // ─── Manajemen Film ───────────────────────────────────────────────────────

    public function films(Request $request)
    {
        $query = Video::with('submitter');

        if ($request->filled('rating')) {
            $query->where('final_rating', $request->rating);
        }
        if ($request->filled('status')) {
            $query->where('submission_status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('ticket_id', 'like', '%' . $request->search . '%');
            });
        }

        $films = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('admin.films.index', compact('films'));
    }

    public function filmDestroy(int $id)
    {
        $film = Video::findOrFail($id);
        $title = $film->title;
        $film->delete();

        return redirect()->route('admin.films')
            ->with('success', 'Film "' . $title . '" berhasil dihapus.');
    }

    // ─── Log Aktivitas ────────────────────────────────────────────────────────

    public function activityLogs(Request $request)
    {
        $query = UserActivityLog::with('user')->orderBy('created_at', 'desc');

        if ($request->filled('role')) {
            $query->where('user_role', $request->role);
        }
        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('user_name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $logs = $query->paginate(20)->withQueryString();

        return view('admin.activity-logs', compact('logs'));
    }

    // ─── Landing Page Settings ────────────────────────────────────────────────

    public function landingSettings()
    {
        $settings = [
            'hero_title'    => LandingPageSetting::getValue('hero_title', 'Portal Resmi Pengajuan Sensor Film Indonesia'),
            'hero_subtitle' => LandingPageSetting::getValue('hero_subtitle', ''),
            'hero_cta_text' => LandingPageSetting::getValue('hero_cta_text', 'Ajukan Klasifikasi Film'),
            'about_text'    => LandingPageSetting::getValue('about_text', ''),
            'announcement'  => LandingPageSetting::getValue('announcement', ''),
            'show_stats'    => LandingPageSetting::getValue('show_stats', '1'),
        ];

        return view('admin.landing-settings', compact('settings'));
    }

    public function landingSettingsUpdate(Request $request)
    {
        $validated = $request->validate([
            'hero_title'    => 'required|string|max:255',
            'hero_subtitle' => 'nullable|string|max:500',
            'hero_cta_text' => 'nullable|string|max:100',
            'about_text'    => 'nullable|string|max:2000',
            'announcement'  => 'nullable|string|max:500',
            'show_stats'    => 'nullable|boolean',
        ]);

        foreach ($validated as $key => $value) {
            if ($key === 'show_stats') {
                LandingPageSetting::setValue($key, $request->boolean('show_stats') ? '1' : '0');
            } else {
                LandingPageSetting::setValue($key, $value);
            }
        }

        return redirect()->route('admin.landing-settings')
            ->with('success', 'Pengaturan halaman landing berhasil disimpan.');
    }

    // ─── Ekspor Data ──────────────────────────────────────────────────────────

    public function exportCsv(Request $request)
    {
        $year  = $request->input('year', date('Y'));
        $month = $request->input('month', '');

        $query = Video::query();

        if ($month) {
            $query->whereYear('created_at', $year)->whereMonth('created_at', $month);
        } else {
            $query->whereYear('created_at', $year);
        }

        $videos = $query->orderBy('created_at', 'desc')->get();

        $header = ['Tiket ID', 'Judul', 'Medium', 'Genre', 'Rating', 'Status Pengajuan', 'Penilai', 'Tanggal'];
        $rows   = $videos->map(fn ($v) => [
            $v->ticket_id,
            $v->title,
            $v->medium,
            $v->genre,
            $v->final_rating ?? '-',
            $v->submission_status_label,
            $v->reviewer_name ?? '-',
            $v->created_at->format('d/m/Y'),
        ])->toArray();

        $csv      = implode(',', $header) . "\n";
        foreach ($rows as $row) {
            $csv .= implode(',', array_map(fn ($val) => '"' . str_replace('"', '""', $val) . '"', $row)) . "\n";
        }

        $filename = 'LSF-Data-Film-' . $year . ($month ? '-' . str_pad($month, 2, '0', STR_PAD_LEFT) : '') . '.csv';

        return Response::make($csv, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    // ─── Private Helpers ─────────────────────────────────────────────────────

    private function getMonthlySubmissions(): array
    {
        $data = [];
        for ($m = 11; $m >= 0; $m--) {
            $date  = now()->subMonths($m);
            $count = Video::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            $data[] = [
                'label' => $date->format('M Y'),
                'count' => $count,
            ];
        }
        return $data;
    }
}

