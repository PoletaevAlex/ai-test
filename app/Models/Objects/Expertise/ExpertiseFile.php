<?php

namespace App\Models\Objects\Expertise;

use App\Facades\FileSystemFacade;
use App\Models\Objects\Design\CipherModel;
use App\Models\UpdateModelTableInterface;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExpertiseFile extends Model  implements CipherModel, UpdateModelTableInterface
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'cipher',
        'part',
        'version',
        'date_close',
        'status_file_id',
        'object_model_id',
        'category_folder_id',
        'user_id',
        'object_id'
    ];

    public function statusOnOld(): void
    {

    }

    public function statusOnNew(): void
    {}

    public function shortCipher(): Attribute
    {
        return Attribute::make(
            get: function () {
                return preg_replace('/^(\d{2}-\d{2}-\d{2}).*$/', '$1', $this->cipher);
            }
        );
    }

    public function filePath(): Attribute
    {
        return Attribute::make(
            get: function ($file) {
                if ($file === null) return null;
                return route('href_document', FileSystemFacade::getDisk($file)->toArray());
            }
        );
    }
}
