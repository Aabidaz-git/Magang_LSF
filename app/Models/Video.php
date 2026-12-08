<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Video extends Model
{
    use HasFactory;

    public const MIN_UPLOAD_BYTES = 10240; // 10 KB

    public const MAX_UPLOAD_BYTES = 26843545600; // 25 GB

    public const MAX_DURATION_SECONDS = 10800; // 3 hours

    /**
     * @var list<string>
     */
    public const ALLOWED_EXTENSIONS = ['mp4', 'mkv', 'mov', 'avi', 'webm', 'm4v', 'mxf'];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'ticket_id',
        'stls_number',
        'registration_number',
        'title',
        'filename',
        'file_size_bytes',
        'file_size_formatted',
        'format',
        'duration',
        'duration_seconds',
        'resolution',
        'video_codec',
        'audio_codec',
        'frame_rate',
        'sha256_hash',
        'storage_path',
        'recommended_rating',
        'final_rating',
        'confidence_rate',
        'ai_model',
        'ai_comparison_results',
        'status',
        'submission_status',
        'submitted_by_name',
        'submitted_by_organization',
        'producer_director',
        'production_year',
        'origin_country',
        'language',
        'synopsis',
        'medium',
        'genre',
        'elements',
        'reviewer_name',
        'reviewer_notes',
        'rejection_reason',
        'verified_at',
        'esias_synced_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'elements' => 'array',
            'ai_comparison_results' => 'array',
            'confidence_rate' => 'float',
            'duration_seconds' => 'integer',
            'production_year' => 'integer',
            'verified_at' => 'datetime',
            'esias_synced_at' => 'datetime',
        ];
    }

    // ─── Relations ────────────────────────────────────────────────────────────

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function sceneReports(): HasMany
    {
        return $this->hasMany(SceneReport::class)->orderBy('start_seconds');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────

    public function getSubmissionStatusLabelAttribute(): string
    {
        return match ($this->submission_status) {
            'submitted' => 'Diajukan',
            'under_review' => 'Sedang Ditelaah',
            'completed' => 'Selesai',
            'rejected' => 'Ditolak',
            default => 'Tidak Diketahui',
        };
    }

    public function getSubmissionStatusColorAttribute(): string
    {
        return match ($this->submission_status) {
            'submitted' => '#1F6BB3',
            'under_review' => '#DC7634',
            'completed' => '#1899A3',
            'rejected' => '#C8282E',
            default => '#8E9AA5',
        };
    }

    public function getFormattedDurationLongAttribute(): string
    {
        $seconds = $this->duration_seconds > 0
            ? $this->duration_seconds
            : self::parseDurationToSeconds($this->duration);

        if ($seconds <= 0) {
            return '0 Menit';
        }

        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);
        $secs = $seconds % 60;

        $parts = [];
        if ($hours > 0) {
            $parts[] = $hours . ' Jam';
        }
        if ($minutes > 0) {
            $parts[] = $minutes . ' Menit';
        }
        if ($secs > 0 || empty($parts)) {
            $parts[] = $secs . ' Detik';
        }

        return implode(' ', $parts);
    }

    public static function parseDurationToSeconds(?string $duration): int
    {
        if (! $duration) {
            return 0;
        }

        $clean = trim($duration);
        $parts = array_map('intval', explode(':', $clean));

        if (count($parts) === 3) {
            return ($parts[0] * 3600) + ($parts[1] * 60) + $parts[2];
        }

        if (count($parts) === 2) {
            return ($parts[0] * 60) + $parts[1];
        }

        return max(0, (int) $clean);
    }

    public static function formatSecondsToHms(int $seconds): string
    {
        $seconds = max(0, $seconds);
        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);
        $secs = $seconds % 60;

        return sprintf('%02d:%02d:%02d', $hours, $minutes, $secs);
    }

    public static function formatBytes(int $bytes): string
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        }

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1) . ' MB';
        }

        return number_format($bytes / 1024, 1) . ' KB';
    }

    /**
     * Terbitkan nomor e-STLS resmi bergaya tata naskah LSF RI / e-SIAS.
     */
    public function generateOfficialStlsNumber(): string
    {
        if ($this->stls_number) {
            return $this->stls_number;
        }

        $romanMonths = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
        ];
        $month = $romanMonths[(int) now()->format('n')] ?? 'XII';
        $sequence = str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
        $mediumCode = match ($this->medium) {
            'Layar Lebar' => 'BIOSKOP',
            'Televisi' => 'TV',
            'JTI' => 'JTI',
            default => 'FILM',
        };

        return "{$sequence}/STLS-{$mediumCode}/LSF/{$month}/" . now()->format('Y');
    }

    public function generateRegistrationNumber(): string
    {
        if ($this->registration_number) {
            return $this->registration_number;
        }

        return 'ESIAS-' . now()->format('Ym') . '-' . str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }
}
