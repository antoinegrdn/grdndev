<?php

namespace App\Services\Documents;

use App\Models\{Client, Document, DocumentLine};
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DocumentBuilder
{
    public function __construct(private DocumentNumberService $numbers) {}

    /**
     * $lines = [
     *  ['label'=>'Main d’oeuvre', 'qty'=>1, 'unit_price'=>8000, 'tax_rate'=>20],
     * ]
     */
    public function create(Client $client, string $type, array $lines, array $meta = []): Document
    {
        $tenant = $client->tenant;
        $year = (int) Carbon::now()->format('Y');

        return DB::transaction(function () use ($client, $tenant, $type, $lines, $meta, $year) {

            $num = $this->numbers->next($tenant, $type, $year);

            $doc = Document::create([
                'tenant_id' => $tenant->id,
                'client_id' => $client->id,
                'type' => $type,
                'number' => $num['number'],
                'year' => $year,
                'sequence' => $num['sequence'],
                'status' => 'draft',
                'issue_date' => $meta['issue_date'] ?? now()->toDateString(),
                'due_date' => $meta['due_date'] ?? null,
                'currency' => 'EUR',
                'notes' => $meta['notes'] ?? null,
            ]);

            $subtotal = 0;
            $taxTotal = 0;

            foreach ($lines as $l) {
                $qty = (float) ($l['qty'] ?? 1);
                $unit = (int) ($l['unit_price'] ?? 0); // cents
                $taxRate = (float) ($l['tax_rate'] ?? 0);

                $lineNet = (int) round($qty * $unit);
                $lineTax = (int) round($lineNet * ($taxRate / 100));
                $lineTotal = $lineNet + $lineTax;

                DocumentLine::create([
                    'document_id' => $doc->id,
                    'label' => (string) $l['label'],
                    'qty' => $qty,
                    'unit_price' => $unit,
                    'tax_rate' => $taxRate,
                    'line_total' => $lineTotal,
                ]);

                $subtotal += $lineNet;
                $taxTotal += $lineTax;
            }

            $doc->update([
                'subtotal' => $subtotal,
                'tax_total' => $taxTotal,
                'total' => $subtotal + $taxTotal,
            ]);

            return $doc->fresh(['lines','client','tenant']);
        });
    }
}
