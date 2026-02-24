<?php

namespace App\Http\Resources;

use App\Models\SmsMessage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin SmsMessage
 */
class SmsMessageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'project_id' => $this->project_id,
            'phone' => $this->phone,
            'message' => $this->message,
            'status' => $this->status?->value ?? (string) $this->status,
            'provider' => $this->provider,
            'provider_response' => $this->provider_response,
            'sent_at' => optional($this->sent_at)->toISOString(),
            'created_at' => optional($this->created_at)->toISOString(),
            'updated_at' => optional($this->updated_at)->toISOString(),
        ];
    }
}

