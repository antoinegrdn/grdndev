<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Household extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'invite_code', 'owner_id'];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'household_user')
            ->withPivot('role', 'color', 'points_total')
            ->withTimestamps();
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    public function reminders(): HasMany
    {
        return $this->hasMany(Reminder::class);
    }

    public function rewards(): HasMany { return $this->hasMany(Reward::class); }
    public function shoppingLists(): HasMany { return $this->hasMany(ShoppingList::class); }
    public function healthRecords(): HasMany { return $this->hasMany(HealthRecord::class); }
    public function healthDoctors(): HasMany { return $this->hasMany(HealthDoctor::class); }
    public function vehicles(): HasMany { return $this->hasMany(Vehicle::class); }
    public function notes(): HasMany { return $this->hasMany(Note::class)->orderByDesc('is_pinned')->orderByDesc('updated_at'); }
    public function emergencyContacts(): HasMany { return $this->hasMany(EmergencyContact::class)->orderByDesc('is_emergency')->orderBy('order'); }
    public function inventoryItems(): HasMany { return $this->hasMany(InventoryItem::class); }
    public function schoolProfiles(): HasMany { return $this->hasMany(SchoolProfile::class); }
    public function budgets(): HasMany { return $this->hasMany(Budget::class); }
    public function mealPlans(): HasMany { return $this->hasMany(MealPlan::class); }
}
