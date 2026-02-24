<?php

namespace App\Sms\Providers;

class SmsSendResult
{
    /**
     * @param array<string, mixed> $providerResponse
     */
    public function __construct(
        public readonly bool $success,
        public readonly array $providerResponse,
    ) {
    }
}

