<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Factories;

use DateTime;
use Tasty\Domains\Currencies\Entities\PairEntity;

class PairEntityFactory
{
    public function make(
        ?string $currencyFromCode = null,
        ?string $currencyToCode = null,
        ?string $rate = null,
        ?DateTime $updatedAt = null,
        ?bool $deleted = false,
    ): PairEntity {
        return new PairEntity(
            currencyFromCode: $currencyFromCode ?? fake()->unique()->currencyCode(),
            currencyToCode: $currencyToCode ?? fake()->unique()->currencyCode(),
            rate: $rate ?? (string) fake()->randomFloat(),
            updatedAt: $updatedAt ?? fake()->dateTime(),
            deletedAt: match ($deleted) {
                false => null,
                true => fake()->dateTime(),
                null => fake()->boolean() ? fake()->dateTime() : null,
            },
        );
    }
}
