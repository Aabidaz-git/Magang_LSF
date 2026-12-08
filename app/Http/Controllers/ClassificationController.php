<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Video;
use App\Services\AiCensorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClassificationController extends Controller
{
    public function __construct(public AiCensorService $aiService)
    {
    }

    public function index(Request $request)
    {
        $videoId = $request->query('video_id');

        if ($videoId) {
            $video = Video::with('sceneReports')->find($videoId);
        } else {
            $video = Video::with('sceneReports')->latest()->first();
        }

        $recentVideos = Video::orderBy('created_at', 'desc')->take(6)->get();
        $aiModels = $this->aiService->getModels();

        return view('dashboard.klasifikasi', compact('video', 'recentVideos', 'aiModels'));
    }

    public function show(int $id)
    {
        $video = Video::with('sceneReports')->findOrFail($id);
        $recentVideos = Video::orderBy('created_at', 'desc')->take(6)->get();
        $aiModels = $this->aiService->getModels();

        return view('dashboard.klasifikasi', compact('video', 'recentVideos', 'aiModels'));
    }

    public function chunkUpload(Request $request): JsonResponse
    {
        $request->validate([
            'chunk_index' => 'required|integer|min:0',
            'total_chunks' => 'required|integer|min:1',
            'file_name' => 'required|string|max:255',
            'file_id' => ['required', 'string', 'max:100', 'regex:/^[A-Za-z0-9_\-]+$/'],
            'total_size' => 'nullable|integer|min:' . Video::MIN_UPLOAD_BYTES . '|max:' . Video::MAX_UPLOAD_BYTES,
            'chunk_data' => 'required|file|max:26624', // max ~26MB per chunk
        ], [
            'total_size.min' => 'Ukuran video minimal 10 KB.',
            'total_size.max' => 'Ukuran video maksimal 25 GB.',
        ]);

        $fileName = (string) $request->input('file_name');
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        if (! in_array($ext, Video::ALLOWED_EXTENSIONS, true)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Format berkas tidak valid. Hanya berkas video (' . strtoupper(implode(', ', Video::ALLOWED_EXTENSIONS)) . ') yang diperbolehkan.',
                'errors' => [
                    'file_name' => ['Ekstensi berkas harus berupa video: ' . implode(', ', Video::ALLOWED_EXTENSIONS) . '.'],
                ],
            ], 422);
        }

        $chunkFile = $request->file('chunk_data');
        $chunkIndex = (int) $request->input('chunk_index');

        // Periksa magic bytes pada chunk pertama agar executable/skrip yang diubah namanya ditolak
        if ($chunkIndex === 0 && $this->hasDangerousMagicBytes($chunkFile->getRealPath())) {
            return response()->json([
                'status' => 'error',
                'message' => 'Konten berkas terdeteksi bukan stream video yang sah (signature executable/skrip ditolak).',
                'errors' => [
                    'chunk_data' => ['Berkas bukan video yang valid.'],
                ],
            ], 422);
        }

        $fileId = (string) $request->input('file_id');
        $uploadDir = storage_path("app/chunks/{$fileId}");

        if (! file_exists($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $chunkFile->move($uploadDir, "part_{$chunkIndex}");

        return response()->json([
            'status' => 'success',
            'chunk_index' => $chunkIndex,
            'message' => "Chunk {$chunkIndex} berhasil diunggah.",
        ]);
    }

    public function completeUpload(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'file_id' => ['required', 'string', 'max:100', 'regex:/^[A-Za-z0-9_\-]+$/'],
            'file_name' => 'required|string|max:255',
            'total_size' => 'required|integer|min:' . Video::MIN_UPLOAD_BYTES . '|max:' . Video::MAX_UPLOAD_BYTES,
            'total_chunks' => 'required|integer|min:1',
            'title' => 'nullable|string|max:255',
            'medium' => 'nullable|in:Layar Lebar,Televisi,JTI',
            'genre' => 'nullable|string|max:100',
            'duration' => 'nullable|string|max:20',
            'resolution' => 'nullable|string|max:50',
            'video_codec' => 'nullable|string|max:50',
            'audio_codec' => 'nullable|string|max:50',
            'frame_rate' => 'nullable|string|max:30',
            'ai_model' => 'nullable|in:qwen-vl,gemini-2.5-pro,internvl-2.5,lsf-ensemble',
            'organization' => 'nullable|string|max:255',
            'producer_director' => 'nullable|string|max:255',
            'production_year' => 'nullable|integer|min:1900|max:2100',
            'origin_country' => 'nullable|string|max:100',
            'language' => 'nullable|string|max:100',
            'synopsis' => 'nullable|string|max:5000',
            'skip_create' => 'nullable|boolean',
        ], [
            'total_size.min' => 'Ukuran file video minimal 10 KB.',
            'total_size.max' => 'Ukuran file video maksimal 25 GB.',
        ]);

        $fileName = (string) $validated['file_name'];
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        if (! in_array($ext, Video::ALLOWED_EXTENSIONS, true)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Format berkas tidak diizinkan. Gunakan: ' . strtoupper(implode(', ', Video::ALLOWED_EXTENSIONS)),
                'errors' => [
                    'file_name' => ['Format berkas harus berupa video yang valid.'],
                ],
            ], 422);
        }

        // Validasi durasi maksimal 3 jam (10.800 detik)
        $durationInput = $validated['duration'] ?? '01:30:00';
        $durationSeconds = Video::parseDurationToSeconds($durationInput);
        if ($durationSeconds <= 0) {
            $durationSeconds = 5400; // default 01:30:00 jika belum diisi
        }
        if ($durationSeconds > Video::MAX_DURATION_SECONDS) {
            return response()->json([
                'status' => 'error',
                'message' => 'Durasi film melebihi batas maksimal 3 jam (03:00:00).',
                'errors' => [
                    'duration' => ['Durasi film maksimal 3 jam (10.800 detik).'],
                ],
            ], 422);
        }

        $fileId = (string) $validated['file_id'];
        $totalChunks = (int) $validated['total_chunks'];
        $fileSize = (int) $validated['total_size'];

        $assembled = $this->assembleChunks($fileId, $fileName, $totalChunks, $fileSize);
        if ($assembled['rejected_magic']) {
            return response()->json([
                'status' => 'error',
                'message' => 'Konten berkas tidak valid sebagai file video.',
                'errors' => ['file_name' => ['Signature file bukan video yang sah.']],
            ], 422);
        }

        $sizeFormatted = Video::formatBytes($fileSize);
        $durationHms = Video::formatSecondsToHms($durationSeconds);

        if ($request->boolean('skip_create')) {
            return response()->json([
                'status' => 'success',
                'storage_path' => $assembled['storage_path'],
                'sha256_hash' => $assembled['sha256'],
                'file_size_bytes' => $fileSize,
                'file_size_formatted' => $sizeFormatted,
                'format' => strtoupper($ext),
                'duration' => $durationHms,
                'duration_seconds' => $durationSeconds,
            ]);
        }

        $user = Auth::user();
        $aiModelKey = $validated['ai_model'] ?? 'qwen-vl';
        $ticketId = 'LSF-' . date('Y') . '-X' . random_int(1000, 9999);
        while (Video::where('ticket_id', $ticketId)->exists()) {
            $ticketId = 'LSF-' . date('Y') . '-X' . random_int(1000, 9999);
        }

        $video = Video::create([
            'user_id' => $user?->id,
            'ticket_id' => $ticketId,
            'title' => ($validated['title'] ?? '') ?: pathinfo($fileName, PATHINFO_FILENAME),
            'filename' => $fileName,
            'file_size_bytes' => $fileSize,
            'file_size_formatted' => $sizeFormatted,
            'format' => strtoupper($ext),
            'duration' => $durationHms,
            'duration_seconds' => $durationSeconds,
            'resolution' => $validated['resolution'] ?? '1920x1080 FHD',
            'video_codec' => $validated['video_codec'] ?? 'H.264 / AVC',
            'audio_codec' => $validated['audio_codec'] ?? 'AAC 48kHz',
            'frame_rate' => $validated['frame_rate'] ?? '24 fps',
            'sha256_hash' => $assembled['sha256'],
            'storage_path' => $assembled['storage_path'],
            'recommended_rating' => '13+',
            'confidence_rate' => 90.0,
            'ai_model' => $aiModelKey,
            'status' => 'processing',
            'submission_status' => $user?->isPengunjung() ? 'submitted' : 'under_review',
            'submitted_by_name' => $user?->name ?? 'Pengguna',
            'submitted_by_organization' => $validated['organization'] ?? ($user?->organization ?? 'Mandiri'),
            'producer_director' => $validated['producer_director'] ?? null,
            'production_year' => $validated['production_year'] ?? (int) date('Y'),
            'origin_country' => $validated['origin_country'] ?? 'Indonesia',
            'language' => $validated['language'] ?? 'Indonesia',
            'synopsis' => $validated['synopsis'] ?? null,
            'medium' => $validated['medium'] ?? 'Layar Lebar',
            'genre' => $validated['genre'] ?? 'Drama',
            'reviewer_name' => $user?->isTenagaSensor() ? $user->name : null,
        ]);

        $video->update(['registration_number' => $video->generateRegistrationNumber()]);

        $analysis = $this->aiService->analyzeVideo($video, $aiModelKey);
        $video->update([
            'recommended_rating' => $analysis['recommended_rating'],
            'confidence_rate' => $analysis['confidence_rate'],
            'status' => $analysis['status'],
            'elements' => $analysis['elements'],
            'reviewer_notes' => $analysis['reviewer_notes'],
            'ai_comparison_results' => $analysis['comparison'],
        ]);

        foreach ($analysis['scenes'] as $scene) {
            $video->sceneReports()->create($scene);
        }

        AuditLog::create([
            'video_id' => $video->id,
            'action' => 'Video Uploaded & Analyzed (' . $aiModelKey . ')',
            'user_name' => $user?->name ?? 'System',
            'details' => "Mengunggah berkas {$fileName} ({$sizeFormatted}, durasi {$durationHms}) dan menganalisis dengan model {$aiModelKey}.",
            'ip_address' => $request->ip(),
        ]);

        $redirectUrl = $user?->isPengunjung()
            ? route('pengunjung.detail', $video->id)
            : route('klasifikasi.show', $video->id);

        return response()->json([
            'status' => 'success',
            'video_id' => $video->id,
            'ticket_id' => $video->ticket_id,
            'redirect_url' => $redirectUrl,
        ]);
    }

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

        AuditLog::create([
            'video_id' => $video->id,
            'action' => 'Re-Analisis AI (' . $validated['ai_model'] . ')',
            'user_name' => Auth::user()?->name ?? 'System',
            'details' => "Menjalankan ulang segmentasi durasi dengan model {$this->aiService->getModel($validated['ai_model'])['name']}.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('klasifikasi.show', $video->id)
            ->with('success', "Analisis segmen durasi berhasil diperbarui dengan model {$this->aiService->getModel($validated['ai_model'])['name']} ({$video->confidence_rate}%).");
    }

    public function jobStatus(Request $request): JsonResponse
    {
        $ticketId = (string) $request->query('ticket_id');
        $video = Video::where('ticket_id', $ticketId)->first();

        if (! $video) {
            return response()->json(['status' => 'not_found'], 404);
        }

        $user = Auth::user();
        if ($user && $user->isPengunjung() && $video->user_id !== $user->id) {
            return response()->json(['status' => 'forbidden'], 403);
        }

        return response()->json([
            'status' => $video->status,
            'progress' => 100,
            'stage' => 'Klasifikasi Adegan Selesai',
            'ai_model' => $video->ai_model,
            'confidence_rate' => $video->confidence_rate,
            'recommended_rating' => $video->recommended_rating,
        ]);
    }

    public function verify(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'final_rating' => 'required|in:SU,13+,17+,21+',
            'reviewer_notes' => 'nullable|string|max:2000',
        ], [
            'final_rating.required' => 'Pilih klasifikasi rating usia resmi terlebih dahulu.',
            'final_rating.in' => 'Nilai rating tidak valid. Pilihan resmi LSF adalah SU, 13+, 17+, atau 21+.',
        ]);

        $video = Video::findOrFail($id);
        $user = Auth::user();

        $video->update([
            'final_rating' => $validated['final_rating'],
            'reviewer_name' => $user?->name ?? 'Tenaga Sensor LSF',
            'reviewer_notes' => $validated['reviewer_notes'] ?? $video->reviewer_notes,
            'status' => 'completed',
            'submission_status' => 'completed',
            'stls_number' => $video->generateOfficialStlsNumber(),
            'registration_number' => $video->generateRegistrationNumber(),
            'verified_at' => now(),
        ]);

        AuditLog::create([
            'video_id' => $video->id,
            'action' => 'Verifikasi Sensor Resmi & Penerbitan e-STLS',
            'user_name' => $user?->name ?? 'Verifikator LSF',
            'details' => "Menetapkan klasifikasi usia resmi: {$validated['final_rating']} (No. e-STLS: {$video->stls_number})",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('klasifikasi.show', $video->id)
            ->with('success', "Keputusan sensor berhasil diverifikasi dengan rating {$video->final_rating}! Nomor e-STLS: {$video->stls_number}");
    }

    private function hasDangerousMagicBytes(string $path): bool
    {
        if (! is_file($path)) {
            return false;
        }

        $handle = fopen($path, 'rb');
        if ($handle === false) {
            return false;
        }

        $header = fread($handle, 16) ?: '';
        fclose($handle);

        return str_starts_with($header, 'MZ')
            || str_starts_with($header, "\x7fELF")
            || str_starts_with($header, '<?php')
            || str_starts_with($header, '#!');
    }

    /**
     * Gabungkan chunk video secara streaming (aman untuk file hingga 25 GB tanpa memuat ke RAM)
     * dan hitung hash SHA-256.
     *
     * @return array{storage_path: string, sha256: string, rejected_magic: bool}
     */
    private function assembleChunks(string $fileId, string $fileName, int $totalChunks, int $fileSize): array
    {
        $chunkDir = storage_path("app/chunks/{$fileId}");
        $videoDir = storage_path('app/private/videos');
        if (! file_exists($videoDir)) {
            mkdir($videoDir, 0775, true);
        }

        $safeBase = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $fileName) ?: 'video.mp4';
        $relativePath = "videos/{$fileId}_{$safeBase}";
        $targetPath = storage_path("app/private/{$relativePath}");

        $hasAnyChunk = is_dir($chunkDir) && file_exists("{$chunkDir}/part_0");
        if (! $hasAnyChunk) {
            return [
                'storage_path' => $relativePath,
                'sha256' => hash('sha256', $fileId . '|' . $fileName . '|' . $fileSize),
                'rejected_magic' => false,
            ];
        }

        if ($this->hasDangerousMagicBytes("{$chunkDir}/part_0")) {
            $this->cleanupChunkDir($chunkDir);

            return [
                'storage_path' => $relativePath,
                'sha256' => '',
                'rejected_magic' => true,
            ];
        }

        $hashCtx = hash_init('sha256');
        $out = fopen($targetPath, 'wb');
        if ($out !== false) {
            for ($i = 0; $i < $totalChunks; $i++) {
                $partPath = "{$chunkDir}/part_{$i}";
                if (! is_file($partPath)) {
                    continue;
                }
                $in = fopen($partPath, 'rb');
                if ($in !== false) {
                    while (! feof($in)) {
                        $buffer = fread($in, 1048576);
                        if ($buffer !== false && $buffer !== '') {
                            fwrite($out, $buffer);
                            hash_update($hashCtx, $buffer);
                        }
                    }
                    fclose($in);
                }
            }
            fclose($out);
        }

        $this->cleanupChunkDir($chunkDir);

        return [
            'storage_path' => $relativePath,
            'sha256' => hash_final($hashCtx),
            'rejected_magic' => false,
        ];
    }

    private function cleanupChunkDir(string $chunkDir): void
    {
        if (! is_dir($chunkDir)) {
            return;
        }
        $files = glob($chunkDir . '/*') ?: [];
        foreach ($files as $file) {
            if (is_file($file)) {
                @unlink($file);
            }
        }
        @rmdir($chunkDir);
    }
}
