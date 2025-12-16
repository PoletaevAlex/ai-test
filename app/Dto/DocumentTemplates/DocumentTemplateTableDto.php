<?php

declare(strict_types=1);

namespace App\Dto\DocumentTemplates;

use Illuminate\Foundation\Http\FormRequest;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class DocumentTemplateTableDto extends Data
{
    #[MapInputName("search.value")]
    public ?string $search;
    public ?array $chapter;
    public ?array $documentTypeId;
}
