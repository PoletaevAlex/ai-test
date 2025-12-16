<?php

declare(strict_types=1);

namespace App\Services\Ciphers;

use App\Models\Objects\Design\CipherModel;

interface CipherLogicServiceInterface
{
    public function getName(string $name): string;

    public function saveParent(CipherModel $model): void;

    public function move(CipherModel $model): void;
}
