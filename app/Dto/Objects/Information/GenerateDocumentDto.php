<?php

declare(strict_types=1);

namespace App\Dto\Objects\Information;

use Illuminate\Database\Eloquent\Model;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class GenerateDocumentDto extends Data
{
    public string $storagePath;
    public Model $model;
}
