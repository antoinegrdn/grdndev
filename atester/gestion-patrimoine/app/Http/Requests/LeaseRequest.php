<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LeaseRequest extends FormRequest
{
  public function authorize(): bool { return true; }

  public function rules(): array
  {
    return [
      'property_id' => ['required','integer','exists:properties,id'],
      'tenant_id' => ['required','integer','exists:tenants,id'],
      'status' => ['required','in:draft,active,ended'],
      'start_date' => ['required','date'],
      'end_date' => ['nullable','date','after_or_equal:start_date'],
      'rent_amount' => ['required','numeric','min:0'],
      'charges_amount' => ['nullable','numeric','min:0'],
      'deposit_amount' => ['nullable','numeric','min:0'],
      'payment_day' => ['required','integer','min:1','max:28'],
      'payment_method' => ['nullable','string','max:100'],
      'lease_type' => ['required','string','max:50'],
      'notes' => ['nullable','string'],
    ];
  }
}