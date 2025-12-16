<?php

declare(strict_types=1);

namespace App\Models\ReferenceBooks;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cipher extends Model
{
    use HasFactory,
        SoftDeletes;

    protected $fillable = [
        'name', 'number'
    ];

    public function checkRelations(): bool
    {
        return false;
    }
}
