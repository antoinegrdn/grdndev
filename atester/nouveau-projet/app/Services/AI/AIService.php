<?php

namespace App\Services\AI;

use App\Models\Intervention;

/**
 * AI Service - Architecture prête pour OpenAI/Claude integration.
 * Activer via config AI_ENABLED=true + OPENAI_API_KEY
 */
class AIService
{
    private bool $enabled;

    public function __construct()
    {
        $this->enabled = config('app.ai_enabled', false);
    }

    /**
     * Generate an automatic report summary from intervention data.
     */
    public function generateReportSummary(Intervention $intervention): ?string
    {
        if (!$this->enabled) {
            return $this->fallbackSummary($intervention);
        }

        // TODO: Implement OpenAI/Claude API call
        // $client = new \OpenAI\Client(config('openai.api_key'));
        // $response = $client->chat()->create([...]);

        return null;
    }

    /**
     * Suggest future maintenance based on equipment history.
     */
    public function suggestMaintenance(array $equipmentHistory): ?string
    {
        if (!$this->enabled) return null;
        // Future AI implementation
        return null;
    }

    /**
     * Auto-complete intervention description from title.
     */
    public function autoCompleteDescription(string $title, string $clientActivity = ''): ?string
    {
        if (!$this->enabled) return null;
        return null;
    }

    private function fallbackSummary(Intervention $intervention): string
    {
        $parts = [];
        $parts[] = "Intervention réalisée chez " . $intervention->client->company_name;
        if ($intervention->technician) {
            $parts[] = "par " . $intervention->technician->name;
        }
        if ($intervention->completed_at) {
            $parts[] = "le " . $intervention->completed_at->format('d/m/Y à H:i');
        }
        if ($intervention->duration_minutes) {
            $hours = intdiv($intervention->duration_minutes, 60);
            $mins = $intervention->duration_minutes % 60;
            $parts[] = "Durée : " . ($hours > 0 ? "{$hours}h" : '') . ($mins > 0 ? "{$mins}min" : '');
        }
        return implode(' — ', $parts) . '.';
    }
}
