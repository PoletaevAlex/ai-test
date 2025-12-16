<?php

use App\Enums\ExcelImportEnum;

return [
    'success' => [
        ExcelImportEnum::TEP_REFERENCE_BOOK->value => 'Импорт "Справочкина ТЭП" успешно завершен',
        ExcelImportEnum::COST_CARD->value => 'Импорт "Карточки фактических затрат" успешно завершён'
    ],
    'errors' => [
        ExcelImportEnum::TEP_REFERENCE_BOOK->value => 'Ошибка импорт "Справочкина ТЭП":',
        ExcelImportEnum::COST_CARD->value => 'Ошибка импорт "Карточки фактических затрат":',
    ]
];
