<?php

declare(strict_types=1);

namespace App\Dto\ReferenceBooks;

use Illuminate\Foundation\Http\FormRequest;
use Spatie\LaravelData\Data;

class StatusDesignDto extends Data
{
    public string $name;
    public string $color;
}
