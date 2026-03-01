<?php

declare(strict_types=1);

namespace Tests\Tasty\Unit\Jobs;

use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Support\Facades\Event;
use Mockery\MockInterface;
use RuntimeException;
use Tasty\Domains\Currencies\DataTransferObjects\ActualRateData;
use Tasty\Domains\Currencies\Entities\CurrencyEntity;
use Tasty\Domains\Currencies\Entities\PairEntity;
use Tasty\Domains\Currencies\Events\PairUpdatedEvent;
use Tasty\Domains\Currencies\Exceptions\CurrencyNotActiveException;
use Tasty\Domains\Currencies\Exceptions\CurrencyNotFoundException;
use Tasty\Domains\Currencies\Exceptions\PairNotFoundException;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Jobs\UpdatePairRateJob;
use Tasty\Domains\Currencies\Repositories\CurrencyRepository;
use Tasty\Domains\Currencies\Repositories\PairRepository;
use Tasty\Domains\Currencies\Services\ActualRateService;
use Tests\Tasty\Unit\UnitTastyTestCase;

class UpdatePairRateJobTest extends UnitTastyTestCase
{
    protected MockInterface $pairRepositoryMock;

    protected MockInterface $currencyRepositoryMock;

    protected MockInterface $actualRateServiceMock;

    public function testSuccessfulUpdate(): void
    {
        $pairEntity = $this->pairEntityFactory->make();
        $currencyEntities = [
            $this->currencyEntityFactory->make(
                code: $pairEntity->currencyFromCode,
                active: true,
            ), $this->currencyEntityFactory->make(
                code: $pairEntity->currencyToCode,
                active: true,
            ),
        ];
        $rateData = new ActualRateData(
            rate: (string) fake()->randomFloat(),
        );

        $this->mockGetPair($pairEntity);

        $this->mockGetCurrency($currencyEntities[0]);

        $this->mockGetCurrency($currencyEntities[1]);

        $this->mockGetActualRate($currencyEntities, $rateData);

        $this->pairRepositoryMock->shouldReceive('updatePairRate')
            ->withArgs([
                $pairEntity->currencyFromCode,
                $pairEntity->currencyToCode,
                $rateData->rate,
            ])
            ->andReturnUndefined()
            ->once();

        $job = new UpdatePairRateJob(
            currencyFromCode: $pairEntity->currencyFromCode,
            currencyToCode: $pairEntity->currencyToCode,
        );

        Event::fake();

        $job->handle(
            pairRepository: resolve(PairRepository::class),
            currencyRepository: resolve(CurrencyRepository::class),
            actualRateService: resolve(ActualRateService::class),
        );

        Event::assertDispatched(
            fn (PairUpdatedEvent $event) => $event->currencyFromCode === $pairEntity->currencyFromCode
                && $event->currencyToCode === $pairEntity->currencyToCode,
        );
    }

    public function testJobShouldBeUnique(): void
    {
        $job = new UpdatePairRateJob(
            currencyFromCode: fake()->currencyCode(),
            currencyToCode: fake()->currencyCode(),
        );

        $this->assertInstanceOf(ShouldBeUnique::class, $job);

        $this->assertIsInt($job->uniqueFor);
        $this->assertGreaterThan(0, $job->uniqueFor);

        $this->assertEquals(
            $job->currencyFromCode . ':' . $job->currencyToCode,
            $job->uniqueId(),
        );
    }

    public function testPairNotFoundException(): void
    {
        $pairEntity = $this->pairEntityFactory->make();

        $this->pairRepositoryMock->shouldReceive('getPair')
            ->withArgs([$pairEntity->currencyFromCode, $pairEntity->currencyToCode])
            ->andReturnNull()
            ->once();

        $job = new UpdatePairRateJob(
            currencyFromCode: $pairEntity->currencyFromCode,
            currencyToCode: $pairEntity->currencyToCode,
        );

        Event::fake();

        $this->expectException(PairNotFoundException::class);

        try {
            $job->handle(
                pairRepository: resolve(PairRepository::class),
                currencyRepository: resolve(CurrencyRepository::class),
                actualRateService: resolve(ActualRateService::class),
            );
        } finally {
            Event::assertNothingDispatched();
        }
    }

    public function testCurrencyNotFoundException(): void
    {
        $pairEntity = $this->pairEntityFactory->make();

        $this->mockGetPair($pairEntity);

        $this->currencyRepositoryMock->shouldReceive('getCurrency')
            ->withArgs([$pairEntity->currencyFromCode])
            ->andReturnNull()
            ->once();

        $job = new UpdatePairRateJob(
            currencyFromCode: $pairEntity->currencyFromCode,
            currencyToCode: $pairEntity->currencyToCode,
        );

        Event::fake();

        $this->expectException(CurrencyNotFoundException::class);

        try {
            $job->handle(
                pairRepository: resolve(PairRepository::class),
                currencyRepository: resolve(CurrencyRepository::class),
                actualRateService: resolve(ActualRateService::class),
            );
        } finally {
            Event::assertNothingDispatched();
        }
    }

