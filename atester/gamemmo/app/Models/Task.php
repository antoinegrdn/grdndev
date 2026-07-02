<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
    use HasFactory;
    protected $fillable = [
        'household_id', 'user_id', 'assigned_to',
        'title', 'description', 'type', 'status',
        'priority', 'subject', 'due_date', 'due_time',
        'points', 'is_daily', 'daily_completed_at',
        'is_recurring', 'recurring_frequency', 'recurring_interval', 'recurring_days',
        'duration_minutes', 'xp_rewarded',
    ];

    protected $casts = [
        'due_date'            => 'date',
        'daily_completed_at'  => 'date',
        'is_daily'            => 'boolean',
        'is_recurring'        => 'boolean',
        'recurring_days'      => 'array',
        'recurring_interval'  => 'integer',
        'duration_minutes'    => 'integer',
        'xp_rewarded'         => 'boolean',
    ];

    public function dueDateTimeFormatted(): string
    {
        if (!$this->due_date) return '';
        $date = $this->due_date->isoFormat('ddd D MMM');
        $time = $this->due_time ? ' à ' . substr($this->due_time, 0, 5) : '';
        return $date . $time;
    }

    public function recurringLabel(): string
    {
        if (!$this->is_recurring) return '';
        $interval = $this->recurring_interval ?? 1;
        return match($this->recurring_frequency) {
            'daily'   => $interval === 1 ? 'Tous les jours'    : "Tous les {$interval} jours",
            'weekly'  => $interval === 1 ? 'Toutes les semaines': "Toutes les {$interval} semaines",
            'monthly' => $interval === 1 ? 'Tous les mois'     : "Tous les {$interval} mois",
            default   => '',
        };
    }

    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function subtasks(): HasMany
    {
        return $this->hasMany(TaskSubtask::class)->orderBy('order');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(TaskComment::class)->with('user')->orderBy('created_at');
    }

    public function isDone(): bool
    {
        return $this->status === 'done';
    }

    public function isOverdue(): bool
    {
        return $this->due_date && $this->due_date->isPast() && !$this->isDone();
    }

    // Checklist journalière : réinitialise si pas encore fait aujourd'hui
    public function isDailyDoneToday(): bool
    {
        return $this->is_daily
            && $this->status === 'done'
            && $this->daily_completed_at?->isToday();
    }

    public function subtasksProgress(): array
    {
        $total = $this->subtasks->count();
        $done  = $this->subtasks->where('is_done', true)->count();
        return ['done' => $done, 'total' => $total, 'percent' => $total > 0 ? round($done / $total * 100) : 0];
    }
}
