<?php

namespace App\Models\Objects;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DesignDocumentation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'number',
        'name',
        'date',
        'object_id',
        'user_id',
        'completion_date',
        'cost',
        'start_time',
        'end_time',
        'real_start',
        'real_end',
    ];
}
