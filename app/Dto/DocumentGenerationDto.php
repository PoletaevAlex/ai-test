<?php

declare(strict_types=1);

namespace App\Dto;

use Spatie\LaravelData\Data;

class DocumentGenerationDto extends Data
{
    public bool $success;
    public string $message;
}