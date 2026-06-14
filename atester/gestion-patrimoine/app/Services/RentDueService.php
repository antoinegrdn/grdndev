<?php
namespace App\Services;

use App\Models\RentDue;

class RentDueService
{
  public function refreshStatus(RentDue $due): void
  {
    $paid = (float)$due->payments()->sum('amount');
    $total = (float)$due->total_amount;

    if ($paid >= $total) {
      $due->update(['status' => 'paid', 'paid_at' => now()]);
      return;
    }

    if ($paid > 0) {
      $due->update(['status' => 'partial', 'paid_at' => null]);
      return;
    }

    // aucun paiement : due ou late selon date
    $status = $due->due_date->isPast() ? 'late' : 'due';
    $due->update(['status' => $status, 'paid_at' => null]);
  }
}