    public function testCurrencyInactiveException(): void
    {
        $pairEntity = $this->pairEntityFactory->make();
        $currencyEntities = [
            $this->currencyEntityFactory->make(
                code: $pairEntity->currencyFromCode,
                active: false,
            ),
            $this->currencyEntityFactory->make(
                code: $pairEntity->currencyToCode,
                active: true,
            ),
        ];

        $this->mockGetPair($pairEntity);

        $this->currencyRepositoryMock->shouldReceive('getCurrency')
            ->withArgs([$pairEntity->currencyFromCode])
            ->andReturn($currencyEntities[0])
            ->once();

        $job = new UpdatePairRateJob(
            currencyFromCode: $pairEntity->currencyFromCode,
            currencyToCode: $pairEntity->currencyToCode,
        );

        Event::fake();

        $this->expectException(CurrencyNotActiveException::class);

        try {
            $job->handle(
                pairRepository: resolve(PairRepository::class),
                currencyRepository: resolve(CurrencyRepository::class),
                actualRateService: resolve(ActualRateService::class),
            );
        } finally {
            Event::assertNothingDispatched();
        }
    }

    public function testActualRateServiceError(): void
    {
        $pairEntity = $this->pairEntityFactory->make();
        $currencyEntities = [
            $this->currencyEntityFactory->make(
                code: $pairEntity->currencyFromCode,
                active: true,
            ),
            $this->currencyEntityFactory->make(
                code: $pairEntity->currencyToCode,
                active: true,
            ),
        ];

        $this->mockGetPair($pairEntity);

        $this->mockGetCurrency($currencyEntities[0]);

        $this->mockGetCurrency($currencyEntities[1]);

        $this->actualRateServiceMock->shouldReceive('getActualRate')
            ->withArgs([
                $currencyEntities[0],
                $currencyEntities[1],
            ])
            ->andThrow(RuntimeException::class)
            ->once();

        $job = new UpdatePairRateJob(
            currencyFromCode: $pairEntity->currencyFromCode,
            currencyToCode: $pairEntity->currencyToCode,
        );

        Event::fake();

        $this->expectException(RuntimeException::class);

        try {
            $job->handle(
                pairRepository: resolve(PairRepository::class),
                currencyRepository: resolve(CurrencyRepository::class),
                actualRateService: resolve(ActualRateService::class),
            );
        } finally {
            Event::assertNothingDispatched();
        }
    }

    public function testUpdatePairRateRepositoryException(): void
    {
        $pairEntity = $this->pairEntityFactory->make();
        $currencyEntities = [
            $this->currencyEntityFactory->make(
                code: $pairEntity->currencyFromCode,
                active: true,
            ),
            $this->currencyEntityFactory->make(
                code: $pairEntity->currencyToCode,
                active: true,
            ),
        ];
        $rateData = new ActualRateData(
            rate: (string) fake()->randomFloat(),
        );

        $this->mockGetPair($pairEntity);

        $this->mockGetCurrency($currencyEntities[0]);

        $this->mockGetCurrency($currencyEntities[1]);

        $this->mockGetActualRate($currencyEntities, $rateData);

        $this->pairRepositoryMock->shouldReceive('updatePairRate')
            ->withArgs([
                $pairEntity->currencyFromCode,
                $pairEntity->currencyToCode,
                $rateData->rate,
            ])
            ->andThrow(RepositoryException::class)
            ->once();

        $job = new UpdatePairRateJob(
            currencyFromCode: $pairEntity->currencyFromCode,
            currencyToCode: $pairEntity->currencyToCode,
        );

        Event::fake();

        $this->expectException(RepositoryException::class);

        try {
            $job->handle(
                pairRepository: resolve(PairRepository::class),
                currencyRepository: resolve(CurrencyRepository::class),
                actualRateService: resolve(ActualRateService::class),
            );
        } finally {
            Event::assertNothingDispatched();
        }
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->pairRepositoryMock = $this->mock(PairRepository::class);
        $this->currencyRepositoryMock = $this->mock(CurrencyRepository::class);
        $this->actualRateServiceMock = $this->mock(ActualRateService::class);
    }

    protected function mockGetPair(PairEntity $pairEntity): void
    {
        $this->pairRepositoryMock->shouldReceive('getPair')
            ->withArgs([$pairEntity->currencyFromCode, $pairEntity->currencyToCode])
            ->andReturn($pairEntity)
            ->once();
    }

    protected function mockGetCurrency(CurrencyEntity $currencyEntity): void
    {
        $this->currencyRepositoryMock->shouldReceive('getCurrency')
            ->withArgs([$currencyEntity->code])
            ->andReturn($currencyEntity)
            ->once();
    }

    protected function mockGetActualRate(
        array $currencyEntities,
        ActualRateData $actualRateData,
    ): void {
        $this->actualRateServiceMock->shouldReceive('getActualRate')
            ->withArgs([
                $currencyEntities[0],
                $currencyEntities[1],
            ])
            ->andReturn($actualRateData)
            ->once();
    }
}
