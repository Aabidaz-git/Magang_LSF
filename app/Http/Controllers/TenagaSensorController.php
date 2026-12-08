<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Video;
use App\Services\AiCensorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TenagaSensorController extends Controller
{
    public function __construct(public AiCensorService $aiService)
    {
    }

    /**
     * Dashboard Tenaga Sensor.
     */
    public function dashboard()
    {
        $stats = [
            'antrian' => Video::whereIn('submission_status', ['submitted', 'under_review'])->count(),
            'selesai' => Video::where('submission_status', 'completed')->count(),
            'flagged' => Video::where('status', 'flagged')->count(),
            'diproses' => Video::where('status', 'processing')->count(),
        ];

        $antrianFilm = Video::whereIn('submission_status', ['submitted', 'under_review'])
            ->orderBy('created_at', 'asc')
            ->take(10)
            ->get();

        $recentCompleted = Video::where('submission_status', 'completed')
            ->orderBy('verified_at', 'desc')
            ->take(5)
            ->get();

        return view('tenaga-sensor.dashboard', compact('stats', 'antrianFilm', 'recentCompleted'));
    }

    /**
     * Daftar antrian film untuk ditelaah.
     */
    public function antrian(Request $request)
    {
        $query = Video::query();

        if ($request->filled('status')) {
            $query->where('submission_status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                    ->orWhere('ticket_id', 'like', '%' . $request->search . '%');
            });
        }

        $films = $query->orderBy('created_at', 'asc')->paginate(15)->withQueryString();

        return view('tenaga-sensor.antrian', compact('films'));
    }

    /**
     * Detail film + hasil analisis AI untuk verifikasi.
     */
    public function telaah(int $id)
    {
        $video = Video::with('sceneReports')->findOrFail($id);
        $aiModels = $this->aiService->getModels();

        return view('tenaga-sensor.telaah', compact('video', 'aiModels'));
    }

    /**
     * Jalankan ulang analisis AI dengan model pilihan pada halaman telaah Tenaga Sensor.
     */
    public function reanalyze(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'ai_model' => 'required|in:qwen-vl,gemini-2.5-pro,internvl-2.5,lsf-ensemble',
        ]);

        $video = Video::findOrFail($id);
        $analysis = $this->aiService->analyzeVideo($video, $validated['ai_model']);

        $video->update([
            'ai_model' => $analysis['model_key'],
            'recommended_rating' => $analysis['recommended_rating'],
            'confidence_rate' => $analysis['confidence_rate'],
            'elements' => $analysis['elements'],
            'ai_comparison_results' => $analysis['comparison'],
            'status' => $video->final_rating ? 'completed' : $analysis['status'],
        ]);

        $video->sceneReports()->delete();
        foreach ($analysis['scenes'] as $scene) {
            $video->sceneReports()->create($scene);
        }

        return redirect()->route('ts.telaah', $video->id)
            ->with('success', "Analisis segmen durasi diperbarui dengan model {$this->aiService->getModel($validated['ai_model'])['name']} ({$video->confidence_rate}%).");
    }

    /**
     * Simpan hasil verifikasi / penetapan rating resmi & terbitkan e-STLS.
     */
    public function verifikasi(Request $request, int $id): RedirectResponse
    {
        $video = Video::findOrFail($id);

        $validated = $request->validate([
            'final_rating' => 'required|in:SU,13+,17+,21+',
            'reviewer_notes' => 'nullable|string|max:2000',
            'submission_status' => 'required|in:completed,rejected',
            'rejection_reason' => 'nullable|string|max:1000',
        ], [
            'final_rating.required' => 'Pilih klasifikasi usia resmi terlebih dahulu.',
            'final_rating.in' => 'Klasifikasi usia harus SU, 13+, 17+, atau 21+.',
        ]);

        $isCompleted = $validated['submission_status'] === 'completed';

        $video->update([
            'final_rating' => $validated['final_rating'],
            'reviewer_name' => Auth::user()->name,
            'reviewer_notes' => $validated['reviewer_notes'],
            'submission_status' => $validated['submission_status'],
            'rejection_reason' => $validated['rejection_reason'] ?? null,
            'status' => $isCompleted ? 'completed' : 'flagged',
            'stls_number' => $isCompleted ? $video->generateOfficialStlsNumber() : $video->stls_number,
            'registration_number' => $video->generateRegistrationNumber(),
            'verified_at' => now(),
        ]);

        AuditLog::create([
            'video_id' => $video->id,
            'action' => $isCompleted ? 'Penetapan Rating & e-STLS Terbit' : 'Penolakan / Permintaan Revisi Sensor',
            'user_name' => Auth::user()->name,
            'details' => "Putusan: {$validated['submission_status']} | Rating: {$validated['final_rating']}" . ($isCompleted ? " | e-STLS: {$video->stls_number}" : ''),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('ts.telaah', $video->id)
            ->with('success', 'Film "' . $video->title . '" telah ditetapkan rating ' . $validated['final_rating'] . ($isCompleted ? ' dan e-STLS resmi telah diterbitkan.' : '.'));
    }
}
