<?php

declare(strict_types=1);

namespace App\Security;

final readonly class ProductionSecretsGuard
{
    public const array REQUIRED_SECRETS = ['APP_SECRET', 'JWT_PASSPHRASE'];

    /**
     * Fails fast when the application would serve web requests in production
     * with an empty secret. Console commands are exempt so that build steps
     * such as cache warmup can run without runtime secrets.
     *
     * @param array<string, mixed> $environment
     */
    public static function assertConfigured(string $kernelEnvironment, string $sapi, array $environment): void
    {
        if ('prod' !== $kernelEnvironment || 'cli' === $sapi) {
            return;
        }

        foreach (self::REQUIRED_SECRETS as $name) {
            $value = $environment[$name] ?? null;
            if (!\is_string($value) || '' === $value) {
                throw new \LogicException(\sprintf('The "%s" environment variable must be set to a non-empty value in production.', $name));
            }
        }
    }
}
