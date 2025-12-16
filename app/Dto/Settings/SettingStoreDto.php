<?php

declare(strict_types=1);

namespace App\Dto\Settings;

use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Data;

class SettingStoreDto extends Data
{
    public string $name_company;

    public ?UploadedFile $image_background;

    public ?UploadedFile $logo;

    public bool $delete_logo;

    public ?string $mail_for_improve;
}
