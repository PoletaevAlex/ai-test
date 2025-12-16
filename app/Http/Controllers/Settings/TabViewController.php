<?php
declare(strict_types=1);

namespace App\Http\Controllers\Settings;

use App\Dto\Settings\TabViewDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\SaveTabRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Services\Settings\TabViewService;

class TabViewController extends Controller
{
    public function __construct(
        protected TabViewService $service
    )
    {}

    public function getTabs(): JsonResponse
    {
        return response()->json($this->service->getTabs());
    }

    public function saveTabs(SaveTabRequest $request): void
    {
        $this->service->saveTabs(TabViewDto::from($request->validated()));
    }
}
