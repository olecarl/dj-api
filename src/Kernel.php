<?php

declare(strict_types=1);

namespace App;

use App\Security\ProductionSecretsGuard;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;

final class Kernel extends BaseKernel
{
    use MicroKernelTrait;

    #[\Override]
    public function boot(): void
    {
        if (!$this->booted) {
            $environment = [];
            foreach (ProductionSecretsGuard::REQUIRED_SECRETS as $name) {
                $environment[$name] = $_SERVER[$name] ?? $_ENV[$name] ?? getenv($name);
            }

            ProductionSecretsGuard::assertConfigured($this->getEnvironment(), \PHP_SAPI, $environment);
        }

        parent::boot();
    }
}
