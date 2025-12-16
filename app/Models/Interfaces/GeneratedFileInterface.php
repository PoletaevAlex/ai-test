<?php

namespace App\Models\Interfaces;

use Illuminate\Database\Eloquent\Casts\Attribute;

interface GeneratedFileInterface
{
    public function generatedFile(): Attribute;
}