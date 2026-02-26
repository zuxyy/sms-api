<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SendSmsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $maxPhones = (int) config('sms.max_phones_per_request', 100);

        return [
            'phones' => ['required', 'array', 'min:1', 'max:'.$maxPhones],
            'phones.*' => ['required', 'string', 'regex:/^\\+998\\d{9}$/', 'distinct'],
            'message' => ['required', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'phones.*.regex' => 'Phone must be in Uzbek format: +998XXXXXXXXX',
        ];
    }
}
