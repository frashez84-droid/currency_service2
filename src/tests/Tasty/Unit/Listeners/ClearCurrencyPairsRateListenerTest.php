<?php

declare(strict_types=1);

namespace Tests\Tasty\Unit\Listeners;

use Illuminate\Support\Facades\Event;
use Mockery\MockInterface;
use Tasty\Domains\Currencies\Events\CurrencyDeactivatedEvent;
use Tasty\Domains\Currencies\Events\PairUpdatedEvent;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Listeners\ClearCurrencyPairsRateListener;
use Tasty\Domains\Currencies\Repositories\PairRepository;
use Tests\Tasty\Unit\UnitTastyTestCase;

class ClearCurrencyPairsRateListenerTest extends UnitTastyTestCase
{
    protected MockInterface $pairRepositoryMock;

    /**
     * @throws RepositoryException
     */
    public function testSuccessfulClear(): void
    {
        $currencyCode = fake()->currencyCode();

        $pairs = [
            $this->pairEntityFactory->make(deleted: true),
            $this->pairEntityFactory->make(),
        ];

        $event = new CurrencyDeactivatedEvent($currencyCode);

        $this->pairRepositoryMock
            ->shouldReceive('getPairsByCurrency')
            ->withArgs([
                $currencyCode,
                false, // onlyActive
                true, // withDeleted
            ])
            ->andReturn($pairs);

        $this->pairRepositoryMock
            ->shouldReceive('updatePairRate')
            ->withArgs([
                $pairs[0]->currencyFromCode,
                $pairs[0]->currencyToCode,
                null, // rate
                true,
            ]);

        $this->pairRepositoryMock
            ->shouldReceive('updatePairRate')
            ->withArgs([
                $pairs[1]->currencyFromCode,
                $pairs[1]->currencyToCode,
                null, // rate
                true,
            ]);

        /** @var ClearCurrencyPairsRateListener $listener */
        $listener = resolve(ClearCurrencyPairsRateListener::class);

        Event::fake();

        $listener->handle($event);

        Event::assertDispatched(PairUpdatedEvent::class, 2);
        Event::assertDispatched(
            fn (PairUpdatedEvent $event) => $event->currencyFromCode === $pairs[0]->currencyFromCode
                && $event->currencyToCode === $pairs[0]->currencyToCode,
        );
        Event::assertDispatched(
            fn (PairUpdatedEvent $event) => $event->currencyFromCode === $pairs[1]->currencyFromCode
                && $event->currencyToCode === $pairs[1]->currencyToCode,
        );
    }

    /**
     * @throws RepositoryException
     */
    public function testEmptyPairs(): void
    {
        $currencyCode = fake()->currencyCode();

        $event = new CurrencyDeactivatedEvent($currencyCode);

        $this->pairRepositoryMock
            ->shouldReceive('getPairsByCurrency')
            ->withArgs([
                $currencyCode,
                false, // onlyActive
                true, // withDeleted
            ])
            ->andReturn([]);

        /** @var ClearCurrencyPairsRateListener $listener */
        $listener = resolve(ClearCurrencyPairsRateListener::class);

        Event::fake();

        $listener->handle($event);

        Event::assertNothingDispatched();
    }

    public function testGetPairsRepositoryException(): void
    {
        $currencyCode = fake()->currencyCode();

        $event = new CurrencyDeactivatedEvent($currencyCode);

        $this->pairRepositoryMock
            ->shouldReceive('getPairsByCurrency')
            ->withArgs([
                $currencyCode,
                false, // onlyActive
                true, // withDeleted
            ])
            ->andThrow(RepositoryException::class);

        /** @var ClearCurrencyPairsRateListener $listener */
        $listener = resolve(ClearCurrencyPairsRateListener::class);

        Event::fake();

        $this->expectException(RepositoryException::class);

        try {
            $listener->handle($event);
        } finally {
            Event::assertNothingDispatched();
        }
    }

    public function testUpdateRateRepositoryException(): void
    {
        $currencyCode = fake()->currencyCode();

        $pair = $this->pairEntityFactory->make(deleted: null);

        $event = new CurrencyDeactivatedEvent($currencyCode);

        $this->pairRepositoryMock
            ->shouldReceive('getPairsByCurrency')
            ->andReturn([$pair]);

        $this->pairRepositoryMock
            ->shouldReceive('updatePairRate')
            ->withArgs([
                $pair->currencyFromCode,
                $pair->currencyToCode,
                null, // rate
                true,
            ])
            ->andThrow(RepositoryException::class);

        /** @var ClearCurrencyPairsRateListener $listener */
        $listener = resolve(ClearCurrencyPairsRateListener::class);

        Event::fake();

        $this->expectException(RepositoryException::class);

        try {
            $listener->handle($event);
        } finally {
            Event::assertNothingDispatched();
        }
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->pairRepositoryMock = $this->mock(PairRepository::class);
    }
}
