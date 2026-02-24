<?php

namespace App\Sms\Providers;

use App\Models\Project;

class PlaymobileProvider implements SmsProviderInterface
{
    public function name(): string
    {
        return 'playmobile';
    }

    public function send(Project $project, string $phone, string $message): SmsSendResult
    {
        // Mocked response (no real API call).
        return new SmsSendResult(true, [
            'provider' => $this->name(),
            'payload' => [
                'to' => $phone,
                'text' => $message,
            ],
            'id' => bin2hex(random_bytes(12)),
            'accepted' => true,
        ]);
    }
}

