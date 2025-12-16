<?php

declare(strict_types=1);

namespace Database\Seeders;

use Database\Seeders\Objects\Design\DesignFolderSeeder;
use Database\Seeders\Objects\Expertise\FolderSeeder;
use Database\Seeders\ReferenceBooks\DocumentOpenObjectTableSeeder;
use Database\Seeders\ReferenceBooks\LinkPortalTableSeeder;
use Database\Seeders\ReferenceBooks\StatusDesignTableSeeder;
use Database\Seeders\ReferenceBooks\StatusEstimateTableSeeder;
use Database\Seeders\ReferenceBooks\StatusFileTableSeeder;
use Database\Seeders\ReferenceBooks\StatusTzkTableSeeder;
use Database\Seeders\Roles\RolePermissionTableSeeder;
use Database\Seeders\Settings\SettingTableSeeder;
use Database\Seeders\Users\UserTableSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DocumentOpenObjectTableSeeder::class,
            RolePermissionTableSeeder::class,
            UserTableSeeder::class,
            SettingTableSeeder::class,
            LinkPortalTableSeeder::class,
            StatusTzkTableSeeder::class,
            StatusDesignTableSeeder::class,
            StatusEstimateTableSeeder::class,
            StatusFileTableSeeder::class,
            FolderSeeder::class,
            DesignFolderSeeder::class
        ]);
    }
}
