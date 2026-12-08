<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SceneReport extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'video_id',
        'timecode',
        'start_seconds',
        'end_seconds',
        'end_timecode',
        'scene_summary',
        'tag',
        'censor_category',
        'risk_level',
        'ai_model',
        'confidence',
        'evidence_frames',
        'reviewer_notes',
        'is_flagged',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'evidence_frames' => 'array',
            'is_flagged' => 'boolean',
            'start_seconds' => 'integer',
            'end_seconds' => 'integer',
            'confidence' => 'float',
        ];
    }

    public function video(): BelongsTo
    {
        return $this->belongsTo(Video::class);
    }
}
