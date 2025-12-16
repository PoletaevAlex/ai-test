<?php

namespace App\Models\Objects\Design;

use App\Enums\Objects\Design\TeoStatusEnum;
use App\Services\Files\FileSystemService;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Teo extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'object_id',
        'deadline',
        'status'
    ];

    protected $casts = [
        'status' => TeoStatusEnum::class,
    ];

    public function file(): Attribute
    {
        return Attribute::make(
            get: function ($file) {
                if ($file === null)
                    return null;
                $fileSystem = new FileSystemService();
                return route('href_document', $fileSystem->getDisk($file)->toArray());
            }
        );
    }
}
