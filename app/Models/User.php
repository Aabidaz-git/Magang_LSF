<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'nip',
        'organization',
        'phone',
        'is_active',
        'avatar_initials',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // ─── Role Helpers ────────────────────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isTenagaSensor(): bool
    {
        return $this->role === 'tenaga_sensor';
    }

    public function isPengunjung(): bool
    {
        return $this->role === 'pengunjung';
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'admin'         => 'Administrator',
            'tenaga_sensor' => 'Tenaga Sensor',
            'pengunjung'    => 'Pengunjung',
            default         => 'Pengguna',
        };
    }

    public function getInitialsAttribute(): string
    {
        if ($this->avatar_initials) {
            return $this->avatar_initials;
        }

        $words = explode(' ', trim($this->name));
        $initials = '';
        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= strtoupper(mb_substr($word, 0, 1));
        }

        return $initials ?: 'U';
    }

    // ─── Redirect path setelah login per role ────────────────────────────────

    public function getDefaultDashboardRoute(): string
    {
        return match ($this->role) {
            'admin'         => 'admin.dashboard',
            'tenaga_sensor' => 'ts.dashboard',
            'pengunjung'    => 'pengunjung.dashboard',
            default         => 'landing',
        };
    }

    // ─── Relations ───────────────────────────────────────────────────────────

    public function videos(): HasMany
    {
        return $this->hasMany(Video::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(UserActivityLog::class);
    }
}
