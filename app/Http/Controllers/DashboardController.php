<?php

namespace App\Http\Controllers;

use App\Models\Video;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMateri = Video::count();
        $verifiedCount = Video::where('submission_status', 'completed')->count();
        $validRate = $totalMateri > 0 ? round((float) Video::avg('confidence_rate'), 1) : 0.0;
        $efficiencyRate = $totalMateri > 0 ? round(($verifiedCount / $totalMateri) * 100, 1) : 0.0;

        $suCount = $this->countByEffectiveRating('SU');
        $r13Count = $this->countByEffectiveRating('13+');
        $d17Count = $this->countByEffectiveRating('17+');
        $d21Count = $this->countByEffectiveRating('21+');

        $pct = fn (int $count): float => $totalMateri > 0 ? round(($count / $totalMateri) * 100, 1) : 0.0;

        $stats = [
            'total_materi' => $totalMateri,
            'verified_count' => $verifiedCount,
            'valid_rate' => $validRate,
            'efficiency_rate' => $efficiencyRate,
            'su' => [
                'count' => $suCount,
                'percentage' => $pct($suCount),
                'target' => 'Penonton Semua Umur',
                'badge' => 'SU',
                'color' => '#1899A3',
            ],
            'r13' => [
                'count' => $r13Count,
                'percentage' => $pct($r13Count),
                'target' => 'Remaja Usia 13 Tahun ke Atas',
                'badge' => '13+',
                'color' => '#DC7634',
            ],
            'd17' => [
                'count' => $d17Count,
                'percentage' => $pct($d17Count),
                'target' => 'Dewasa Usia 17 Tahun ke Atas',
                'badge' => '17+',
                'color' => '#C8282E',
            ],
            'd21' => [
                'count' => $d21Count,
                'percentage' => $pct($d21Count),
                'target' => 'Dewasa Usia 21 Tahun ke Atas',
                'badge' => '21+',
                'color' => '#4B2979',
            ],
        ];

        $inProcessing = Video::whereIn('status', ['processing', 'validating'])->count();
        $submitted = Video::where('submission_status', 'submitted')->count();
        $underReview = Video::where('submission_status', 'under_review')->count();
        $flagged = Video::where('status', 'flagged')->count();

        $operationalMetrics = [
            'readiness_percent' => $totalMateri > 0 ? round(($verifiedCount / $totalMateri) * 100) : 100,
            'in_operation' => $inProcessing,
            'at_unloading' => $submitted,
            'standing' => $underReview,
            'on_repair' => $flagged,
            'on_relay' => 4, // 4 model AI aktif (Qwen-VL, Gemini 2.5 Pro, InternVL-2.5, Ensemble)
            'recent_videos' => Video::orderBy('created_at', 'desc')->take(5)->get(),
        ];

        return view('dashboard.home', compact('stats', 'operationalMetrics'));
    }

    private function countByEffectiveRating(string $rating): int
    {
        return Video::where(function ($q) use ($rating) {
            $q->where('final_rating', $rating)
                ->orWhere(function ($sub) use ($rating) {
                    $sub->whereNull('final_rating')->where('recommended_rating', $rating);
                });
        })->count();
    }
}
