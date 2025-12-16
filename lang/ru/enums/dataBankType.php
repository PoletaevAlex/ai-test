<?php

use App\Enums\DataBanks\DataBankTypeEnum;

return [
    DataBankTypeEnum::CUSTOMER->value => 'Заказчик',
    DataBankTypeEnum::LOCAL_BODIES->value => 'Органы местного самоуправления',
    DataBankTypeEnum::SUBCONTRACTOR->value => 'Субподрядчики СМР',
    DataBankTypeEnum::OTHER_CONTACT->value => 'Прочие контакты'
];
