<?php

declare(strict_types=1);

namespace App\Dto\Objects\Design;

use Spatie\LaravelData\Data;

class TeoReminderNotificationDto extends Data
{
    public bool $success;
    public string $message;
}