<?php

namespace App\Sms\Providers;

use App\Models\Project;

interface SmsProviderInterface
{
    public function name(): string;

    public function send(Project $project, string $phone, string $message): SmsSendResult;
}

