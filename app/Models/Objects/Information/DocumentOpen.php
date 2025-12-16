<?php

namespace App\Models\Objects\Information;

use App\Dto\Files\GeneratedFileDto;
use App\Models\Interfaces\GeneratedFileInterface;
use App\Services\Files\FileSystemService;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentOpen extends Model implements GeneratedFileInterface
{
    use HasFactory;

    protected $fillable = [
        'document_template_id',
        'name',
        'object_id'
    ];

    public function file(): Attribute
    {
        return Attribute::make(
            get: function ($file) {
                if ($file === null) return null;
                $fileSystem = new FileSystemService();
                return route('href_document', $fileSystem->getDisk($file)->toArray());
            }
        );
    }

    public function generatedFile(): Attribute
    {
        return Attribute::make(
            set: function (GeneratedFileDto $dto) {
                return [
                    'file' => $dto->path,
                    'file_name' => $dto->name
                ];
            }
        );
    }
}
