<?php

namespace App\Models\Objects\Design;

use App\Services\Files\FileSystemService;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PhotoReport extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'object_id'
    ];

    public function photo(): Attribute
    {
        return Attribute::make(
            get: function ($photo) {
                if ($photo === null) {
                    return null;
                }
                $fileSystem = new FileSystemService();
                return route('href_document', $fileSystem->getDisk($photo)->toArray());
            }
        );
    }

    public function preview(): Attribute
    {
        return Attribute::make(
            get: function ($preview) {
                if ($preview === null) {
                    return null;
                }
                $fileSystem = new FileSystemService();
                return route('href_document', $fileSystem->getDisk($preview)->toArray());
            }
        );
    }
}