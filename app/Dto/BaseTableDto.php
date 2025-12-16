<?php

declare(strict_types=1);

namespace App\Dto;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\MapInputName;

class BaseTableDto extends Data
{
    #[MapInputName("search.value")]
    public ?string $search;
}
