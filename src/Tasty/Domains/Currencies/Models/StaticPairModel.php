<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Tasty\Domains\Currencies\Factories\StaticPairModelFactory;

/**
 * @property string $currency_from_code
 * @property string $currency_to_code
 * @property string $rate
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon $deleted_at
 * @method static StaticPairModelFactory factory($count = null, $state = [])
 */
class StaticPairModel extends Model
{
    use HasFactory;
    use SoftDeletes;

    public $incrementing = false;

    protected $table;

    public static string $tableName = 'static_pairs';

    public function __construct()
    {
        parent::__construct();

        $this->table = self::$tableName;
    }

    protected static function newFactory(): StaticPairModelFactory
    {
        return StaticPairModelFactory::new();
    }
}
