<?php
declare(strict_types=1);

namespace App\Http\Controllers\Enums;

use App\Http\Controllers\Controller;
use App\Services\Enums\EnumService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EnumController extends Controller
{
    public function __construct(
        protected EnumService $service
    )
    {}

    public function getEnums(): JsonResponse
    {
        return response()->json($this->service->getEnums());
    }
}
