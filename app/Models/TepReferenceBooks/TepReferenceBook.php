<?php

namespace App\Models\TepReferenceBooks;

use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;

class TepReferenceBook extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'address',
        'parameters',
    ];

    public function parameters(): Attribute
    {
        return new Attribute(
            get: fn ($value) => json_decode($value, true),
            set: fn ($value) => json_encode($value, JSON_UNESCAPED_UNICODE|JSON_NUMERIC_CHECK),
        );
    }

    public function objectModels(): BelongsToMany
    {
        return $this->belongsToMany(ObjectModel::class, 'object_model_tep', 'tep_reference_book_id', 'object_id');
    }
}
