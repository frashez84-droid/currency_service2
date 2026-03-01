<?php

declare(strict_types=1);

namespace Tests\Tasty\Unit\Listeners;

use Illuminate\Support\Facades\Event;
use Mockery\MockInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use Tasty\Domains\Currencies\Events\CurrencyCreatedEvent;
use Tasty\Domains\Currencies\Events\CurrencyRestoredEvent;
use Tasty\Domains\Currencies\Events\PairCreatedEvent;
use Tasty\Domains\Currencies\Events\PairRestoredEvent;
use Tasty\Domains\Currencies\Exceptions\CurrencyNotFoundException;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Listeners\CreateCurrencyPairsListener;
use Tasty\Domains\Currencies\Repositories\CurrencyRepository;
use Tasty\Domains\Currencies\Repositories\PairRepository;
use Tests\Tasty\Unit\UnitTastyTestCase;

class CreateCurrencyPairsListenerTest extends UnitTastyTestCase
{
    protected MockInterface $currencyRepositoryMock;

    protected MockInterface $pairRepositoryMock;

    public static function dataProvider(): array
    {
        return [
            'Currency Created' => [CurrencyCreatedEvent::class],
            'Currency Restored' => [CurrencyRestoredEvent::class],
        ];
    }

    #[DataProvider('dataProvider')]
    public function testSkip(string $eventClass): void
    {
        /** @var CurrencyCreatedEvent|CurrencyRestoredEvent $event */
        $event = new $eventClass(
            currencyCode: fake()->unique()->currencyCode(),
        );

        $currencyEntities = [
            $this->currencyEntityFactory->make(code: $event->currencyCode),
            $this->currencyEntityFactory->make(),
            $this->currencyEntityFactory->make(),
        ];

        $this->currencyRepositoryMock
            ->shouldReceive('getCurrencies')
            ->withArgs([])
            ->andReturn($currencyEntities)
            ->once();

        $this->pairRepositoryMock
            ->shouldReceive('getPair')
            ->withArgs([
                $currencyEntities[0]->code,
                $currencyEntities[1]->code,
                true,
            ])
            ->andReturn($this->pairEntityFactory->make(
                currencyFromCode: $currencyEntities[0]->code,
                currencyToCode: $currencyEntities[1]->code,
            ))
            ->once();

        $this->pairRepositoryMock
            ->shouldReceive('getPair')
            ->withArgs([
                $currencyEntities[0]->code,
                $currencyEntities[2]->code,
                true,
            ])
            ->andReturnNull()
            ->once();

        $this->pairRepositoryMock
            ->shouldReceive('getPair')
            ->withArgs([
                $currencyEntities[2]->code,
                $currencyEntities[0]->code,
                true,
            ])
            ->andReturn($this->pairEntityFactory->make(
                currencyFromCode: $currencyEntities[2]->code,
                currencyToCode: $currencyEntities[0]->code,
            ))
            ->once();

        $listener = resolve(CreateCurrencyPairsListener::class);

        Event::fake();

        $listener->handle($event);

        Event::assertNothingDispatched();
    }

    #[DataProvider('dataProvider')]
    public function testNew(string $eventClass): void
    {
        /** @var CurrencyCreatedEvent|CurrencyRestoredEvent $event */
        $event = new $eventClass(
            currencyCode: fake()->unique()->currencyCode(),
        );

        $currencyEntities = [
            $this->currencyEntityFactory->make(code: $event->currencyCode),
            $this->currencyEntityFactory->make(),
        ];

        $this->currencyRepositoryMock
            ->shouldReceive('getCurrencies')
            ->withArgs([])
            ->andReturn($currencyEntities)
            ->once();

        $this->pairRepositoryMock
            ->shouldReceive('getPair')
            ->withArgs([
                $currencyEntities[0]->code,
                $currencyEntities[1]->code,
                true,
            ])
            ->andReturnNull()
            ->once();

        $this->pairRepositoryMock
            ->shouldReceive('getPair')
            ->withArgs([
                $currencyEntities[1]->code,
                $currencyEntities[0]->code,
                true,
            ])
            ->andReturnNull()
            ->once();

        $this->pairRepositoryMock
            ->shouldReceive('createPair')
            ->withArgs([
                $currencyEntities[0]->code,
                $currencyEntities[1]->code,
            ])
            ->andReturnUndefined()
            ->once();

        $listener = resolve(CreateCurrencyPairsListener::class);

        Event::fake();

        $listener->handle($event);

        Event::assertDispatched(
            fn (PairCreatedEvent $event) => $event->currencyFromCode === $currencyEntities[0]->code
                && $event->currencyToCode === $currencyEntities[1]->code,
        );
        Event::assertNotDispatched(PairRestoredEvent::class);
    }

