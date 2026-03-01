<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Tasty\Domains\Currencies\Enums\CurrencyTypeEnum;
use Tasty\Domains\Currencies\Factories\CurrencyModelFactory;

/**
 * @property string $code
 * @property CurrencyTypeEnum $type
 * @property boolean $active
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon $deleted_at
 * @method static CurrencyModelFactory factory($count = null, $state = [])
 */
class CurrencyModel extends Model
{
    use HasFactory;
    use SoftDeletes;

    public $incrementing = false;

    protected $table = 'currencies';

    protected $primaryKey = 'code';

    protected $keyType = 'string';

    protected $casts = [
        'type' => CurrencyTypeEnum::class,
        'active' => 'boolean',
    ];

    protected static function newFactory(): CurrencyModelFactory
    {
        return CurrencyModelFactory::new();
    }
}
