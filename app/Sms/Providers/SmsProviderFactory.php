<?php

namespace App\Sms\Providers;

use InvalidArgumentException;
use Illuminate\Contracts\Container\Container;

class SmsProviderFactory
{
    public function __construct(private readonly Container $container)
    {
    }

    public function make(?string $provider): SmsProviderInterface
    {
        $key = strtolower(trim((string) ($provider ?: config('sms.default_provider', 'fake'))));

        /** @var array<string, class-string> $map */
        $map = (array) config('sms.providers', []);

        $class = $map[$key] ?? null;
        if (!is_string($class) || $class === '') {
            throw new InvalidArgumentException("Unknown SMS provider: {$key}");
        }

        $instance = $this->container->make($class);
        if (!$instance instanceof SmsProviderInterface) {
            throw new InvalidArgumentException("Provider {$class} must implement SmsProviderInterface");
        }

        return $instance;
    }
}
