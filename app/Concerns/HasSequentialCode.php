<?php

declare(strict_types=1);

namespace App\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @method static \Illuminate\Database\Eloquent\Builder query()
 * @method static void creating(callable $callback)
 * @method static \Illuminate\Database\Eloquent\Builder withTrashed(bool $withTrashed = true)
 */
trait HasSequentialCode
{
    public static function bootHasSequentialCode(): void
    {
        self::creating(function (Model $model): void {
            $column = $model->getCodeColumn();

            if (empty($model->{$column})) {
                $model->{$column} = $model->generateNextCode();
            }
        });
    }

    public function generateNextCode(): string
    {
        $query = in_array(SoftDeletes::class, class_uses_recursive(static::class), true)
            ? static::withTrashed()
            : static::query();

        $nextNumber = ((int) $query->max('id')) + 1;
        $paddedNumber = str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
        $year = now()->format('y');

        return "{$this->getCodePrefix()}-{$paddedNumber}-{$year}";
    }

    abstract protected function getCodePrefix(): string;

    protected function getCodeColumn(): string
    {
        return 'code';
    }
}
