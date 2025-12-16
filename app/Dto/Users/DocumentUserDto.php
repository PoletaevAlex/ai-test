<?php

declare(strict_types=1);

namespace App\Dto\Users;

use Illuminate\Foundation\Http\FormRequest;
use Spatie\LaravelData\Data;

class DocumentUserDto extends Data
{
    public string $section;
}
