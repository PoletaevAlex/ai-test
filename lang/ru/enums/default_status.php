<?php

use App\Enums\Objects\Design\DefaultStatusEnum;

return [
    DefaultStatusEnum::CHECK->value => 'На проверке',
    DefaultStatusEnum::AGREED->value => 'Согласованный',
    DefaultStatusEnum::CANCELLED->value => 'Аннулирован',
    DefaultStatusEnum::NEED_CORRECTION->value => 'Требует исправления'
];
