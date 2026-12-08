<?php

namespace App\Http\Controllers;

use App\Models\SceneReport;
use App\Models\Video;
use App\Services\AiCensorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AiComparisonController extends Controller
{
    public function __construct(public AiCensorService $aiService)
    {
    }

    /**
     * Halaman Perbandingan Model AI Penyensoran.
     */
    public function index(Request $request)
    {
        $models = $this->aiService->getModels();
        $selectedVideoId = $request->query('video_id');

        $videos = Video::orderBy('created_at', 'desc')->get();
        $selectedVideo = $selectedVideoId
            ? $videos->firstWhere('id', (int) $selectedVideoId)
            : $videos->first();

        // Statistik penggunaan & kecocokan real-time dari database
        $modelStats = [];
        foreach ($models as $key => $model) {
            $analyzed = Video::where('ai_model', $key)->get();
            $verified = $analyzed->whereNotNull('final_rating');
            $matched = $verified->filter(fn (Video $v): bool => $v->final_rating === $v->recommended_rating)->count();
            $sceneCount = SceneReport::where('ai_model', $key)->count();

            $modelStats[$key] = [
                'videos_count' => $analyzed->count(),
                'scenes_count' => $sceneCount,
                'avg_confidence' => $analyzed->count() > 0 ? round((float) $analyzed->avg('confidence_rate'), 1) : null,
                'agreement_rate' => $verified->count() > 0 ? round(($matched / $verified->count()) * 100, 1) : null,
            ];
        }

        $comparisonResult = null;
        if ($selectedVideo) {
            $comparisonResult = $selectedVideo->ai_comparison_results;
            if (empty($comparisonResult)) {
                $analysis = $this->aiService->analyzeVideo($selectedVideo, $selectedVideo->ai_model ?: 'qwen-vl');
                $comparisonResult = $analysis['comparison'];
            }
        }

        $layout = $this->resolveLayout();

        return view('dashboard.ai-comparison', compact(
            'models',
            'modelStats',
            'videos',
            'selectedVideo',
            'comparisonResult',
            'layout'
        ));
    }

    /**
     * Jalankan perbandingan langsung antar-model pada film terpilih dan simpan hasilnya.
     */
    public function benchmark(Request $request)
    {
        $validated = $request->validate([
            'video_id' => 'required|integer|exists:videos,id',
            'ai_model' => 'required|in:qwen-vl,gemini-2.5-pro,internvl-2.5,lsf-ensemble',
        ]);

        $video = Video::findOrFail($validated['video_id']);
        $analysis = $this->aiService->analyzeVideo($video, $validated['ai_model']);

        $video->update([
            'ai_model' => $analysis['model_key'],
            'recommended_rating' => $analysis['recommended_rating'],
            'confidence_rate' => $analysis['confidence_rate'],
            'elements' => $analysis['elements'],
            'ai_comparison_results' => $analysis['comparison'],
        ]);

        $video->sceneReports()->delete();
        foreach ($analysis['scenes'] as $scene) {
            $video->sceneReports()->create($scene);
        }

        $redirectRoute = Auth::user()?->isAdmin()
            ? 'admin.perbandingan-ai'
            : (Auth::user()?->isTenagaSensor() ? 'ts.perbandingan-ai' : 'ai.comparison');

        return redirect()
            ->route($redirectRoute, ['video_id' => $video->id])
            ->with('success', "Analisis film \"{$video->title}\" berhasil diperbarui menggunakan model {$this->aiService->getModel($validated['ai_model'])['name']}.");
    }

    private function resolveLayout(): string
    {
        $user = Auth::user();
        if ($user?->isAdmin()) {
            return 'layouts.admin';
        }
        if ($user?->isTenagaSensor()) {
            return 'layouts.tenaga-sensor';
        }

        return 'layouts.app';
    }
}
