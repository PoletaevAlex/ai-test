<?php

use App\Enums\DocumentTemplates\ChapterEnum;

return [
    'chapters' => [
        ChapterEnum::ALL->value => 'Все',
        ChapterEnum::CONTRACT_MANAGER->value => 'Ответственные за исполнение договора',
        ChapterEnum::OFFICIAL->value => 'Должностные лица',
        ChapterEnum::DOCUMENT_OPEN->value => 'Открытие объекта',
        ChapterEnum::ACCESS_LETTER->value => 'Письмо на доступ',
        ChapterEnum::EXPERTISE->value => 'Экспертиза',
        ChapterEnum::PREPARING_PRINTING_FILES->value => 'Подготовка файлов к печати',
        ChapterEnum::PAYMENT_SET->value => 'Комплект в оплату',
        ChapterEnum::EXECUTIVE_DOCUMENTATION->value => 'Исполнительная документация',
        ChapterEnum::OBSTRUCTING_FACTOR->value => 'Причиный воспрепятствования',
        ChapterEnum::CAUSE_STOP->value => 'Причины остановку',
        ChapterEnum::RECEIPT->value => 'Расписки',
        ChapterEnum::ADMISSION->value => 'Допуски/недопуски',
    ],
];
