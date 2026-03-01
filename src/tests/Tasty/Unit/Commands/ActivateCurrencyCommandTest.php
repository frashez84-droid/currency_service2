<?php

declare(strict_types=1);

namespace Tests\Tasty\Unit\Commands;

use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tasty\Domains\Currencies\Actions\ActivateCurrencyAction;
use Tasty\Domains\Currencies\Commands\ActivateCurrencyCommand;
use Tasty\Domains\Currencies\Exceptions\CurrencyNotFoundException;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tests\Tasty\Unit\UnitTastyTestCase;

class ActivateCurrencyCommandTest extends UnitTastyTestCase
{
    public static function exceptionsDataProvider(): array
    {
        return [
            'Currency not found' => [CurrencyNotFoundException::class],
            'Repository exception' => [RepositoryException::class],
            'Runtime exception' => [RuntimeException::class],
        ];
    }

    public function test(): void
    {
        $currencyCode = fake()->currencyCode();

        $this->mock(ActivateCurrencyAction::class)
            ->shouldReceive('execute')
            ->withArgs([$currencyCode])
            ->andReturnUndefined()
            ->once();

        /** @phpstan-ignore-next-line */
        $this->artisan(ActivateCurrencyCommand::class, [
            'code' => $currencyCode,
        ])
            ->expectsOutput("Currency $currencyCode activated")
            ->assertSuccessful();
    }

    #[DataProvider('exceptionsDataProvider')]
    public function testExceptions(string $exception): void
    {
        $currencyCode = fake()->currencyCode();
        $errorMessage = fake()->sentence();

        $this->mock(ActivateCurrencyAction::class)
            ->shouldReceive('execute')
            ->withArgs([$currencyCode])
            ->andThrow($exception, $errorMessage)
            ->once();

        /** @phpstan-ignore-next-line */
        $this->artisan(ActivateCurrencyCommand::class, [
            'code' => $currencyCode,
        ])
            ->expectsOutput($errorMessage)
            ->assertFailed();
    }
}
