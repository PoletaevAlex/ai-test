<?php

namespace App\Models\Objects\Gpr;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContractChart extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'order',
        'parent_id',
        'cost',
        'start_time',
        'end_time',
        'real_start',
        'real_end',
        'object_id'
    ];

    public function children(): HasMany
    {
        return $this->hasMany(ContractChart::class, 'parent_id');
    }
}
