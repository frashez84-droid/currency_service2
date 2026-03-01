<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\DataTransferObjects;

class CurrencyData extends DataTransferObject
{
    public function __construct(
        public readonly string $code,
        public readonly string $type,
        public readonly bool $active,
    ) {
    }
}
