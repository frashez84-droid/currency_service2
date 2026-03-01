<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Factories;

use Tasty\Domains\Currencies\Entities\CurrencyEntity;
use Tasty\Domains\Currencies\Enums\CurrencyTypeEnum;

class CurrencyEntityFactory
{
    public function make(
        ?string $code = null,
        ?CurrencyTypeEnum $type = null,
        ?bool $active = null,
        ?bool $deleted = false,
    ): CurrencyEntity {
        return new CurrencyEntity(
            code: $code ?? fake()->unique()->currencyCode(),
            type: $type ?? fake()->randomElement(CurrencyTypeEnum::cases()),
            active: $active ?? fake()->boolean(),
            deletedAt: match ($deleted) {
                false => null,
                true => fake()->dateTime(),
                null => fake()->boolean() ? fake()->dateTime() : null,
            },
        );
    }
}
