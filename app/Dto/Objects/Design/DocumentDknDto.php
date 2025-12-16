<?php

declare(strict_types=1);

namespace App\Dto\Objects\Design;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class DocumentDknDto extends Data
{
    public ?UploadedFile $file;
    public string $cipher;
    public int $part;
    public int $version;
    public ?string $status;
    public ?string $dateRemark;
    public ?UploadedFile $fileRemark;
    public ?string $remark;
    public ?string $statusCompleted;
    public bool $agreed;
}
