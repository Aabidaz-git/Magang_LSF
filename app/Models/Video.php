<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Video extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ticket_id',
        'title',
        'filename',
        'file_size_bytes',
        'file_size_formatted',
        'format',
        'duration',
        'resolution',
        'sha256_hash',
        'storage_path',
        'recommended_rating',
        'final_rating',
        'confidence_rate',
        'status',
        'submission_status',
        'submitted_by_name',
        'submitted_by_organization',
        'medium',
        'genre',
        'elements',
        'reviewer_name',
        'reviewer_notes',
        'rejection_reason',
        'verified_at',
    ];

    protected $casts = [
        'elements' => 'array',
        'confidence_rate' => 'float',
        'verified_at' => 'datetime',
    ];

    // ─── Relations ────────────────────────────────────────────────────────────

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function sceneReports(): HasMany
    {
        return $this->hasMany(SceneReport::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────

    public function getSubmissionStatusLabelAttribute(): string
    {
        return match ($this->submission_status) {
            'submitted'    => 'Diajukan',
            'under_review' => 'Sedang Ditelaah',
            'completed'    => 'Selesai',
            'rejected'     => 'Ditolak',
            default        => 'Tidak Diketahui',
        };
    }

    public function getSubmissionStatusColorAttribute(): string
    {
        return match ($this->submission_status) {
            'submitted'    => '#1F6BB3',
            'under_review' => '#DC7634',
            'completed'    => '#1899A3',
            'rejected'     => '#C8282E',
            default        => '#8E9AA5',
        };
    }
}
