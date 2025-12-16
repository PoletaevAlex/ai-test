<?php

declare(strict_types=1);

namespace App\Facades;

use App\Services\Ciphers\CipherLogicServiceInterface;
use Illuminate\Support\Facades\Facade;

class CipherLogicFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return CipherLogicServiceInterface::class;
    }
}
