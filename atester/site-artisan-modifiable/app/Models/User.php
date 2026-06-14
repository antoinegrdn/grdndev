<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Remplace ce fichier seulement si ton User actuel ne contient pas déjà HasFactory / Notifiable.
 * Si tu as déjà un projet Laravel fraîchement créé, garde ton User existant
 * et ajoute simplement la relation site().
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function site(): HasOne
    {
        return $this->hasOne(Site::class);
    }
}
