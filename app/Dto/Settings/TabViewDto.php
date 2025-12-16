<?php

namespace App\Dto\Settings;

use Spatie\LaravelData\Data;

class TabViewDto extends Data
{
    public array $value = [];

    public ?int $active = null;
}
