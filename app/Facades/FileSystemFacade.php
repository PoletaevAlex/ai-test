<?php

declare(strict_types=1);

namespace App\Facades;

use App\Services\Files\FileSystemInterface;
use Illuminate\Support\Facades\Facade;

class FileSystemFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return FileSystemInterface::class;
    }
}
