<?php

declare(strict_types=1);

namespace App\Tests\Unit\Security;

use App\Security\ProductionSecretsGuard;
use App\Tests\Support\UnitTester;

final class ProductionSecretsGuardCest
{
    public function testProductionWebRequestWithAllSecretsIsAccepted(UnitTester $I): void
    {
        ProductionSecretsGuard::assertConfigured('prod', 'fpm-fcgi', ['APP_SECRET' => 's3cret', 'JWT_PASSPHRASE' => 'phrase']);

        $I->assertTrue(true);
    }

    public function testProductionWebRequestWithEmptyAppSecretIsRejected(UnitTester $I): void
    {
        $I->expectThrowable(
            new \LogicException('The "APP_SECRET" environment variable must be set to a non-empty value in production.'),
            static fn () => ProductionSecretsGuard::assertConfigured('prod', 'fpm-fcgi', ['APP_SECRET' => '', 'JWT_PASSPHRASE' => 'phrase']),
        );
    }

    public function testProductionWebRequestWithMissingPassphraseIsRejected(UnitTester $I): void
    {
        $I->expectThrowable(
            new \LogicException('The "JWT_PASSPHRASE" environment variable must be set to a non-empty value in production.'),
            static fn () => ProductionSecretsGuard::assertConfigured('prod', 'fpm-fcgi', ['APP_SECRET' => 's3cret', 'JWT_PASSPHRASE' => false]),
        );
    }

    public function testConsoleCommandsAreExempt(UnitTester $I): void
    {
        ProductionSecretsGuard::assertConfigured('prod', 'cli', ['APP_SECRET' => '', 'JWT_PASSPHRASE' => '']);

        $I->assertTrue(true);
    }

    public function testOtherEnvironmentsAreExempt(UnitTester $I): void
    {
        ProductionSecretsGuard::assertConfigured('dev', 'fpm-fcgi', ['APP_SECRET' => '', 'JWT_PASSPHRASE' => '']);
        ProductionSecretsGuard::assertConfigured('test', 'fpm-fcgi', ['APP_SECRET' => '', 'JWT_PASSPHRASE' => '']);

        $I->assertTrue(true);
    }
}
