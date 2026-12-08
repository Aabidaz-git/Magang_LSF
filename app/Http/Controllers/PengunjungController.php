<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Video;
use App\Services\AiCensorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PengunjungController extends Controller
{
    public function __construct(
        public AiCensorService $aiService,
        public StlsController $stlsController
    ) {
    }

    /**
     * Dashboard utama pengunjung.
     */
    public function dashboard()
    {
        $user = Auth::user();

        $submissions = Video::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $stats = [
            'total_diajukan' => $submissions->count(),
            'sedang_ditelaah' => $submissions->where('submission_status', 'under_review')->count(),
            'selesai' => $submissions->where('submission_status', 'completed')->count(),
            'ditolak' => $submissions->where('submission_status', 'rejected')->count(),
        ];

        return view('pengunjung.dashboard', compact('submissions', 'stats'));
    }

    /**
     * Halaman form pengajuan film baru.
     */
    public function pengajuanCreate()
    {
        $aiModels = $this->aiService->getModels();

        return view('pengunjung.pengajuan-create', compact('aiModels'));
    }

    /**
     * Simpan pengajuan film baru dari pengunjung (durasi hingga 3 jam, unggahan 10 KB - 25 GB).
     */
    public function pengajuanStore(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'medium' => 'required|in:Layar Lebar,Televisi,JTI',
            'genre' => 'required|string|max:100',
            'duration' => ['required', 'string', 'regex:/^\d{1,2}:\d{2}:\d{2}$/'],
            'format' => 'required|in:MP4,MKV,MOV,AVI,WEBM,M4V,MXF',
            'resolution' => 'nullable|string|max:50',
            'video_codec' => 'nullable|string|max:50',
            'audio_codec' => 'nullable|string|max:50',
            'frame_rate' => 'nullable|string|max:30',
            'organization' => 'required|string|max:255',
            'producer_director' => 'nullable|string|max:255',
            'production_year' => 'nullable|integer|min:1900|max:2100',
            'origin_country' => 'nullable|string|max:100',
            'language' => 'nullable|string|max:100',
            'synopsis' => 'nullable|string|max:5000',
            'ai_model' => 'required|in:qwen-vl,gemini-2.5-pro,internvl-2.5,lsf-ensemble',
            'uploaded_file_name' => 'nullable|string|max:255',
            'uploaded_file_size' => 'required|integer|min:' . Video::MIN_UPLOAD_BYTES . '|max:' . Video::MAX_UPLOAD_BYTES,
            'uploaded_storage_path' => 'nullable|string|max:500',
            'uploaded_sha256' => 'nullable|string|max:128',
        ], [
            'duration.regex' => 'Format durasi harus JJ:MM:DD (contoh: 02:45:30).',
            'uploaded_file_size.required' => 'Unggah berkas video materi sensor terlebih dahulu (10 KB – 25 GB).',
            'uploaded_file_size.min' => 'Ukuran video materi sensor minimal 10 KB.',
            'uploaded_file_size.max' => 'Ukuran video materi sensor maksimal 25 GB.',
        ]);

        $durationSeconds = Video::parseDurationToSeconds($validated['duration']);
        if ($durationSeconds <= 0 || $durationSeconds > Video::MAX_DURATION_SECONDS) {
            return back()
                ->withErrors(['duration' => 'Durasi film harus antara 00:00:01 hingga maksimal 03:00:00 (3 jam).'])
                ->withInput();
        }

        $user = Auth::user();
        $ticketId = 'LSF-' . date('Y') . '-' . strtoupper(Str::random(6));
        while (Video::where('ticket_id', $ticketId)->exists()) {
            $ticketId = 'LSF-' . date('Y') . '-' . strtoupper(Str::random(6));
        }

        $fileSize = (int) $validated['uploaded_file_size'];
        $fileName = $validated['uploaded_file_name'] ?: Str::slug($validated['title']) . '.' . strtolower($validated['format']);

        $video = Video::create([
            'user_id' => $user->id,
            'ticket_id' => $ticketId,
            'title' => $validated['title'],
            'filename' => $fileName,
            'file_size_bytes' => $fileSize,
            'file_size_formatted' => Video::formatBytes($fileSize),
            'medium' => $validated['medium'],
            'genre' => $validated['genre'],
            'duration' => Video::formatSecondsToHms($durationSeconds),
            'duration_seconds' => $durationSeconds,
            'format' => $validated['format'],
            'resolution' => $validated['resolution'] ?? '1920x1080 FHD',
            'video_codec' => $validated['video_codec'] ?? 'H.264 / AVC',
            'audio_codec' => $validated['audio_codec'] ?? 'AAC 48kHz',
            'frame_rate' => $validated['frame_rate'] ?? '24 fps',
            'sha256_hash' => $validated['uploaded_sha256'] ?: hash('sha256', $ticketId . '|' . $fileName . '|' . $fileSize),
            'storage_path' => $validated['uploaded_storage_path'] ?: "videos/{$fileName}",
            'ai_model' => $validated['ai_model'],
            'status' => 'processing',
            'submission_status' => 'submitted',
            'submitted_by_name' => $user->name,
            'submitted_by_organization' => $validated['organization'],
            'producer_director' => $validated['producer_director'] ?? null,
            'production_year' => $validated['production_year'] ?? (int) date('Y'),
            'origin_country' => $validated['origin_country'] ?? 'Indonesia',
            'language' => $validated['language'] ?? 'Indonesia',
            'synopsis' => $validated['synopsis'] ?? null,
        ]);

        $video->update(['registration_number' => $video->generateRegistrationNumber()]);

        // Jalankan pra-analisis AI multi-segmen menit:detik otomatis
        $analysis = $this->aiService->analyzeVideo($video, $validated['ai_model']);
        $video->update([
            'recommended_rating' => $analysis['recommended_rating'],
            'confidence_rate' => $analysis['confidence_rate'],
            'status' => $analysis['status'],
            'submission_status' => 'under_review',
            'elements' => $analysis['elements'],
            'reviewer_notes' => $analysis['reviewer_notes'],
            'ai_comparison_results' => $analysis['comparison'],
        ]);

        foreach ($analysis['scenes'] as $scene) {
            $video->sceneReports()->create($scene);
        }

        AuditLog::create([
            'video_id' => $video->id,
            'action' => 'Pengajuan Film Pengunjung',
            'user_name' => $user->name,
            'details' => "Mengajukan film \"{$video->title}\" ({$video->format}, {$video->file_size_formatted}, {$video->duration}) menggunakan model {$validated['ai_model']}.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('pengunjung.detail', $video->id)
            ->with('success', 'Pengajuan film berhasil dikirim & dianalisis AI. ID Tiket: ' . $ticketId);
    }

    /**
     * Halaman riwayat pengajuan.
     */
    public function riwayat()
    {
        $submissions = Video::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('pengunjung.riwayat', compact('submissions'));
    }

    /**
     * Detail pengajuan + progres administrasi.
     */
    public function detail(int $id)
    {
        $video = Video::with('sceneReports')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('pengunjung.detail', compact('video'));
    }

    /**
     * Unduh / tampilkan e-STLS (Surat Tanda Lulus Sensor Elektronik) bergaya e-SIAS LSF RI.
     */
    public function downloadStls(int $id)
    {
        $video = Video::with('sceneReports')
            ->where('user_id', Auth::id())
            ->where('submission_status', 'completed')
            ->findOrFail($id);

        return $this->stlsController->renderStlsResponse($video);
    }
}
