<?php

namespace App\Models\Objects\Expertise;

use App\Services\Files\FileSystemService;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expert extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'number',
        'design_documentation',
        'expert',
        'object_id'
    ];

    protected $casts = [
        'expert' => 'array',
    ];
}
