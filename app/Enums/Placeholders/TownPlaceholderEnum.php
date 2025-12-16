<?php
declare(strict_types=1);

namespace App\Enums\Placeholders;

enum TownPlaceholderEnum: string
{
    case LENGTH = 'length';
    case WIDTH = 'width';
    case OBJECT_COUNT = 'count_object';
    case LOCATION = 'location';
}