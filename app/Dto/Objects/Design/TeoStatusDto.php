<?php

declare(strict_types=1);

namespace App\Dto\Objects\Design;

use App\Enums\Objects\Design\TeoStatusEnum;
use Spatie\LaravelData\Data;

class TeoStatusDto extends Data
{
    public TeoStatusEnum $status;
}
