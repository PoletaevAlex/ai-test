<?php

declare(strict_types=1);

namespace App\Dto\Objects\Expertise;

use Spatie\LaravelData\Data;

class ExpertiseFileReminderNotificationDto extends Data
{
    public bool $success;
    public string $message;
}