<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $rating = $request->query('rating');
        $status = $request->query('status');
        $sort = $request->query('sort', 'latest');

        $query = Video::query()->with('sceneReports');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('ticket_id', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('filename', 'like', "%{$search}%")
                    ->orWhere('sha256_hash', 'like', "%{$search}%")
                    ->orWhere('stls_number', 'like', "%{$search}%");
            });
        }

        if ($rating) {
            $query->where(function ($q) use ($rating) {
                $q->where('recommended_rating', $rating)
                    ->orWhere('final_rating', $rating);
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($sort === 'oldest') {
            $query->orderBy('created_at', 'asc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $videos = $query->paginate(10)->withQueryString();

        // Hitung metrik operasional secara real-time dari database
        $totalVideos = Video::count();
        $completedCount = Video::where('status', 'completed')->count();
        $processingCount = Video::whereIn('status', ['processing', 'validating'])->count();
        $flaggedCount = Video::where('status', 'flagged')->count();
        $avgConfidence = $totalVideos > 0 ? round((float) Video::avg('confidence_rate'), 1) : 0.0;

        $metrics = [
            'total_videos' => $totalVideos,
            'completed' => $completedCount,
            'processing' => $processingCount,
            'flagged' => $flaggedCount,
            'valid_rate' => $avgConfidence,
            'completed_pct' => $totalVideos > 0 ? round(($completedCount / $totalVideos) * 100, 1) : 0,
            'processing_pct' => $totalVideos > 0 ? round(($processingCount / $totalVideos) * 100, 1) : 0,
            'flagged_pct' => $totalVideos > 0 ? round(($flaggedCount / $totalVideos) * 100, 1) : 0,
            'ai_models_active' => 4,
        ];

        return view('dashboard.riwayat', compact('videos', 'metrics', 'search', 'rating', 'status', 'sort'));
    }

    public function downloadSingleJson(int $id)
    {
        $video = Video::with('sceneReports')->findOrFail($id);

        $data = [
            'lsf_metadata' => [
                'ticket_id' => $video->ticket_id,
                'stls_number' => $video->stls_number,
                'registration_number' => $video->registration_number,
                'timestamp_export' => now()->toIso8601String(),
                'system_version' => 'LSF-Vision-CMS-v2.0',
                'regulasi' => 'UU No. 33 Tahun 2009 tentang Perfilman',
            ],
            'file_info' => [
                'title' => $video->title,
                'filename' => $video->filename,
                'format' => $video->format,
                'sha256' => $video->sha256_hash,
                'size_bytes' => $video->file_size_bytes,
                'duration' => $video->duration,
                'duration_seconds' => $video->duration_seconds,
                'resolution' => $video->resolution,
            ],
            'classification_result' => [
                'ai_model' => $video->ai_model,
                'recommended_rating' => $video->recommended_rating,
                'final_verified_rating' => $video->final_rating,
                'confidence_score' => $video->confidence_rate / 100,
                'total_scenes_analyzed' => $video->sceneReports->count(),
                'high_risk_scenes_count' => $video->sceneReports->where('risk_level', 'Tinggi')->count(),
                'reviewer_notes' => $video->reviewer_notes,
                'reviewer_name' => $video->reviewer_name,
            ],
            'scene_breakdown' => $video->sceneReports->map(function ($s) {
                return [
                    'timecode_start' => $s->timecode,
                    'timecode_end' => $s->end_timecode,
                    'start_seconds' => $s->start_seconds,
                    'end_seconds' => $s->end_seconds,
                    'scene_summary' => $s->scene_summary,
                    'tag' => $s->tag,
                    'censor_category' => $s->censor_category,
                    'risk_level' => $s->risk_level,
                    'ai_model' => $s->ai_model,
                    'confidence' => $s->confidence,
                    'evidence_frames' => $s->evidence_frames,
                    'reviewer_notes' => $s->reviewer_notes,
                ];
            }),
        ];

        return response()->json($data, 200, [
            'Content-Disposition' => "attachment; filename=\"{$video->ticket_id}_LSF_Report.json\"",
        ]);
    }

    public function downloadMasterJson()
    {
        $videos = Video::with('sceneReports')->orderBy('created_at', 'desc')->get();

        $masterData = [
            'archive_header' => [
                'institution' => 'Lembaga Sensor Film Republik Indonesia',
                'export_date' => now()->toIso8601String(),
                'total_records' => $videos->count(),
                'system' => 'CMS Klasifikasi Video LSF Master Archive',
            ],
            'records' => $videos->map(function ($video) {
                return [
                    'ticket_id' => $video->ticket_id,
                    'stls_number' => $video->stls_number,
                    'title' => $video->title,
                    'filename' => $video->filename,
                    'format' => $video->format,
                    'duration' => $video->duration,
                    'sha256' => $video->sha256_hash,
                    'medium' => $video->medium,
                    'genre' => $video->genre,
                    'ai_model' => $video->ai_model,
                    'rating' => $video->final_rating ?? $video->recommended_rating,
                    'status' => $video->status,
                    'confidence_rate' => $video->confidence_rate,
                    'scene_count' => $video->sceneReports->count(),
                    'created_at' => $video->created_at->toIso8601String(),
                ];
            }),
        ];

        return response()->json($masterData, 200, [
            'Content-Disposition' => 'attachment; filename="lsf_master_archive_' . date('Ymd_His') . '.json"',
        ]);
    }

    public function downloadBatchCsv(): StreamedResponse
    {
        $videos = Video::orderBy('created_at', 'desc')->get();

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="lsf_riwayat_sensor_' . date('Ymd_His') . '.csv"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $columns = ['ID Tiket', 'Nomor e-STLS', 'Judul Film', 'Nama Berkas', 'Format', 'Resolusi', 'Durasi', 'Model AI', 'Rating Rekomendasi', 'Rating Final', 'Akurasi AI (%)', 'Status', 'Verifikator', 'Tanggal Unggah'];

        $callback = function () use ($videos, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($videos as $video) {
                fputcsv($file, [
                    $video->ticket_id,
                    $video->stls_number ?? '-',
                    $video->title,
                    $video->filename,
                    $video->format,
                    $video->resolution,
                    $video->duration,
                    $video->ai_model ?? 'qwen-vl',
                    $video->recommended_rating,
                    $video->final_rating ?? '-',
                    $video->confidence_rate . '%',
                    ucfirst($video->status),
                    $video->reviewer_name ?? 'Belum Ditinjau',
                    $video->created_at->format('d/m/Y H:i'),
                ]);
            }

            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }
}
