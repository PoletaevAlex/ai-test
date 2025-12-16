<?php

declare(strict_types=1);

namespace App\Dto\Folders;

use Illuminate\Foundation\Http\FormRequest;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class CategoryFolderCloneDto extends Data
{
    public string $name;
    public string $type;
    public ?int $objectId;
    public ?int $parentId;
    public ?string $system;
    public int $sort;
}
