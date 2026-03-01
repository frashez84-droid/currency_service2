<?php

declare(strict_types=1);

namespace Tests\Tasty\Unit\Commands;

use Laravel\Prompts\Prompt;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tasty\Domains\Currencies\Actions\CreateCurrencyAction;
use Tasty\Domains\Currencies\Commands\CreateCurrencyCommand;
use Tasty\Domains\Currencies\Enums\CurrencyTypeEnum;
use Tasty\Domains\Currencies\Exceptions\CurrencyAlreadyExistsException;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tests\Tasty\Unit\UnitTastyTestCase;
use ValueError;

class CreateCurrencyCommandTest extends UnitTastyTestCase
{
    public static function exceptionsDataProvider(): array
    {
        return [
            'Currency already exists' => [CurrencyAlreadyExistsException::class],
            'Repository exception' => [RepositoryException::class],
            'Runtime exception' => [RuntimeException::class],
        ];
    }

    public function test(): void
    {
        $currencyType = fake()->randomElement(CurrencyTypeEnum::cases());
        $currencyCode = $this->getRandomCurrencyCode($currencyType);

        $this->mock(CreateCurrencyAction::class)
            ->shouldReceive('execute')
            ->withArgs([
                $currencyCode,
                $currencyType,
            ])
            ->andReturnUndefined()
            ->once();

        /** @phpstan-ignore-next-line */
        $this->artisan(CreateCurrencyCommand::class)
            ->expectsQuestion('Select the currency type', $currencyType->value)
            ->expectsQuestion('Enter the currency code', $currencyCode)
            ->expectsOutput("Currency $currencyCode created")
            ->assertSuccessful();
    }

    #[DataProvider('exceptionsDataProvider')]
    public function testExceptions(string $exception): void
    {
        $currencyType = fake()->randomElement(CurrencyTypeEnum::cases());
        $currencyCode = $this->getRandomCurrencyCode($currencyType);
        $errorMessage = fake()->sentence();

        $this->mock(CreateCurrencyAction::class)
            ->shouldReceive('execute')
            ->withArgs([
                $currencyCode,
                $currencyType,
            ])
            ->andThrow($exception, $errorMessage)
            ->once();

        /** @phpstan-ignore-next-line */
        $this->artisan(CreateCurrencyCommand::class)
            ->expectsQuestion('Select the currency type', $currencyType->value)
            ->expectsQuestion('Enter the currency code', $currencyCode)
            ->expectsOutput($errorMessage)
            ->assertFailed();
    }

    public function testEmptyCurrencyCode(): void
    {
        $currencyType = fake()->randomElement(CurrencyTypeEnum::cases());
        $currencyCode = $this->getRandomCurrencyCode($currencyType);

        $this->mock(CreateCurrencyAction::class)
            ->shouldReceive('execute');

        /** @phpstan-ignore-next-line */
        $this->artisan(CreateCurrencyCommand::class)
            ->expectsQuestion('Select the currency type', $currencyType->value)
            ->expectsQuestion('Enter the currency code', '')
            ->expectsQuestion('Enter the currency code', $currencyCode)
            ->assertSuccessful();
    }

    public function testInvalidCurrencyType(): void
    {
        $currencyCode = fake()->currencyCode();

        $this->expectException(ValueError::class);

        /** @phpstan-ignore-next-line */
        $this->artisan(CreateCurrencyCommand::class)
            ->expectsQuestion('Select the currency type', 'invalid')
            ->expectsQuestion('Enter the currency code', $currencyCode);
    }

    protected function setUp(): void
    {
        parent::setUp();

        //To make text and select testing from the Prompts package work.
        // More details: https://github.com/laravel/prompts/issues/39
        Prompt::fallbackWhen(true);
    }
}