    #[DataProvider('dataProvider')]
    public function testDeleted(string $eventClass): void
    {
        /** @var CurrencyCreatedEvent|CurrencyRestoredEvent $event */
        $event = new $eventClass(
            currencyCode: fake()->unique()->currencyCode(),
        );

        $currencyEntities = [
            $this->currencyEntityFactory->make(code: $event->currencyCode),
            $this->currencyEntityFactory->make(),
            $this->currencyEntityFactory->make(),
        ];

        $this->currencyRepositoryMock
            ->shouldReceive('getCurrencies')
            ->withArgs([])
            ->andReturn($currencyEntities)
            ->once();

        $this->pairRepositoryMock
            ->shouldReceive('getPair')
            ->withArgs([
                $currencyEntities[0]->code,
                $currencyEntities[1]->code,
                true,
            ])
            ->andReturn($this->pairEntityFactory->make(
                currencyFromCode: $currencyEntities[0]->code,
                currencyToCode: $currencyEntities[1]->code,
                deleted: true,
            ))
            ->once();

        $this->pairRepositoryMock
            ->shouldReceive('restorePair')
            ->withArgs([
                $currencyEntities[0]->code,
                $currencyEntities[1]->code,
            ])
            ->andReturnUndefined()
            ->once();

        $this->pairRepositoryMock
            ->shouldReceive('getPair')
            ->withArgs([
                $currencyEntities[0]->code,
                $currencyEntities[2]->code,
                true,
            ])
            ->andReturnNull()
            ->once();

        $this->pairRepositoryMock
            ->shouldReceive('getPair')
            ->withArgs([
                $currencyEntities[2]->code,
                $currencyEntities[0]->code,
                true,
            ])
            ->andReturn($this->pairEntityFactory->make(
                currencyFromCode: $currencyEntities[2]->code,
                currencyToCode: $currencyEntities[0]->code,
                deleted: true,
            ))
            ->once();

        $this->pairRepositoryMock
            ->shouldReceive('restorePair')
            ->withArgs([
                $currencyEntities[2]->code,
                $currencyEntities[0]->code,
            ])
            ->andReturnUndefined()
            ->once();

        $listener = resolve(CreateCurrencyPairsListener::class);

        Event::fake();

        $listener->handle($event);

        Event::assertDispatched(
            fn (PairRestoredEvent $event) => $event->currencyFromCode === $currencyEntities[0]->code
                && $event->currencyToCode === $currencyEntities[1]->code,
        );
        Event::assertNotDispatched(PairCreatedEvent::class);
    }

    #[DataProvider('dataProvider')]
    public function testCurrencyRepositoryException(string $eventClass): void
    {
        /** @var CurrencyCreatedEvent|CurrencyRestoredEvent $event */
        $event = new $eventClass(
            currencyCode: fake()->currencyCode(),
        );

        $this->currencyRepositoryMock
            ->shouldReceive('getCurrencies')
            ->withArgs([])
            ->andThrow(RepositoryException::class)
            ->once();

        $listener = resolve(CreateCurrencyPairsListener::class);

        Event::fake();

        $this->expectException(RepositoryException::class);

        try {
            $listener->handle($event);
        } finally {
            Event::assertNothingDispatched();
        }
    }

    #[DataProvider('dataProvider')]
    public function testPairRepositoryException(string $eventClass): void
    {
        /** @var CurrencyCreatedEvent|CurrencyRestoredEvent $event */
        $event = new $eventClass(
            currencyCode: fake()->currencyCode(),
        );

        $currencyEntities = [
            $this->currencyEntityFactory->make(code: $event->currencyCode),
            $this->currencyEntityFactory->make(),
        ];

        $this->currencyRepositoryMock
            ->shouldReceive('getCurrencies')
            ->withArgs([])
            ->andReturn($currencyEntities)
            ->once();

        $this->pairRepositoryMock
            ->shouldReceive('getPair')
            ->withArgs([
                $currencyEntities[0]->code,
                $currencyEntities[1]->code,
                true,
            ])
            ->andThrow(RepositoryException::class)
            ->once();

        $listener = resolve(CreateCurrencyPairsListener::class);

        Event::fake();

        $this->expectException(RepositoryException::class);

        try {
            $listener->handle($event);
        } finally {
            Event::assertNothingDispatched();
        }
    }

    #[DataProvider('dataProvider')]
    public function testCurrencyNotFoundException(string $eventClass): void
    {
        /** @var CurrencyCreatedEvent|CurrencyRestoredEvent $event */
        $event = new $eventClass(
            currencyCode: fake()->currencyCode(),
        );

        $currencyEntities = [
            $this->currencyEntityFactory->make(),
            $this->currencyEntityFactory->make(),
        ];

        $this->currencyRepositoryMock
            ->shouldReceive('getCurrencies')
            ->withArgs([])
            ->andReturn($currencyEntities)
            ->once();

        $listener = resolve(CreateCurrencyPairsListener::class);

        Event::fake();

        $this->expectException(CurrencyNotFoundException::class);

        try {
            $listener->handle($event);
        } finally {
            Event::assertNothingDispatched();
        }
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->currencyRepositoryMock = $this->mock(CurrencyRepository::class);
        $this->pairRepositoryMock = $this->mock(PairRepository::class);
    }
}
