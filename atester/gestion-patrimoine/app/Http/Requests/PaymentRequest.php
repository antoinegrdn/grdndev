<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentRequest extends FormRequest
{
  public function authorize(): bool { return true; }

  public function rules(): array
  {
    return [
      'lease_id' => ['required','integer','exists:leases,id'],
      'rent_due_id' => ['nullable','integer','exists:rent_dues,id'],
      'amount' => ['required','numeric','min:0.01'],
      'paid_at' => ['required','date'],
      'method' => ['nullable','string','max:100'],
      'reference' => ['nullable','string','max:255'],
      'notes' => ['nullable','string'],
    ];
  }
}