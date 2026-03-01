<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Entities;

use DateTime;

class PairEntity extends AbstractEntity
{
    public function __construct(
        public string $currencyFromCode,
        public string $currencyToCode,
        public ?string $rate,
        public ?DateTime $updatedAt,
        public ?DateTime $deletedAt,
    ) {
    }
}
