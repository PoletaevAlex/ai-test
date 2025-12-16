<?php

namespace App\Models\Objects\Information;

use App\Services\Files\FileSystemService;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParameterTown extends Model
{
    use HasFactory;

    protected $fillable = [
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
}
