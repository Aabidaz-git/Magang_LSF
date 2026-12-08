<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Services\EsiasSyncService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(public EsiasSyncService $esiasSync)
    {
    }

    public function index(Request $request)
    {
        $totalCount = Video::count();
        $layarLebarCount = Video::where('medium', 'Layar Lebar')->count();
        $televisiCount = Video::where('medium', 'Televisi')->count();
        $jtiCount = Video::where('medium', 'JTI')->count();

        $mediaSummary = [
            'total' => [
                'count' => number_format($totalCount, 0, ',', '.'),
                'raw' => $totalCount,
                'trend' => $this->buildMonthlyTrendLabel(null),
            ],
            'layar_lebar' => [
                'count' => number_format($layarLebarCount, 0, ',', '.'),
                'raw' => $layarLebarCount,
                'trend' => $this->buildMonthlyTrendLabel('Layar Lebar'),
            ],
            'televisi' => [
                'count' => number_format($televisiCount, 0, ',', '.'),
                'raw' => $televisiCount,
                'trend' => $this->buildMonthlyTrendLabel('Televisi'),
            ],
            'jti' => [
                'count' => number_format($jtiCount, 0, ',', '.'),
                'raw' => $jtiCount,
                'trend' => $this->buildMonthlyTrendLabel('JTI'),
            ],
        ];

        // Sebaran Klasifikasi Usia real-time (final_rating atau recommended_rating)
        $suCount = $this->countByRating('SU');
        $r13Count = $this->countByRating('13+');
        $d17Count = $this->countByRating('17+');
        $d21Count = $this->countByRating('21+');

        $ageDistribution = [
            [
                'label' => 'SU (Semua Umur)',
                'count' => $suCount,
                'color' => '#1899A3',
                'percentage' => $totalCount > 0 ? round(($suCount / $totalCount) * 100, 1) : 0.0,
            ],
            [
                'label' => '13+ (Remaja)',
                'count' => $r13Count,
                'color' => '#DC7634',
                'percentage' => $totalCount > 0 ? round(($r13Count / $totalCount) * 100, 1) : 0.0,
            ],
            [
                'label' => '17+ (Dewasa)',
                'count' => $d17Count,
                'color' => '#C8282E',
                'percentage' => $totalCount > 0 ? round(($d17Count / $totalCount) * 100, 1) : 0.0,
            ],
            [
                'label' => '21+ (Dewasa Khusus)',
                'count' => $d21Count,
                'color' => '#4B2979',
                'percentage' => $totalCount > 0 ? round(($d21Count / $totalCount) * 100, 1) : 0.0,
            ],
        ];

        // Distribusi Genre real-time dari database
        $palette = ['#C8282E', '#1F6BB3', '#26B1EB', '#701C85', '#1899A3', '#DC7634'];
        $genreGroups = Video::selectRaw('genre, COUNT(*) as total')
            ->groupBy('genre')
            ->orderByDesc('total')
            ->get();

        $genreDistribution = [];
        foreach ($genreGroups as $idx => $group) {
            $pct = $totalCount > 0 ? round(($group->total / $totalCount) * 100, 1) : 0.0;
            $genreDistribution[] = [
                'genre' => $group->genre ?: 'Lainnya',
                'count' => (int) $group->total,
                'percentage' => $pct,
                'color' => $palette[$idx % count($palette)],
            ];
        }

        // Conic gradient CSS dinamis
        $conicStops = [];
        $cursor = 0.0;
        foreach ($genreDistribution as $item) {
            $next = min(100.0, round($cursor + $item['percentage'], 2));
            $conicStops[] = "{$item['color']} {$cursor}% {$next}%";
            $cursor = $next;
        }
        $pieGradient = ! empty($conicStops)
            ? 'conic-gradient(' . implode(', ', $conicStops) . ')'
            : 'conic-gradient(#e2e8f0 0% 100%)';

        $esiasStatus = $this->esiasSync->fetchSyncStatus();

        return view('dashboard.laporan', compact(
            'totalCount',
            'mediaSummary',
            'ageDistribution',
            'genreDistribution',
            'pieGradient',
            'esiasStatus'
        ));
    }

    public function syncEsias()
    {
        $status = $this->esiasSync->fetchSyncStatus();

        return redirect()->route('laporan.index')
            ->with($status['connected'] ? 'success' : 'info', $status['message']);
    }

    public function detail()
    {
        $videos = Video::orderBy('created_at', 'desc')->get();

        return view('dashboard.ringkasan-laporan', compact('videos'));
    }

    private function countByRating(string $rating): int
    {
        return Video::where(function ($q) use ($rating) {
            $q->where('final_rating', $rating)
                ->orWhere(function ($sub) use ($rating) {
                    $sub->whereNull('final_rating')->where('recommended_rating', $rating);
                });
        })->count();
    }

    private function buildMonthlyTrendLabel(?string $medium): string
    {
        $thisMonth = Video::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->when($medium, fn ($q) => $q->where('medium', $medium))
            ->count();

        $lastMonthDate = now()->subMonth();
        $lastMonth = Video::whereYear('created_at', $lastMonthDate->year)
            ->whereMonth('created_at', $lastMonthDate->month)
            ->when($medium, fn ($q) => $q->where('medium', $medium))
            ->count();

        if ($lastMonth === 0) {
            return $thisMonth > 0 ? "+{$thisMonth} materi bulan ini" : 'Belum ada data bulan lalu';
        }

        $diffPct = round((($thisMonth - $lastMonth) / $lastMonth) * 100);
        $arrow = $diffPct >= 0 ? '↑' : '↓';

        return "{$arrow} " . abs($diffPct) . '% dari bulan lalu';
    }
}
