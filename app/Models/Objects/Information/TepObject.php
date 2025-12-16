<?php

namespace App\Models\Objects\Information;

use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class TepObject extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'address',
        'parameters',
        'number'
    ];

    public function parameters(): Attribute
    {
        return new Attribute(
            get: fn ($value) => json_decode($value, true),
            set: fn ($value) => json_encode($value, JSON_UNESCAPED_UNICODE|JSON_NUMERIC_CHECK),
        );
    }

    public function objectModel(): BelongsTo
    {
        return $this->belongsTo(ObjectModel::class, 'object_id');
    }
}
