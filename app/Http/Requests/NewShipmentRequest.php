<?php

namespace App\Http\Requests;

use App\Models\Shipment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NewShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'from_city' => 'required|string|max:255',
            'from_country' => 'required|string|max:255',
            'to_city' => 'required|string|max:255',
            'to_country' => 'required|string|max:255',
            'price' => 'required|numeric|min:0|max:99999999.99',
            'status' => ['required', Rule::in(Shipment::ALLOWED_STATUSES)],
            'details' => 'nullable|string',
            'documents' => 'nullable|array',
            'documents.*' => 'required|file|mimes:jpg,jpeg,png,webp,pdf,doc,docx|max:10240',
        ];
    }
}
