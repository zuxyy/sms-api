<?php

namespace App\Sms\Providers;

use App\Models\Project;

class EskizProvider implements SmsProviderInterface
{
    public function name(): string
    {
        return 'eskiz';
    }

    public function send(Project $project, string $phone, string $message): SmsSendResult
    {
        // Mocked response (no real API call).
        return new SmsSendResult(true, [
            'provider' => $this->name(),
            'request' => [
                'mobile_phone' => $phone,
                'message' => $message,
            ],
            'result' => [
                'status' => 'success',
                'message_id' => bin2hex(random_bytes(10)),
            ],
        ]);
    }
}

