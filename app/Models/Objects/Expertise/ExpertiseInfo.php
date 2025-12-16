<?php

namespace App\Models\Objects\Expertise;

use App\Services\Files\FileSystemService;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExpertiseInfo extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'agreement',
        'date',
        'number',
        'address',
        'invoice',
        'cost',
        'period',
        'period_additional',
        'object_id',
        'expert'
    ];

    protected $casts = [
        'period' => 'array',
        'period_additional' => 'array'
    ];

    public function filePath(): Attribute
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
