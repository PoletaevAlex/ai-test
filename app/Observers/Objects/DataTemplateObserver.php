<?php
declare(strict_types=1);

namespace App\Observers\Objects;

use App\Models\Objects\DataTemplate;
use Illuminate\Support\Facades\Auth;

class DataTemplateObserver
{
    public function creating(DataTemplate $dataTemplate): void
    {
        $dataTemplate->user_id = Auth::user()->id;
        $dataTemplate->type =  request()->route()->type;
    }
}
