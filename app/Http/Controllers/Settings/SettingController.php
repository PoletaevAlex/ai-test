<?php

declare(strict_types=1);

namespace App\Http\Controllers\Settings;

use App\Dto\Settings\SettingStoreDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\SettingStoreRequest;
use App\Services\Settings\SettingService;
use Illuminate\Http\JsonResponse;

class SettingController extends Controller
{
    public function __construct(protected SettingService $service)
    {
        //
    }

    public function getMainSettings(): JsonResponse
    {
        return response()->json($this->service->getMainSettings());
    }

    public function create(): JsonResponse
    {
        return response()->json($this->service->create());
    }

    public function store(SettingStoreRequest $request): void
    {
        $this->service->store(SettingStoreDto::from($request->validated()));
    }
}
