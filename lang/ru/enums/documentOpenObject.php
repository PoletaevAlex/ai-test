<?php

use App\Enums\ReferenceBooks\DocumentOpenObjectEnum;

return [
    DocumentOpenObjectEnum::ADDRESS->value => 'Адрес',
    DocumentOpenObjectEnum::DISTRICT->value => 'Округ',
    DocumentOpenObjectEnum::CONTRACT_NUMBER->value => 'Номер договора',
    DocumentOpenObjectEnum::CONTRACT_DATE->value => 'Дата договора',
    DocumentOpenObjectEnum::DATE_CERTIFICATE->value => 'Дата составления акта открытия (дата договора)',
    DocumentOpenObjectEnum::POSITION_TU->value => 'Должность начальника ТУ с доверенностью',
    DocumentOpenObjectEnum::FIO_TU->value => 'ФИО начальника ТУ',
    DocumentOpenObjectEnum::POSITION_ITN->value => ' Должность ИТН',
    DocumentOpenObjectEnum::FIO_ITN->value => 'ФИО ИТН',
    DocumentOpenObjectEnum::NAME_GENERAL_CONTRACT->value => 'Наименование Генподрядчика',
    DocumentOpenObjectEnum::POSITION_GENERAL_CONTRACT->value => 'Должность Ген. под.',
    DocumentOpenObjectEnum::FIO_GENERAL_CONTRACT->value => 'ФИО ген. под',
    DocumentOpenObjectEnum::NAME_ADMINISTRATION->value => 'Наименование управы',
    DocumentOpenObjectEnum::POSITION_ADMINISTRATION->value => 'Должность управы',
    DocumentOpenObjectEnum::FIO_ADMINISTRATION->value => 'ФИО управ',
    DocumentOpenObjectEnum::NAME_DEPUTIES->value => 'Наименование совета депутатов',
    DocumentOpenObjectEnum::POSITION_DEPUTIES->value => 'Должность депутата',
    DocumentOpenObjectEnum::FIO_DEPUTIES->value => 'ФИО депутата',
    DocumentOpenObjectEnum::APARTMENT_NUMBER->value => 'Номер квартиры/номер ПОСС',
    DocumentOpenObjectEnum::FIO_REPRESENTATIVE->value => 'ФИО жителя/РД/представителя',
    DocumentOpenObjectEnum::NAME_UK->value => 'Наименование УК',
    DocumentOpenObjectEnum::POSITION_UK->value => 'Должность УК',
    DocumentOpenObjectEnum::FIO_UK->value => 'ФИО УК',
    DocumentOpenObjectEnum::DATE_CLOSE_JOB->value => 'Дата окончания работ по графику',
];
