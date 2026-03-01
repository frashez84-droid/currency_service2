<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Commands;

use Illuminate\Support\Arr;
use Tasty\Domains\Currencies\Actions\CreateCurrencyAction;
use Tasty\Domains\Currencies\Enums\CurrencyTypeEnum;
use Tasty\Domains\Currencies\Exceptions\CurrencyAlreadyExistsException;
use Throwable;

use function Laravel\Prompts\select;
use function Laravel\Prompts\text;

class CreateCurrencyCommand extends AbstractCommand
{
    protected $signature = 'app:create-currency';

    protected $description = 'Create a new currency';

    public function handle(CreateCurrencyAction $action): int
    {
        $currencyType = $this->getCurrencyType();
        $currencyCode = $this->getCurrencyCode(
            minLength: config('tasty.currencies.' . $currencyType->value . '.min_length')
        );

        try {
            $action->execute(
                currencyCode: $currencyCode,
                currencyType: $currencyType,
            );
        } catch (CurrencyAlreadyExistsException $exception) {
            $this->logger->debug('CreateCurrencyCommand failed', [
                'currencyCode' => $currencyCode,
                'currencyType' => $currencyType,
                'exception' => $exception,
            ]);

            $this->error($exception->getMessage());

            return self::FAILURE;
        } catch (Throwable $exception) {
            $this->logger->error('CreateCurrencyCommand failed', [
                'currencyCode' => $currencyCode,
                'currencyType' => $currencyType,
                'exception' => $exception,
            ]);

            report($exception);

            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info("Currency $currencyCode created");

        return self::SUCCESS;
    }

    protected function getCurrencyCode(int $minLength): string
    {
        return text(
            label: 'Enter the currency code',
            required: true,
            validate: fn (string $value) => match (true) {
                strlen($value) < $minLength => "The currency must be at least $minLength characters.",
                default => null
            },
        );
    }

    protected function getCurrencyType(): CurrencyTypeEnum
    {
        $value = select(
            label: 'Select the currency type',
            options: Arr::mapWithKeys(
                CurrencyTypeEnum::cases(),
                fn (CurrencyTypeEnum $type) => [
                    $type->value => $type->name,
                ],
            ),
        );

        return CurrencyTypeEnum::from($value);
    }
}
