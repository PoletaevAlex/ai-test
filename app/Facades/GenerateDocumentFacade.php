<?php

declare(strict_types=1);

namespace App\Facades;

use App\Services\GenerateDocument\GenerateDocumentServiceInterface;
use Illuminate\Support\Facades\Facade;

class GenerateDocumentFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return GenerateDocumentServiceInterface::class;
    }
}
