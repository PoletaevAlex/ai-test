<?php
declare(strict_types=1);

namespace App\Enums\Placeholders;


enum AccessLetterPlaceholderEnum: string
{
    case FIO = 'fio';
    case PASSPORT = 'passport';
}