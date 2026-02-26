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
        $exposeMessage = (bool) config('sms.expose_message', true);
        $exposeProviderResponse = (bool) config('sms.expose_provider_response', false);

        return [
            'id' => $this->id,
            'project_id' => $this->project_id,
            'phone' => $this->phone,
            'message' => $exposeMessage ? $this->message : null,
            'status' => $this->status?->value ?? (string) $this->status,
            'provider' => $this->provider,
            'provider_response' => $exposeProviderResponse ? $this->maskProviderResponse($this->provider_response) : null,
            'sent_at' => optional($this->sent_at)->toISOString(),
            'created_at' => optional($this->created_at)->toISOString(),
            'updated_at' => optional($this->updated_at)->toISOString(),
        ];
    }

    /**
     * @param mixed $value
     * @return mixed
     */
    private function maskProviderResponse(mixed $value): mixed
    {
        if (!is_array($value)) {
            return $value;
        }

        $maskKeys = array_map('strtolower', (array) config('sms.provider_response_mask_keys', []));

        $maskRecursive = function (mixed $node) use (&$maskRecursive, $maskKeys): mixed {
            if (!is_array($node)) {
                return $node;
            }

            $out = [];
            foreach ($node as $k => $v) {
                $key = is_string($k) ? strtolower($k) : null;
                if ($key !== null && in_array($key, $maskKeys, true)) {
                    $out[$k] = '***';
                    continue;
                }
                $out[$k] = $maskRecursive($v);
            }
            return $out;
        };

        return $maskRecursive($value);
    }
}
