<?php

namespace App\Models\Objects\Design;

use App\Enums\Objects\Design\DefaultStatusEnum;
use App\Facades\FileSystemFacade;
use App\Models\UpdateModelTableInterface;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Estimate extends Model implements CipherModel, UpdateModelTableInterface
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'cipher',
        'part',
        'version',
        'status',
        'date_remark',
        'remark',
        'status_completed',
        'agreed',
        'parent_id',
        'object_id',
        'contract_cost',
        'estimate_cost',
        'difference_ratio'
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
        $this->status = DefaultStatusEnum::CANCELLED->value;
    }

    public function statusOnNew(): void
    {
        if ($this->draft) {
            $this->status = DefaultStatusEnum::NEED_CORRECTION->value;
            return;
        }
        $this->status = DefaultStatusEnum::CHECK->value;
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
