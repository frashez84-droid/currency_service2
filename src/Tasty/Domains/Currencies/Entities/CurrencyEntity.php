<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Entities;

use DateTime;
use Tasty\Domains\Currencies\Enums\CurrencyTypeEnum;

class CurrencyEntity extends AbstractEntity
{
    public function __construct(
        public string $code,
        public CurrencyTypeEnum $type,
        public bool $active,
        public ?DateTime $deletedAt,
    ) {
    }
}
