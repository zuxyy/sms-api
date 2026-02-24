<?php

namespace App\Http\Requests;

use App\Enums\SmsStatus;
use Illuminate\Foundation\Http\FormRequest;

class SmsHistoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'api_key' => ['sometimes', 'string'],
            'from_date' => ['sometimes', 'date'],
            'to_date' => ['sometimes', 'date', 'after_or_equal:from_date'],
            'status' => ['sometimes', 'string', 'in:'.implode(',', SmsStatus::values())],
            'phone' => ['sometimes', 'string', 'regex:/^\\+998\\d{9}$/'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Phone must be in Uzbek format: +998XXXXXXXXX',
        ];
    }
}

