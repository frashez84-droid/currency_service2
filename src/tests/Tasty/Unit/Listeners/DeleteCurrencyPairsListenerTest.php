<?php

declare(strict_types=1);

namespace Tests\Tasty\Unit\Listeners;

use Illuminate\Support\Facades\Event;
use Mockery\MockInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use Tasty\Domains\Currencies\Events\CurrencyDeletedEvent;
use Tasty\Domains\Currencies\Events\PairDeletedEvent;
use Tasty\Domains\Currencies\Factories\PairEntityFactory;
use Tasty\Domains\Currencies\Listeners\DeleteCurrencyPairsListener;
use Tasty\Domains\Currencies\Repositories\PairRepository;
use Tests\Tasty\Unit\UnitTastyTestCase;

class DeleteCurrencyPairsListenerTest extends UnitTastyTestCase
{
    protected MockInterface $pairRepositoryMock;

    public static function dataProviderForTestDoNothing(): array
    {
        return [
            'No pairs' => [
                fn (string $currencyCode) => [],
            ],
            'Deleted pairs' => [
                fn (string $currencyCode, PairEntityFactory $pairEntityFactory) => [
                    $pairEntityFactory->make(
                        currencyFromCode: $currencyCode,
                        deleted: true,
                    ),
                    $pairEntityFactory->make(
                        currencyToCode: $currencyCode,
                        deleted: true,
                    ),
                ],
            ],
        ];
    }

    public function test(): void
    {
        $event = new CurrencyDeletedEvent(fake()->unique()->currencyCode());

        $pairEntities = [
            $this->pairEntityFactory->make(currencyFromCode: $event->currencyCode),
            $this->pairEntityFactory->make(currencyToCode: $event->currencyCode),
        ];

        $this->pairRepositoryMock
            ->shouldReceive('getPairsByCurrency')
            ->withArgs([$event->currencyCode])
            ->andReturn($pairEntities)
            ->once();

        $this->pairRepositoryMock
            ->shouldReceive('deletePair')
            ->withArgs([$pairEntities[0]->currencyFromCode, $pairEntities[0]->currencyToCode])
            ->andReturnUndefined()
            ->once();

        $this->pairRepositoryMock
            ->shouldReceive('deletePair')
            ->withArgs([$pairEntities[1]->currencyFromCode, $pairEntities[1]->currencyToCode])
            ->andReturnUndefined()
            ->once();

        $listener = resolve(DeleteCurrencyPairsListener::class);

        Event::fake();

        $listener->handle($event);

        Event::assertDispatchedTimes(PairDeletedEvent::class, 2);
    }

    #[DataProvider('dataProviderForTestDoNothing')]
    public function testDoNothing(callable $pairEntitiesFactory): void
    {
        $event = new CurrencyDeletedEvent(fake()->unique()->currencyCode());

        $pairEntities = $pairEntitiesFactory($event->currencyCode, $this->pairEntityFactory);

        $this->pairRepositoryMock
            ->shouldReceive('getPairsByCurrency')
            ->withArgs([$event->currencyCode])
            ->andReturn($pairEntities)
            ->once();

        $listener = resolve(DeleteCurrencyPairsListener::class);

        Event::fake();

        $listener->handle($event);

        Event::assertNothingDispatched();
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->pairRepositoryMock = $this->mock(PairRepository::class);
    }
}
