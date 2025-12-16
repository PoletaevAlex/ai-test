<?php

declare(strict_types=1);

namespace App\Dto\Objects\Information;

use Illuminate\Foundation\Http\FormRequest;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class DesignDocumentationDto extends Data
{
    public int $number;
    public string $name;
    public ?string $date;
    public int $objectId;
    public ?int $userId;
    public ?string $completionDate;
}
