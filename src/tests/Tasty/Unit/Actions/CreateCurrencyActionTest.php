<?php

declare(strict_types=1);

namespace Tests\Tasty\Unit\Actions;

use Illuminate\Support\Facades\Event;
use Mockery\MockInterface;
use Tasty\Domains\Currencies\Actions\CreateCurrencyAction;
use Tasty\Domains\Currencies\Enums\CurrencyTypeEnum;
use Tasty\Domains\Currencies\Events\CurrencyCreatedEvent;
use Tasty\Domains\Currencies\Exceptions\CurrencyAlreadyExistsException;
use Tasty\Domains\Currencies\Repositories\CurrencyRepository;
use Tests\Tasty\Unit\UnitTastyTestCase;

class CreateCurrencyActionTest extends UnitTastyTestCase
{
    protected MockInterface $currencyRepositoryMock;

    public function test(): void
    {
        $currencyCode = fake()->currencyCode();
        $currencyType = fake()->randomElement(CurrencyTypeEnum::cases());

        $this->currencyRepositoryMock
            ->shouldReceive('createCurrency')
            ->withArgs([$currencyCode, $currencyType])
            ->andReturnUndefined()
            ->once();

        $action = resolve(CreateCurrencyAction::class);

        Event::fake();

        $action->execute($currencyCode, $currencyType);

        Event::assertDispatched(
            fn (CurrencyCreatedEvent $event) => $event->currencyCode === $currencyCode,
        );
    }

    public function testCurrencyAlreadyExistsException(): void
    {
        $currencyCode = fake()->currencyCode();
        $currencyType = fake()->randomElement(CurrencyTypeEnum::cases());

        $this->currencyRepositoryMock
            ->shouldReceive('createCurrency')
            ->withArgs([$currencyCode, $currencyType])
            ->andThrow(CurrencyAlreadyExistsException::class)
            ->once();

        $action = resolve(CreateCurrencyAction::class);

        Event::fake();

        $this->expectException(CurrencyAlreadyExistsException::class);

        try {
            $action->execute($currencyCode, $currencyType);
        } finally {
            Event::assertNothingDispatched();
        }
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->currencyRepositoryMock = $this->mock(CurrencyRepository::class);
    }
}
