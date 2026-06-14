<?php

namespace App\Services\Documents;

use App\Models\Tenant;
use Illuminate\Support\Facades\DB;

class DocumentNumberService
{
    public function next(Tenant $tenant, string $type, int $year): array
    {
        if (!in_array($type, ['quote','invoice'], true)) {
            throw new \InvalidArgumentException('Invalid document type');
        }

        return DB::transaction(function () use ($tenant, $type, $year) {

            $counter = DB::table('tenant_counters')
                ->where('tenant_id', $tenant->id)
                ->where('year', $year)
                ->where('type', $type)
                ->lockForUpdate()
                ->first();

            if (!$counter) {
                DB::table('tenant_counters')->insert([
                    'tenant_id' => $tenant->id,
                    'year' => $year,
                    'type' => $type,
                    'next_sequence' => 2, // on va retourner 1
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $sequence = 1;
            } else {
                $sequence = (int) $counter->next_sequence;
                DB::table('tenant_counters')
                    ->where('id', $counter->id)
                    ->update([
                        'next_sequence' => $sequence + 1,
                        'updated_at' => now(),
                    ]);
            }

            $prefix = $type === 'quote' ? $tenant->quote_prefix : $tenant->invoice_prefix;
            $number = sprintf('%s-%d-%04d', $prefix, $year, $sequence);

            return ['number' => $number, 'sequence' => $sequence];
        });
    }
}
