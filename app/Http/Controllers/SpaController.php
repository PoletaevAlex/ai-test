<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\Settings\SettingValueEnum;
use App\Models\Settings\Setting;
use App\Services\Settings\SettingService;
use Illuminate\Contracts\View\View;

class SpaController extends Controller
{
    public function __construct(
        protected SettingService $service
    )
    {}

    public function __invoke(): View
    {
        return view('spa')->with(['config' => $this->service->settings()]);
    }
}
