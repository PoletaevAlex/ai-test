<?php

declare(strict_types=1);

namespace Database\Seeders\Roles;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionTableSeeder extends Seeder
{
    public function run(): void
    {
        /** @param array<mixed> $config */
        $permissionName = function (array $config, string $key, string $value) {
            if (isset($config['permission_map'][$value])) {
                return sprintf('%s_%s', $key, $config['permission_map'][$value]);
            }
            return "{$key}_$value";
        };

        $config = config('roles');
        $this->recursionCreate($config['permissions']);
        foreach ($config['roles'] as $key => $item) {
            $role = Role::updateOrCreate([
                'name' => $key
            ], [
                'display_name' => __("roles.$key")
            ]);
            if ($item === 'all') {
                $role->syncPermissions(Permission::all());
            } else {
                $permissionsForRole = [];
                foreach ($item as $model => $permissions) {
                    $permissions = explode(',', $permissions);
                    foreach ($permissions as $permission) {
                        array_push($permissionsForRole, $permissionName($config, $model, $permission));
                    }
                }
                $role->syncPermissions($permissionsForRole);
            }
        }
    }

    private function recursionCreate(array $items): void
    {
        $permissionName = function (array $config, string $key, string $value) {
            if (isset($config['permission_map'][$value])) {
                return sprintf('%s_%s', $key, $config['permission_map'][$value]);
            }
            return "{$key}_$value";
        };
        $config = config('roles');
        foreach ($items as $key => $item) {
            $permission = $item;
            if (is_array($item) && $item['modules']) {
                $this->recursionCreate($item['modules']);
                $permission = $item['permissions'];
            }
            if(is_string($permission)) {
                foreach (explode(',', $permission) as $value) {
                    $value = trim($value);
                    Permission::firstOrCreate([
                        'name' => $permissionName($config, $key, $value)
                    ]);
                }
            }
        }
    }
}
