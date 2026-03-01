<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Commands;

use Psr\Log\LoggerInterface;
use Tasty\Domains\Currencies\Actions\SetStaticRateAction;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Repositories\CurrencyRepository;
use Throwable;

use function Laravel\Prompts\select;
use function Laravel\Prompts\text;

class SetStaticRateCommand extends AbstractCommand
{
    protected $signature = 'app:set-rate';

    protected $description = 'Set a static currency rate';

    public function __construct(
        protected LoggerInterface $logger,
        protected CurrencyRepository $currencyRepository,
    ) {
        parent::__construct($logger);
    }

    /**
     * @throws RepositoryException
     */
    public function handle(SetStaticRateAction $action): int
    {
        $currencies = $this->getCurrencies();
        $currencyFromCode = $this->getCurrencyFromCode($currencies);
        $currencyToCode = $this->getCurrencyToCode($currencies, $currencyFromCode);
        $rate = $this->getRate();

        try {
            $action->execute($currencyFromCode, $currencyToCode, $rate);
        } catch (Throwable $exception) {
            $this->logger->error('CreateCurrencyCommand failed', [
                'currencyCode' => $currencyFromCode,
                'currencyType' => $currencyToCode,
                'rate' => $rate,
                'exception' => $exception,
            ]);

            report($exception);

            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info("The currency rate is set");

        return self::SUCCESS;
    }

    /**
     * @throws RepositoryException
     */
    protected function getCurrencies(): array
    {
        $currencyEntities = $this->currencyRepository->getCurrencies();
        $currencies = [];

        foreach ($currencyEntities as $currencyEntity) {
            if ($currencyEntity->active) {
                $currencies[] = $currencyEntity->code;
            }
        }

        return $currencies;
    }

    protected function getCurrencyFromCode(array $currencies): string
    {
        return (string) select(
            label: 'Select the currency code from',
            options: $currencies,
        );
    }

    protected function getCurrencyToCode(array $currencies, string $currencyFromCode): string
    {
        $key = array_search($currencyFromCode, $currencies, true);

        if ($key !== false) {
            array_splice($currencies, (int) $key, 1);
        }

        return (string) select(
            label: 'Select the currency code to',
            options: $currencies,
        );
    }

    protected function getRate(): ?string
    {
        $value = text(
            label: 'Enter the currency rate',
            validate: fn (string $value) => match (true) {
                (! is_numeric($value) && $value !== '' ) => "Not number",
                default => null
            },
        );

        return $value === '' ? null : $value;
    }
}
