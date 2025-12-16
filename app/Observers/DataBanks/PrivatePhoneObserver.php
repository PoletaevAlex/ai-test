<?php

namespace App\Observers\DataBanks;

use App\Models\DataBanks\PrivatePhone;
use Illuminate\Support\Facades\Auth;

class PrivatePhoneObserver
{
    public function creating(PrivatePhone $privatePhone): void
    {
        $privatePhone->user_id = Auth::user()->id;
    }
}
