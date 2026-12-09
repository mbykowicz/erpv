<?php

namespace App\Models;

use App\Concerns\HasSequentialCode;
use App\Enums\ClientFlagEnum;
use App\Enums\ClientTypeEnum;
use Database\Factories\ClientFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    /** @use HasFactory<ClientFactory> */
    use HasFactory, HasSequentialCode, SoftDeletes;

    protected $casts = [
        'type' => ClientTypeEnum::class,
        'flag' => ClientFlagEnum::class,
    ];

    protected function getCodePrefix(): string
    {
        return 'KL';
    }
}
