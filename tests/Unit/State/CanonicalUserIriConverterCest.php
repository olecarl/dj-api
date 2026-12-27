<?php

declare(strict_types=1);

namespace App\Tests\Unit\State;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\IriConverterInterface;
use ApiPlatform\Metadata\Resource\Factory\ResourceMetadataCollectionFactoryInterface;
use ApiPlatform\Metadata\Resource\ResourceMetadataCollection;
use ApiPlatform\Metadata\UrlGeneratorInterface;
use App\ApiResource\User as UserResource;
use App\State\CanonicalUserIriConverter;
use App\Tests\Support\UnitTester;
use Codeception\Stub;
use Codeception\Stub\Expected;
use Symfony\Component\Uid\Uuid;

final class CanonicalUserIriConverterCest
{
    public function testResourceLookupIsDelegated(UnitTester $I): void
    {
        $resource = new UserResource(Uuid::v7(), 'user@example.com', []);
        $decorated = Stub::makeEmpty(IriConverterInterface::class, [
            'getResourceFromIri' => Expected::once($resource),
        ]);
        $converter = new CanonicalUserIriConverter($decorated, $this->createMetadataFactory());

        $I->assertSame($resource, $converter->getResourceFromIri('/users/1'));
    }

    public function testIriWithoutOperationIsDelegated(UnitTester $I): void
    {
        $resource = new UserResource(Uuid::v7(), 'user@example.com', []);
        $decorated = Stub::makeEmpty(IriConverterInterface::class, [
            'getIriFromResource' => Expected::once(static fn (object $given, int $type, mixed $operation): string => null === $operation ? '/users/delegated' : 'unexpected'),
        ]);
        $converter = new CanonicalUserIriConverter($decorated, $this->createMetadataFactory());

        $I->assertSame('/users/delegated', $converter->getIriFromResource($resource));
    }

    public function testIriForOtherOperationsIsDelegated(UnitTester $I): void
    {
        $resource = new UserResource(Uuid::v7(), 'user@example.com', []);
        $operation = new Get(name: 'other', class: UserResource::class);
        $decorated = Stub::makeEmpty(IriConverterInterface::class, [
            'getIriFromResource' => Expected::once(static fn (object $given, int $type, mixed $received): string => $received === $operation ? '/users/other' : 'unexpected'),
        ]);
        $converter = new CanonicalUserIriConverter($decorated, $this->createMetadataFactory());

        $I->assertSame('/users/other', $converter->getIriFromResource($resource, UrlGeneratorInterface::ABS_PATH, $operation));
    }

    public function testMeOperationWithoutResourceClassIsDelegated(UnitTester $I): void
    {
        $resource = new UserResource(Uuid::v7(), 'user@example.com', []);
        $operation = new Get(name: 'me');
        $decorated = Stub::makeEmpty(IriConverterInterface::class, [
            'getIriFromResource' => Expected::once(static fn (object $given, int $type, mixed $received): string => $received === $operation ? '/me' : 'unexpected'),
        ]);
        $converter = new CanonicalUserIriConverter($decorated, $this->createMetadataFactory());

        $I->assertSame('/me', $converter->getIriFromResource($resource, UrlGeneratorInterface::ABS_PATH, $operation));
    }

    public function testMeOperationUsesCanonicalItemOperation(UnitTester $I): void
    {
        $resource = new UserResource(Uuid::v7(), 'user@example.com', []);
        $me = new Get(uriTemplate: '/me', name: 'me', class: UserResource::class);
        $canonical = new Get(uriTemplate: '/users/{id}', name: 'canonical', class: UserResource::class);
        $decorated = Stub::makeEmpty(IriConverterInterface::class, [
            'getIriFromResource' => Expected::once(static fn (object $given, int $type, mixed $received): string => 'canonical' === $received?->getName() ? '/users/canonical' : 'unexpected'),
        ]);
        $converter = new CanonicalUserIriConverter($decorated, $this->createMetadataFactory($canonical));

        $I->assertSame('/users/canonical', $converter->getIriFromResource($resource, UrlGeneratorInterface::ABS_PATH, $me));
    }

    private function createMetadataFactory(?Get $operation = null): ResourceMetadataCollectionFactoryInterface
    {
        $collection = new ResourceMetadataCollection(UserResource::class, [
            new ApiResource(operations: null === $operation ? [] : [$operation->getName() => $operation]),
        ]);

        return Stub::makeEmpty(ResourceMetadataCollectionFactoryInterface::class, [
            'create' => $collection,
        ]);
    }
}
