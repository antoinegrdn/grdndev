<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN   = 'admin';
    public const ROLE_MANAGER = 'manager';
    public const ROLE_CADRE   = 'cadre';
    public const ROLE_EMPLOYE = 'employe';
    // Anciens rôles conservés pour compatibilité
    public const ROLE_PLATFORM    = 'platform';
    public const ROLE_MAINTENANCE = 'maintenance';

    public const ROLES_LABELS = [
        self::ROLE_ADMIN   => 'Administrateur',
        self::ROLE_MANAGER => 'Manager',
        self::ROLE_CADRE   => 'Cadre',
        self::ROLE_EMPLOYE => 'Employé',
    ];

    protected $fillable = [
        'organization_id',
        'role',
        'name',
        'email',
        'phone',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    // --- Helpers de rôle ---

    // Seul l'admin a accès au panel de gestion des utilisateurs
    public function isAdmin(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_PLATFORM]);
    }

    // Alias conservés pour compatibilité avec l'ancien code
    public function isPlatform(): bool    { return $this->role === self::ROLE_PLATFORM; }
    public function isAgent(): bool       { return true; } // tous ont accès aux opérations
    public function isMaintenance(): bool { return true; }
    public function canWrite(): bool      { return true; }

    public function getRoleLabelAttribute(): string
    {
        return self::ROLES_LABELS[$this->role] ?? $this->role;
    }
}
