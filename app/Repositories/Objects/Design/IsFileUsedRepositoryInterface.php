<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Design;

use App\Models\Objects\Design\CipherModel;

interface IsFileUsedRepositoryInterface
{
    public function isFileUsed(CipherModel $cipherModel, string $path): bool;
}
