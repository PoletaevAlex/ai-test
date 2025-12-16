<?php

declare(strict_types=1);

namespace Database\Seeders\Settings;

use App\Enums\Settings\SettingValueEnum;
use App\Models\Settings\Setting;
use Illuminate\Database\Seeder;

class SettingTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::firstOrCreate(
            ['name' => SettingValueEnum::NAME_COMPANY->value],
            ['value' => config('app.name')]
        );
    }
}
