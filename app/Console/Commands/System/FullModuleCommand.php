<?php

namespace App\Console\Commands\System;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;


class FullModuleCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:create-module {name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Создание Модели, Миграции, DTO, Service, Request, Repository';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $fullName = trim($this->argument('name'), '\\');
        //Создаем модель и миграцию
        Artisan::call('make:model', [
            'name' => $fullName,
            '--migration' => true
        ]);
        //Создаем 2 request
        Artisan::call('make:request', [
            'name' => "{$fullName}TableRequest",
        ]);
        Artisan::call('make:request', [
            'name' => "{$fullName}Request",
        ]);
        $dataName = explode("\\", $fullName);
        $dir = '';
        for ($i = 0; $i < count($dataName)-1; $i++){
            $dir .= $dataName[$i] . '\\';
        }
        $dir = trim($dir, '\\');
        $name = $dataName[count($dataName) - 1];
        //Создаем 2 дто
        $stubDto = File::get( app_path() . '/Console/Commands/System/stubs/make-dto.stub');
        $contentDto = str_replace(
            ['DummyNamespace', 'DummyClass'],
            [$dir, $name],
            $stubDto
        );
        //Создаем 2 дто
        File::ensureDirectoryExists("App\\Dto\\$dir");
        File::put("App\\Dto\\{$fullName}Dto.php", $contentDto);
        $contentDto = str_replace(
            ['DummyNamespace', 'DummyClass'],
            [$dir, "{$name}Table"],
            $stubDto
        );
        File::put("App\\Dto\\{$fullName}TableDto.php", $contentDto);
        //Создаем Repository и его Interface
        $stubRepository = File::get( app_path() . '/Console/Commands/System/stubs/make-repository.stub');
        $contentRepository = str_replace(
            ['DummyNamespace', 'DummyClass'],
            [$dir, $name],
            $stubRepository
        );
        File::ensureDirectoryExists("App\\Repositories\\$dir");
        File::put("App\\Repositories\\{$fullName}Repository.php", $contentRepository);
        $stubInterface = File::get( app_path() . '/Console/Commands/System/stubs/make-repository-interface.stub');
        $contentInterface = str_replace(
            ['DummyNamespace', 'DummyClass'],
            [$dir, $name],
            $stubInterface
        );
        File::put("App\\Repositories\\{$fullName}RepositoryInterface.php", $contentInterface);
        //Создаем сервайс
        $stubService = File::get( app_path() . '/Console/Commands/System/stubs/make-service.stub');
        $contentService = str_replace(
            ['DummyNamespace', 'DummyClass', 'DummyModel'],
            [$dir, $name, lcfirst($name)],
            $stubService
        );
        File::ensureDirectoryExists("App\\Services\\$dir");
        File::put("App\\Services\\{$fullName}Service.php", $contentService);
        //Создаем контроллер
        $stubController = File::get( app_path() . '/Console/Commands/System/stubs/make-controller.stub');
        $contentController = str_replace(
            ['DummyNamespace', 'DummyClass', 'DummyModel'],
            [$dir, $name, lcfirst($name)],
            $stubController
        );
        File::ensureDirectoryExists("App\\Http\\Controllers\\$dir");
        File::put("App\\Http\\Controllers\\{$fullName}Controller.php", $contentController);
    }
}
