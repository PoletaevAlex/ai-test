<?php

namespace App\Models\Objects\Information;

use App\Dto\Files\GeneratedFileDto;
use App\Dto\Users\FormationDataFileDto;
use App\Facades\FileSystemFacade;
use App\Models\Interfaces\GeneratedFileInterface;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class ContractManager extends Model implements GeneratedFileInterface
{
    use HasFactory;

    protected $fillable = [
        'manager_id',
        'manager_type',
        'array_files'
    ];

    protected $casts = [
        'array_files' => 'array'
    ];

    public function arrayFiles(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                $files = is_string($value) ? json_decode($value, true) : $value;
                if (!is_array($files)) {
                    return [];
                }
                return collect($files)->map(function ($file) {
                    if (isset($file['path'])) {
                        $file['url'] = route('href_document', FileSystemFacade::getDisk($file['path'])->toArray());
                    }
                    return $file;
                });
            }
        );
    }

    private ?array $pendingFile = null;

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            if ($model->pendingFile) {
                $arrayFiles = $model->array_files ?? [];
                $arrayFiles[] = $model->pendingFile;
                $model->array_files = $arrayFiles;
                $model->pendingFile = null;
            }
        });
    }

    public function generatedFile(): Attribute
    {
        return Attribute::make(
            set: function (GeneratedFileDto $dto) {
                $newFileDto = FileSystemFacade::getInfoFile(FormationDataFileDto::from([
                    'name' => $dto->customName,
                    'id' => now()->timestamp,
                    'full_path' => route('href_document', FileSystemFacade::getDisk($dto->path)->toArray()),
                    'path' => $dto->path,
                    'file' => $dto->generatedFile,
                    'date' => now()->format('m.d.Y'),
                ]));

                $this->pendingFile = $newFileDto->toArray();

                return [];
            }
        );
    }
}
