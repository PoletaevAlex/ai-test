<?php

declare(strict_types=1);

namespace App\Services\Settings;

use App\Dto\Settings\TabViewDto;
use App\Enums\Events\RealTimeModuleEnum;
use App\Events\RealTimeEvent;
use App\Models\Settings\TabView;
use Illuminate\Support\Facades\Auth;

class TabViewService
{
    public function getTabs(): TabViewDto
    {
        $tab = TabView::where('user_id', Auth::user()->id)->first();
        return TabViewDto::from([
            'value' => $tab !== null ? $tab->value : [],
            'active' => $tab !== null ? (int) $tab->active : null
        ]);
    }

    public function saveTabs(TabViewDto $dto): void
    {
        if(!Auth::check()) {
           return;
        }
        if (TabView::where('user_id', Auth::user()->id)->count() === 0)
        {
            TabView::create([
                'user_id' => Auth::user()->id,
                ...$dto->toArray()
            ]);
            return;
        }
        TabView::where('user_id', Auth::user()->id)->update($dto->toArray());
        broadcast(new RealTimeEvent(
            RealTimeModuleEnum::TAB_VIEW->value,
            $this->getTabs()->toArray(),
            sprintf('real-time.%d', Auth::user()->id)
        ));
    }
}
