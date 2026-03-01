<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Tasty\Domains\Currencies\Factories\PairModelFactory;

/**
 * @property string $currency_from_code
 * @property string $currency_to_code
 * @property string $rate
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon $deleted_at
 * @method static PairModelFactory factory($count = null, $state = [])
 */
class PairModel extends Model
{
    use HasFactory;
    use SoftDeletes;

    public $incrementing = false;

    protected $table = 'pairs';

    public function currencyFrom(): BelongsTo
    {
        return $this->belongsTo(CurrencyModel::class, 'currency_from_code');
    }

    public function currencyTo(): BelongsTo
    {
        return $this->belongsTo(CurrencyModel::class, 'currency_to_code');
    }

    public function scopeOnlyActive(Builder $query): void
    {
        $query
            ->whereDoesntHave('currencyFrom', fn ($query) => $query->where('active', false))
            ->whereDoesntHave('currencyTo', fn ($query) => $query->where('active', false));
    }

    protected static function newFactory(): PairModelFactory
    {
        return PairModelFactory::new();
    }
}
