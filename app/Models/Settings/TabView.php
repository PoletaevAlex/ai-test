<?php

namespace App\Models\Settings;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TabView extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'value', 'active'
    ];

    protected $casts = [
        'value' => 'array'
    ];
}
