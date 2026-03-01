<?php

declare(strict_types=1);

namespace Tests\Tasty\Unit\Actions;

use Illuminate\Support\Facades\Event;
use Mockery\MockInterface;
use Tasty\Domains\Currencies\Actions\DeleteCurrencyAction;
use Tasty\Domains\Currencies\Events\CurrencyDeletedEvent;
use Tasty\Domains\Currencies\Exceptions\CurrencyNotFoundException;
use Tasty\Domains\Currencies\Exceptions\InvalidStateTransitionException;
use Tasty\Domains\Currencies\Repositories\CurrencyRepository;
use Tests\Tasty\Unit\UnitTastyTestCase;

class DeleteCurrencyActionTest extends UnitTastyTestCase
{
    protected MockInterface $currencyRepositoryMock;

    public function testDeleteInactive(): void
    {
        $currencyEntity = $this->currencyEntityFactory->make(
            active: false,
        );

        $this->currencyRepositoryMock
            ->shouldReceive('getCurrency')
            ->withArgs([$currencyEntity->code])
            ->andReturn($currencyEntity)
            ->once();

        $this->currencyRepositoryMock
            ->shouldReceive('deleteCurrency')
            ->withArgs([$currencyEntity->code])
            ->andReturnUndefined()
            ->once();

        $action = resolve(DeleteCurrencyAction::class);

        Event::fake();

        $action->execute($currencyEntity->code);

        Event::assertDispatched(
            fn (CurrencyDeletedEvent $event) => $event->currencyCode === $currencyEntity->code,
        );
    }

    public function testDeleteActive(): void
    {
        $currencyEntity = $this->currencyEntityFactory->make(
            active: true,
        );

        $this->currencyRepositoryMock
            ->shouldReceive('getCurrency')
            ->withArgs([$currencyEntity->code])
            ->andReturn($currencyEntity)
            ->once();

        $action = resolve(DeleteCurrencyAction::class);

        Event::fake();

        $this->expectException(InvalidStateTransitionException::class);

        $action->execute($currencyEntity->code);

        Event::assertNothingDispatched();
    }

    public function testDeleteDeleted(): void
    {
        $currencyCode = fake()->currencyCode();

        $this->currencyRepositoryMock
            ->shouldReceive('getCurrency')
            ->withArgs([$currencyCode])
            ->andReturnNull()
            ->once();

        $action = resolve(DeleteCurrencyAction::class);

        Event::fake();

        $this->expectException(CurrencyNotFoundException::class);

        $action->execute($currencyCode);

        Event::assertNothingDispatched();
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->currencyRepositoryMock = $this->mock(CurrencyRepository::class);
    }
}
