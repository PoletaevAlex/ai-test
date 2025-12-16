<?php

declare(strict_types=1);

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\SettingTableStoreRequest;
use App\Http\Requests\Settings\SettingVisibleColumnsRequest;
use App\Models\User;
use App\Services\Settings\SettingTableService;
use Illuminate\Http\JsonResponse;

class SettingTableController extends Controller
{
    public function __construct(protected SettingTableService $service)
    {
        //
    }

    public function visibleColumns(User $user, SettingVisibleColumnsRequest $request): JsonResponse
    {
        return response()->json($this->service->visibleColumns($user, $request));
    }

    public function storeByUser(User $user, SettingTableStoreRequest $request): void
    {
        $this->service->storeByUser($user, $request);
    }
}
