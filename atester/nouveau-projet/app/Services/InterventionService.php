<?php

namespace App\Services;

use App\Models\Intervention;
use App\Models\Organization;
use App\Models\Reminder;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class InterventionService
{
    public function create(array $data, Organization $org): Intervention
    {
        return DB::transaction(function () use ($data, $org) {
            $intervention = Intervention::create(array_merge($data, [
                'organization_id' => $org->id,
            ]));

            $intervention->reference = $intervention->generateReference();
            $intervention->save();

            // Auto-reminder 24h before if scheduled
            if ($intervention->scheduled_at && $intervention->technician_id) {
                Reminder::create([
                    'organization_id' => $org->id,
                    'user_id' => $intervention->technician_id,
                    'intervention_id' => $intervention->id,
                    'client_id' => $intervention->client_id,
                    'title' => 'Intervention demain : ' . $intervention->title,
                    'message' => 'Vous avez une intervention planifiée demain à ' . $intervention->scheduled_at->format('H:i'),
                    'remind_at' => $intervention->scheduled_at->subHours(24),
                    'type' => 'intervention',
                    'send_email' => true,
                ]);
            }

            return $intervention->fresh(['client', 'technician']);
        });
    }

    public function update(Intervention $intervention, array $data): Intervention
    {
        return DB::transaction(function () use ($intervention, $data) {
            // Track status changes
            $oldStatus = $intervention->status;
            $newStatus = $data['status'] ?? $intervention->status;

            if ($newStatus === Intervention::STATUS_IN_PROGRESS && !$intervention->started_at) {
                $data['started_at'] = now();
            }

            if ($newStatus === Intervention::STATUS_DONE && !$intervention->completed_at) {
                $data['completed_at'] = now();
                if ($intervention->started_at) {
                    $data['duration_minutes'] = $intervention->started_at->diffInMinutes(now());
                }
            }

            $intervention->update($data);
            return $intervention->fresh();
        });
    }

    public function getDashboardStats(Organization $org): array
    {
        $base = Intervention::forOrganization($org->id);

        return [
            'today' => (clone $base)->today()->count(),
            'in_progress' => (clone $base)->where('status', Intervention::STATUS_IN_PROGRESS)->count(),
            'overdue' => (clone $base)->overdue()->count(),
            'done_this_month' => (clone $base)
                ->where('status', Intervention::STATUS_DONE)
                ->whereMonth('completed_at', now()->month)
                ->count(),
            'total_clients' => $org->clients()->count(),
            'active_contracts' => $org->contracts()->where('status', 'active')->count(),
            'active_technicians' => $org->users()->where('role', 'technician')->where('is_active', true)->count(),
        ];
    }

    public function getMonthlyStats(Organization $org, int $months = 6): array
    {
        $data = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $data[] = [
                'month' => $date->translatedFormat('M Y'),
                'total' => Intervention::forOrganization($org->id)
                    ->whereYear('scheduled_at', $date->year)
                    ->whereMonth('scheduled_at', $date->month)
                    ->count(),
                'done' => Intervention::forOrganization($org->id)
                    ->where('status', Intervention::STATUS_DONE)
                    ->whereYear('completed_at', $date->year)
                    ->whereMonth('completed_at', $date->month)
                    ->count(),
            ];
        }
        return $data;
    }

    public function getStatusBreakdown(Organization $org): array
    {
        return Intervention::forOrganization($org->id)
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
    }

    public function getCalendarEvents(Organization $org, string $start, string $end, ?User $technician = null): array
    {
        $query = Intervention::forOrganization($org->id)
            ->with(['client', 'technician'])
            ->whereBetween('scheduled_at', [$start, $end]);

        if ($technician) {
            $query->where('technician_id', $technician->id);
        }

        return $query->get()->map(function (Intervention $i) {
            return [
                'id' => $i->id,
                'title' => $i->title,
                'start' => $i->scheduled_at->toISOString(),
                'end' => $i->scheduled_at->addMinutes($i->duration_minutes ?? 60)->toISOString(),
                'color' => $this->getStatusCalendarColor($i->status),
                'url' => route('interventions.show', $i),
                'extendedProps' => [
                    'client' => $i->client->company_name,
                    'technician' => $i->technician?->name ?? 'Non assigné',
                    'status' => $i->status_label,
                    'priority' => $i->priority,
                ],
            ];
        })->toArray();
    }

    private function getStatusCalendarColor(string $status): string
    {
        return match ($status) {
            Intervention::STATUS_PENDING => '#f59e0b',
            Intervention::STATUS_IN_PROGRESS => '#3b82f6',
            Intervention::STATUS_DONE => '#10b981',
            Intervention::STATUS_CANCELLED => '#6b7280',
            Intervention::STATUS_URGENT => '#ef4444',
            default => '#6b7280',
        };
    }
}
