<?php

declare(strict_types=1);

namespace Tests\Tasty\Unit\Commands;

use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tasty\Domains\Currencies\Actions\SetStaticRateAction;
use Tasty\Domains\Currencies\Commands\SetStaticRateCommand;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Models\CurrencyModel;
use Tests\Tasty\Unit\UnitTastyTestCase;

class SetStaticRateCommandTest extends UnitTastyTestCase
{
    public function testSuccess(): void
    {
        /** @var CurrencyModel $currencyFromModel */
        $currencyFromModel = CurrencyModel::factory()->active()->create();
        /** @var CurrencyModel $currencyToModel */
        $currencyToModel = CurrencyModel::factory()->active()->create();
        $rate = (string) fake()->randomFloat();

        $this->mock(SetStaticRateAction::class)
            ->shouldReceive('execute')
            ->withArgs([
                $currencyFromModel->code,
                $currencyToModel->code,
                $rate,
            ])
            ->andReturnUndefined()
            ->once();

        /** @phpstan-ignore-next-line */
        $this->artisan(SetStaticRateCommand::class)
            ->expectsQuestion('Select the currency code from', $currencyFromModel->code)
            ->expectsQuestion('Select the currency code to', $currencyToModel->code)
            ->expectsQuestion('Enter the currency rate', $rate)
            ->expectsOutput("The currency rate is set")
            ->assertSuccessful();
    }

    public static function exceptionsDataProvider(): array
    {
        return [
            'Repository exception' => [RepositoryException::class],
            'Runtime exception' => [RuntimeException::class],
        ];
    }

    #[DataProvider('exceptionsDataProvider')]
    public function testExceptions(string $exception): void
    {
        /** @var CurrencyModel $currencyFromModel */
        $currencyFromModel = CurrencyModel::factory()->active()->create();
        /** @var CurrencyModel $currencyToModel */
        $currencyToModel = CurrencyModel::factory()->active()->create();
        $rate = (string) fake()->randomFloat();
        $errorMessage = fake()->sentence();

        $this->mock(SetStaticRateAction::class)
            ->shouldReceive('execute')
            ->withArgs([
                $currencyFromModel->code,
                $currencyToModel->code,
                $rate,
            ])
            ->andThrow($exception, $errorMessage)
            ->once();

        /** @phpstan-ignore-next-line */
        $this->artisan(SetStaticRateCommand::class)
            ->expectsQuestion('Select the currency code from', $currencyFromModel->code)
            ->expectsQuestion('Select the currency code to', $currencyToModel->code)
            ->expectsQuestion('Enter the currency rate', $rate)
            ->expectsOutput($errorMessage)
            ->assertFailed();
    }

    public function testNotNumberRate(): void
    {
        /** @var CurrencyModel $currencyFromModel */
        $currencyFromModel = CurrencyModel::factory()->active()->create();
        /** @var CurrencyModel $currencyToModel */
        $currencyToModel = CurrencyModel::factory()->active()->create();
        $rate = (string) fake()->randomFloat();

        $this->mock(SetStaticRateAction::class)
            ->shouldReceive('execute')
            ->withArgs([
                $currencyFromModel->code,
                $currencyToModel->code,
                $rate,
            ])
            ->andReturnUndefined()
            ->once();

        /** @phpstan-ignore-next-line */
        $this->artisan(SetStaticRateCommand::class)
            ->expectsQuestion('Select the currency code from', $currencyFromModel->code)
            ->expectsQuestion('Select the currency code to', $currencyToModel->code)
            ->expectsQuestion('Enter the currency rate', 'error input')
            ->expectsQuestion('Enter the currency rate', $rate)
            ->expectsOutput("The currency rate is set")
            ->assertSuccessful();
    }
}
