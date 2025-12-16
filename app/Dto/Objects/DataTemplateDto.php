<?php

declare(strict_types=1);

namespace App\Dto\Objects;

use Illuminate\Foundation\Http\FormRequest;
use Spatie\LaravelData\Data;

class DataTemplateDto extends Data
{
    public string $name;

    public array $template;
}
