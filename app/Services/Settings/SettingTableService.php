<?php

declare(strict_types=1);

namespace App\Services\Settings;

use App\Http\Requests\Settings\SettingTableStoreRequest;
use App\Http\Requests\Settings\SettingVisibleColumnsRequest;
use App\Models\Settings\SettingTable;
use App\Models\User;

class SettingTableService
{
    /**
     * @return array<string, ?SettingTable>
     */
    public function visibleColumns(User $user, SettingVisibleColumnsRequest $request): array
    {
        return [
            'headers' => $user->settingTables()->where('table', $request->validated('table'))->first()
        ];
    }

    public function storeByUser(User $user, SettingTableStoreRequest $request): void
    {
        $settings = $user->settingTables()->where('table', $request->validated('table'))->first();
        if ($settings !== null) {
            $settings->update($request->validated());
        } else {
            $user->settingTables()->create($request->validated());
        }
    }
}
