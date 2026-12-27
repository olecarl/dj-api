<?php

declare(strict_types=1);

namespace App\Tests\Unit\Controller;

use App\Controller\DashboardController;
use App\Tests\Support\UnitTester;

final class DashboardControllerCest
{
    public function testLogoutMethodIsNeverExecutedDirectly(UnitTester $I): void
    {
        $I->expectThrowable(
            new \LogicException('This method is intercepted by the logout firewall.'),
            static fn () => (new DashboardController())->logout(),
        );
    }
}
