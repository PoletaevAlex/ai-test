<?php

namespace App\Providers;

use App\Services\Ciphers\CipherLogicService;
use App\Services\Ciphers\CipherLogicServiceInterface;
use App\Services\Files\FileSystemInterface;
use App\Services\Files\FileSystemService;
use App\Services\GenerateDocument\GenerateDocumentService;
use App\Services\GenerateDocument\GenerateDocumentServiceInterface;
use Illuminate\Support\ServiceProvider;

class StrategyServiceProvider extends ServiceProvider
{
    public array $bindings = [
        FileSystemInterface::class => FileSystemService::class,
        GenerateDocumentServiceInterface::class => GenerateDocumentService::class,
        CipherLogicServiceInterface::class => CipherLogicService::class
    ];
}
