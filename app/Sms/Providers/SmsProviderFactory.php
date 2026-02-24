<?php

namespace App\Sms\Providers;

use InvalidArgumentException;

class SmsProviderFactory
{
    public function make(string $provider): SmsProviderInterface
    {
        $provider = strtolower(trim($provider));

        return match ($provider) {
            'fake' => new FakeSmsProvider(),
            'eskiz' => new EskizProvider(),
            'playmobile' => new PlaymobileProvider(),
            default => throw new InvalidArgumentException("Unknown SMS provider: {$provider}"),
        };
    }
}

