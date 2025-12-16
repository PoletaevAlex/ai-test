<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class RunClearCommands extends Command
{
    protected $signature = 'app:optimize';
    protected $description = 'Запускает Artisan команды для сброса кэша и для кэширования конфигурационных файлов';

    public function handle(): void
    {
        $this->call('config:clear');
        $this->call('cache:clear');
        $this->call('optimize:clear');
        $this->call('config:cache');
    }
}
