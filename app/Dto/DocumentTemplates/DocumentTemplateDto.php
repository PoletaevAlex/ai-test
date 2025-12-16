<?php

declare(strict_types=1);

namespace App\Dto\DocumentTemplates;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class DocumentTemplateDto extends Data
{
    public string $name;
    public ?UploadedFile $file;
    public int $documentTypeId;
    public array $chapter;
    public ?string $comment;
}
