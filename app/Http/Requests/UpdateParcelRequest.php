<?php

namespace App\Http\Requests;

use App\Models\Parcel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateParcelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_id' => ['nullable', 'exists:clients,id'],
            'status' => ['required', Rule::in(array_keys(Parcel::statuses()))],

            'sender_name' => ['required', 'string', 'max:255'],
            'sender_email' => ['required', 'email', 'max:255'],
            'sender_phone' => ['required', 'string', 'max:32'],
            'sender_address' => ['required', 'string', 'max:255'],
            'sender_city' => ['required', 'string', 'max:120'],

            'receiver_name' => ['required', 'string', 'max:255'],
            'receiver_email' => ['required', 'email', 'max:255'],
            'receiver_phone' => ['required', 'string', 'max:32'],
            'receiver_address' => ['required', 'string', 'max:255'],
            'receiver_city' => ['required', 'string', 'max:120'],

            'weight_kg' => ['required', 'numeric', 'min:0.01', 'max:99999'],
            'dimensions' => ['nullable', 'string', 'max:64'],
            'service_type' => ['required', 'string', 'max:64'],
            'description' => ['nullable', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
