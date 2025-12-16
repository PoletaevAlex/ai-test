<?php

use App\Enums\ReferenceBooks\LinkPortalEnum;
use App\Enums\ReferenceBooks\StatusDesignEnum;
use App\Enums\ReferenceBooks\StatusEstimateEnum;
use App\Enums\ReferenceBooks\StatusFileEnum;
use App\Enums\ReferenceBooks\StatusTzkEnum;

return [
    'link_portal' => [
        LinkPortalEnum::MGE->value => 'Продление МГЭ',
        LinkPortalEnum::PSD->value => 'Сдача ПСД в архив',
        LinkPortalEnum::DKN->value => 'ДКН',
    ],
    'status_tzk' => [
        StatusTzkEnum::CHECK->value => 'На проверке',
        StatusTzkEnum::NEED_CORRECTION->value => 'Требует исправления',
        StatusTzkEnum::AGREED->value => 'Согласовано',
        StatusTzkEnum::CANCELLED->value => 'Аннулирован'
    ],
    'status_designs' => [
        StatusDesignEnum::CHECK->value => 'На проверке',
        StatusDesignEnum::NEED_CORRECTION->value => 'Требует исправления',
        StatusDesignEnum::AGREED->value => 'Согласовано',
        StatusDesignEnum::CANCELLED->value => 'Аннулирован'
    ],
    'status_estimates' => [
        StatusEstimateEnum::CHECK->value => 'На проверке',
        StatusEstimateEnum::NEED_CORRECTION->value => 'Требует исправления',
        StatusEstimateEnum::AGREED->value => 'Согласовано',
        StatusEstimateEnum::CANCELLED->value => 'Аннулирован'
    ],
    'status_files' => [
        StatusFileEnum::CHECK->value => 'На проверке',
        StatusFileEnum::NEED_CORRECTION->value => 'Требует исправления',
        StatusFileEnum::AGREED->value => 'Согласовано',
        StatusFileEnum::CANCELLED->value => 'Аннулирован'
    ],

];
