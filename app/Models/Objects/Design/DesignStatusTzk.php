<?php

namespace App\Models\Objects\Design;

use App\Enums\ReferenceBooks\StatusTzkEnum;
use App\Facades\FileSystemFacade;
use App\Models\ReferenceBooks\StatusTzk;
use App\Models\UpdateModelTableInterface;
use App\Repositories\ReferenceBooks\StatusTzkRepositoryInterface;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use function Amp\Dns\resolve;

class DesignStatusTzk extends Model implements CipherModel, UpdateModelTableInterface
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'cipher',
        'part',
        'version',
        'status_tzk_id',
        'date_remark',
        'remark',
        'status_completed',
        'agreed',
        'parent_id',
        'object_id'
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
        $statusTzkRepository = \resolve(StatusTzkRepositoryInterface::class);
        $this->status_tzk_id = $statusTzkRepository->findByStatus(StatusTzkEnum::CANCELLED->value)->id;
    }

    public function statusOnNew(): void
    {
        $statusTzkRepository = \resolve(StatusTzkRepositoryInterface::class);
        if ($this->draft) {
            $this->status_tzk_id = $statusTzkRepository->findByStatus(StatusTzkEnum::NEED_CORRECTION->value)->id;
            return;
        }
        $this->status_tzk_id = $statusTzkRepository->findByStatus(StatusTzkEnum::CHECK->value)->id;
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
}
