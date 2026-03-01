<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Enums;

enum CurrencyTypeEnum: string
{
    case Fiat = 'fiat';
    case Crypto = 'crypto';
    case Virtual = 'virtual';
}
