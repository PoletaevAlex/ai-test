<?php

declare(strict_types=1);

namespace Database\Seeders\Users;

use App\Enums\Roles\RoleNameEnum;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserTableSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('app.admin_password');

        if ($password) {
            User::firstOrCreate(
                ['email' => 'admin@admin.com'],
                [
                    'name'      => 'admin',
                    'password'  => $password
                ]
            )
            ->assignRole(RoleNameEnum::ADMIN->value);
        }
    }
}
