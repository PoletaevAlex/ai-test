<?php

declare(strict_types=1);

namespace App\Repositories\Objects\Design;

use App\Models\Objects\Design\CipherModel;
use Illuminate\Database\Eloquent\Collection;

interface CipherLogicInterface
{
    public function getElementByCipher(CipherModel $designStatusTzk): Collection;

    public function updateParent(CipherModel $designStatusTzk): void;
}
