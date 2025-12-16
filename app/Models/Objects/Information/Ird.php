<?php

namespace App\Models\Objects\Information;

use App\Facades\FileSystemFacade;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ird extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'number',
        'name',
        'comment',
        'object_id'
    ];

    public function file(): Attribute
    {
        return Attribute::make(
            get: function ($file) {
                if ($file === null) return null;
                return route('href_document', FileSystemFacade::getDisk($file)->toArray());
            }
        );
    }
}
