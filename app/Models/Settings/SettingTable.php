<?php

declare(strict_types=1);

namespace App\Models\Settings;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;

class SettingTable extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'table',
        'columns',
        'user_id'
    ];

    public function columns(): Attribute
    {
        return new Attribute(
            get: fn ($value) => new Collection(json_decode($value, true)),
            set: fn ($value) => json_encode($value, JSON_UNESCAPED_UNICODE),
        );
    }
}
