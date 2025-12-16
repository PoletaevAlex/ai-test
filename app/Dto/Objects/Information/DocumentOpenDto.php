<?php

declare(strict_types=1);

namespace App\Dto\Objects\Information;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class DocumentOpenDto extends Data
{
    public ?int $documentTemplateId;
    public ?string $name;
    public ?UploadedFile $file;
    public ?string $comment;
    public int $objectId;
}
