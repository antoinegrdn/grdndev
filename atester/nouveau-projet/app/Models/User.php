<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'organization_id', 'name', 'email', 'password', 'role',
        'avatar', 'phone', 'color', 'is_active', 'onboarding_completed', 'preferences',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'onboarding_completed' => 'boolean',
            'preferences' => 'array',
        ];
    }

    // Relations
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function interventions(): HasMany
    {
        return $this->hasMany(Intervention::class, 'technician_id');
    }

    public function reminders(): HasMany
    {
        return $this->hasMany(Reminder::class);
    }

    // Role helpers
    public function isOwner(): bool { return $this->role === 'owner'; }
    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isTechnician(): bool { return $this->role === 'technician'; }
    public function isOwnerOrAdmin(): bool { return in_array($this->role, ['owner', 'admin']); }

    public function hasPermission(string $permission): bool
    {
        return match ($this->role) {
            'owner' => true,
            'admin' => in_array($permission, ['clients', 'interventions', 'calendar', 'technicians', 'reports', 'equipments', 'contracts', 'reminders']),
            'technician' => in_array($permission, ['interventions.view', 'photos.upload', 'notes.create']),
            default => false,
        };
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        $initials = collect(explode(' ', $this->name))->map(fn($w) => strtoupper($w[0]))->implode('');
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=fff&background=' . ltrim($this->color, '#') . '&bold=true';
    }

    public function getPreference(string $key, mixed $default = null): mixed
    {
        return data_get($this->preferences, $key, $default);
    }
}
