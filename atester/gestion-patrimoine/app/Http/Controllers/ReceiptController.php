<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\RentDue;
use Illuminate\Http\Request;

class ReceiptController extends Controller
{
    public function generate(Request $request, RentDue $rentDue)
    {
        abort_unless($rentDue->user_id === $request->user()->id, 403);

        $rentDue->load(['lease.property', 'lease.tenant', 'payments']);

        if ($rentDue->status !== 'paid') {
            return back()->with('error', 'La quittance ne peut être générée que pour une échéance payée.');
        }

        /**
         * Ici tu pourras brancher Dompdf plus tard.
         * Exemple logique :
         * 1. générer le PDF
         * 2. stocker dans storage/app/public/receipts
         * 3. enregistrer path dans rent_dues.receipt_path
         * 4. éventuellement créer un Document::create(...)
         */

        return back()->with('ok', 'Point d’accroche prêt pour la génération de quittance PDF.');
    }
}