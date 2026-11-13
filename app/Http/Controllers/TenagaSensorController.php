<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Models\SceneReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TenagaSensorController extends Controller
{
    /**
     * Dashboard Tenaga Sensor.
     */
    public function dashboard()
    {
        $stats = [
            'antrian'    => Video::whereIn('submission_status', ['submitted', 'under_review'])->count(),
            'selesai'    => Video::where('submission_status', 'completed')->count(),
            'flagged'    => Video::where('status', 'flagged')->count(),
            'diproses'   => Video::where('status', 'processing')->count(),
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
        return view('tenaga-sensor.telaah', compact('video'));
    }

    /**
     * Simpan hasil verifikasi / penetapan rating resmi.
     */
    public function verifikasi(Request $request, int $id)
    {
        $video = Video::findOrFail($id);

        $validated = $request->validate([
            'final_rating'    => 'required|in:SU,13+,17+,21+',
            'reviewer_notes'  => 'nullable|string|max:2000',
            'submission_status' => 'required|in:completed,rejected',
            'rejection_reason'  => 'nullable|string|max:1000',
        ]);

        $video->update([
            'final_rating'       => $validated['final_rating'],
            'reviewer_name'      => Auth::user()->name,
            'reviewer_notes'     => $validated['reviewer_notes'],
            'submission_status'  => $validated['submission_status'],
            'rejection_reason'   => $validated['rejection_reason'] ?? null,
            'status'             => $validated['submission_status'] === 'completed' ? 'completed' : 'flagged',
            'verified_at'        => now(),
        ]);

        return redirect()->route('ts.antrian')
            ->with('success', 'Film "' . $video->title . '" telah ditetapkan rating ' . $validated['final_rating']);
    }
}

