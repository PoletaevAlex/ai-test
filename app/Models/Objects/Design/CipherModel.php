<?php

declare(strict_types=1);

namespace App\Models\Objects\Design;

use Illuminate\Database\Eloquent\Casts\Attribute;

interface CipherModel
{
    public function shortCipher(): Attribute;
    public function statusOnOld(): void;
    public function statusOnNew(): void;
}
