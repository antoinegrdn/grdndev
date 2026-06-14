<?php

namespace App\Services;

use App\Models\Organization;
use App\Models\Subscription;

/**
 * Stripe integration ready - connect when needed.
 */
class SubscriptionService
{
    const PLANS = [
        'solo' => [
            'name' => 'Solo',
            'price_monthly' => 29,
            'price_yearly' => 290,
            'features' => [
                'clients' => 50,
                'interventions' => 200,
                'technicians' => 1,
                'storage_gb' => 5,
            ],
        ],
        'pro' => [
            'name' => 'Pro',
            'price_monthly' => 59,
            'price_yearly' => 590,
            'features' => [
                'clients' => 500,
                'interventions' => -1, // unlimited
                'technicians' => 5,
                'storage_gb' => 20,
            ],
        ],
        'team' => [
            'name' => 'Team',
            'price_monthly' => 99,
            'price_yearly' => 990,
            'features' => [
                'clients' => -1,
                'interventions' => -1,
                'technicians' => -1,
                'storage_gb' => 100,
            ],
        ],
    ];

    public function getPlan(string $plan): array
    {
        return self::PLANS[$plan] ?? self::PLANS['solo'];
    }

    public function getAllPlans(): array
    {
        return self::PLANS;
    }

    public function canCreateClient(Organization $org): bool
    {
        $plan = $this->getPlan($org->plan);
        $limit = $plan['features']['clients'];
        if ($limit === -1) return true;
        return $org->clients()->count() < $limit;
    }

    public function canAddTechnician(Organization $org): bool
    {
        $plan = $this->getPlan($org->plan);
        $limit = $plan['features']['technicians'];
        if ($limit === -1) return true;
        return $org->users()->where('role', 'technician')->count() < $limit;
    }

    public function getRemainingTrialDays(Organization $org): int
    {
        if (!$org->trial_ends_at) return 0;
        return max(0, (int) now()->diffInDays($org->trial_ends_at, false));
    }
}
