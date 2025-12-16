<?php

declare(strict_types=1);

namespace App\Dto;

use Countable;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;

class PeriodDto extends Data
{
    #[MapInputName("0")]
    public ?string $start = null;
    #[MapInputName("1")]
    public ?string $end = null;
}
