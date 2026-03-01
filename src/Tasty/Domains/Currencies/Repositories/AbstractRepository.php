<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Repositories;

use Psr\Log\LoggerInterface;
use Tasty\Core\Exceptions\UnexpectedException;
use Tasty\Core\Services\MathService;
use Tasty\Domains\Core\Repositories\AbstractRepository as BaseRepository;
use Tasty\Domains\Currencies\Enums\CurrencyTypeEnum;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;

abstract class AbstractRepository extends BaseRepository
{
    protected LoggerInterface $logger;

    public function __construct()
    {
        $this->logger = resolve(LoggerInterface::class);
    }

    /**
     * @throws RepositoryException
     * @throws UnexpectedException
     */
    public function getRoundRate(?string $rate, string $currencyCode): ?string
    {
        /** @var String $rate */
        if ($rate === null) {
            return null;
        } else {
            $currencyEntity = (new CurrencyRepository())->getCurrency(
                code: $currencyCode,
                withDeleted: true
            );

            if ($currencyEntity === null) {
                throw new UnexpectedException('Currency code "' . $currencyCode . '" not found');
            }

            return match ($currencyEntity->type) {
                CurrencyTypeEnum::Fiat => MathService::round(
                    $rate,
                    config('tasty.currencies.fiat.precision.internal')
                ),
                CurrencyTypeEnum::Crypto => MathService::round(
                    $rate,
                    config('tasty.currencies.crypto.precision.internal')
                ),
                CurrencyTypeEnum::Virtual => MathService::round(
                    $rate,
                    config('tasty.currencies.virtual.precision.internal')
                ),
            };
        }
    }
}
