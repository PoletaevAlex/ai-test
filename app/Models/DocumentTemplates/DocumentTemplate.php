<?php

namespace App\Models\DocumentTemplates;

use App\Services\Files\FileSystemService;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocumentTemplate extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'document_type_id',
        'chapter',
        'comment'
    ];

    protected $casts = [
        'chapter' => 'array'
    ];

    public function checkRelations(): bool
    {
        return false;
    }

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
