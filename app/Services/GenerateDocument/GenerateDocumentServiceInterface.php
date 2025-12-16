<?php

declare(strict_types=1);

namespace App\Services\GenerateDocument;

use App\Dto\Objects\Information\GenerateDocumentDto;
use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Data;

interface GenerateDocumentServiceInterface
{
    public function generate(int $templateId, int $objectId, GenerateDocumentDto $dto, ?string $name = null,  ?Data $additionalData = null): void;
    public function generateFile(int $templateId, int $objectId, ?Data $additionalData = null): UploadedFile;
}
