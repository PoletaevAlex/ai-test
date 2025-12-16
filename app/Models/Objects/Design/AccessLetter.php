<?php

namespace App\Models\Objects\Design;

use App\Dto\Files\GeneratedFileDto;
use App\Models\Interfaces\GeneratedFileInterface;
use App\Services\Files\FileSystemService;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AccessLetter extends Model implements GeneratedFileInterface
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'object_id',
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
