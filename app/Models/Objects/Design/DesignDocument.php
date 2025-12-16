<?php

namespace App\Models\Objects\Design;

use App\Enums\ReferenceBooks\StatusDesignEnum;
use App\Facades\FileSystemFacade;
use App\Models\Folders\CategoryFolder;
use App\Models\ReferenceBooks\StatusDesign;
use App\Models\UpdateModelTableInterface;
use App\Repositories\ReferenceBooks\StatusDesignRepositoryInterface;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Yajra\DataTables\Html\Editor\Fields\BelongsTo;

class DesignDocument extends Model implements CipherModel, UpdateModelTableInterface
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'cipher',
        'part',
        'version',
        'status_design_id',
        'date_remark',
        'remark',
        'status_completed',
        'agreed',
        'parent_id',
        'object_id',
        'category_folder_id'
    ];

    public function shortCipher(): Attribute
    {
        return Attribute::make(
            get: function () {
                return preg_replace('/^(\d{2}-\d{2}-\d{2}).*$/', '$1', $this->cipher);
            }
        );
    }

    public function statusOnOld(): void
    {
        $statusTzkRepository = \resolve(StatusDesignRepositoryInterface::class);
        $this->status_design_id = $statusTzkRepository->findByStatus(StatusDesignEnum::CANCELLED->value)->id;
    }

    public function statusOnNew(): void
    {
        $statusTzkRepository = \resolve(StatusDesignRepositoryInterface::class);
        if ($this->draft) {
            $this->status_design_id = $statusTzkRepository->findByStatus(StatusDesignEnum::NEED_CORRECTION->value)->id;
            return;
        }
        $this->status_design_id = $statusTzkRepository->findByStatus(StatusDesignEnum::CHECK->value)->id;
    }

    public function filePath(): Attribute
    {
        return Attribute::make(
            get: function ($file) {
                if ($file === null)
                    return null;
                return route('href_document', FileSystemFacade::getDisk($file)->toArray());
            }
        );
    }

    public function fileRemarkPath(): Attribute
    {
        return Attribute::make(
            get: function ($file) {
                if ($file === null)
                    return null;
                return route('href_document', FileSystemFacade::getDisk($file)->toArray());
            }
        );
    }

    public function statusDesign(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(StatusDesign::class);
    }

    public function categoryFolder(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(CategoryFolder::class);
    }
}
