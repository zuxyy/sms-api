<?php

namespace App\Sms\Providers;

use App\Models\Project;

class FakeSmsProvider implements SmsProviderInterface
{
    public function name(): string
    {
        return 'fake';
    }

    public function send(Project $project, string $phone, string $message): SmsSendResult
    {
        // No real HTTP integration required. This is a deterministic "success" response.
        return new SmsSendResult(true, [
            'provider' => $this->name(),
            'project_id' => $project->id,
            'phone' => $phone,
            'message_length' => mb_strlen($message),
            'external_id' => bin2hex(random_bytes(8)),
            'accepted_at' => now()->toISOString(),
        ]);
    }
}

