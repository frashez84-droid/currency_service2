<?php

declare(strict_types=1);

namespace Tests\Tasty\Unit\Listeners;

use Illuminate\Support\Facades\Queue;
use Mockery\MockInterface;
use Tasty\Domains\Currencies\Events\CurrencyActivatedEvent;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Jobs\UpdatePairRateJob;
use Tasty\Domains\Currencies\Listeners\UpdateCurrencyActivePairsRateListener;
use Tasty\Domains\Currencies\Repositories\PairRepository;
use Tests\Tasty\Unit\UnitTastyTestCase;

class UpdateCurrencyActivePairsRateListenerTest extends UnitTastyTestCase
{
    protected MockInterface $pairRepositoryMock;

    public function testSuccessfulUpdate(): void
    {
        $currencyCode = fake()->currencyCode();

        $pairs = [
            $this->pairEntityFactory->make(),
            $this->pairEntityFactory->make(),
        ];

        $this->pairRepositoryMock
            ->shouldReceive('getPairsByCurrency')
            ->withArgs([
                $currencyCode,
                true, // onlyActive
            ])
            ->andReturn($pairs);

        $event = new CurrencyActivatedEvent($currencyCode);

        $listener = resolve(UpdateCurrencyActivePairsRateListener::class);

        Queue::fake();

        $listener->handle($event);

        Queue::assertPushed(UpdatePairRateJob::class, 2);
        Queue::assertPushed(
            fn (UpdatePairRateJob $job) => $job->currencyFromCode === $pairs[0]->currencyFromCode
            && $job->currencyToCode === $pairs[0]->currencyToCode,
        );
        Queue::assertPushed(
            fn (UpdatePairRateJob $job) => $job->currencyFromCode === $pairs[1]->currencyFromCode
            && $job->currencyToCode === $pairs[1]->currencyToCode,
        );
    }

    public function testEmptyPairs(): void
    {
        $currencyCode = fake()->currencyCode();

        $this->pairRepositoryMock
            ->shouldReceive('getPairsByCurrency')
            ->withArgs([
                $currencyCode,
                true, // onlyActive
            ])
            ->andReturn([]);

        $event = new CurrencyActivatedEvent($currencyCode);

        $listener = resolve(UpdateCurrencyActivePairsRateListener::class);

        Queue::fake();

        $listener->handle($event);

        Queue::assertNothingPushed();
    }

    public function testRepositoryException(): void
    {
        $currencyCode = fake()->currencyCode();

        $this->pairRepositoryMock
            ->shouldReceive('getPairsByCurrency')
            ->withArgs([
                $currencyCode,
                true, // onlyActive
            ])
            ->andThrow(RepositoryException::class);

        $event = new CurrencyActivatedEvent($currencyCode);

        $listener = resolve(UpdateCurrencyActivePairsRateListener::class);

        Queue::fake();

        try {
            $listener->handle($event);
        } catch (RepositoryException) {
            Queue::assertNothingPushed();
        }
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->pairRepositoryMock = $this->mock(PairRepository::class);
    }
}
