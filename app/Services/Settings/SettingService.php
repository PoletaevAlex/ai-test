<?php

declare(strict_types=1);

namespace App\Services\Settings;

use App\Dto\Settings\SettingStoreDto;
use App\Enums\Settings\SettingValueEnum;
use App\Models\Settings\Setting;
use App\Services\Enums\EnumService;

class SettingService
{
    public function __construct(
        protected EnumService $enumService
    )
    {}

    /** @return array<string,mixed> */
    public function settings(): array
    {
        $settings = Setting::whereIn('name', array_column(SettingValueEnum::cases(), 'value'))->get();

        return [
            'app_name'    => config('app.name'),
            'api_url'     => config('app.url') . '/api',
            'locale'     => app()->getLocale(),
            'locales'    => config('app.locales'),
            'main_settings' => [
                'name_company'     => $settings->where('name', SettingValueEnum::NAME_COMPANY->value)
                    ->first()?->value ?? 'Компания'
            ],
            'enums' => $this->enumService->getEnums()
        ];
    }

    /** @return array<string,string> */
    public function getMainSettings(): array
    {
        return $this->settings();
    }

    /** @return array<string,string> */
    public function create(): array
    {
        $settings = Setting::with('media')->whereIn('name', array_column(SettingValueEnum::cases(), 'value'))->get();
        $logoUuid = $settings->where('name', SettingValueEnum::LOGO->value)
            ->first()?->media?->first()?->uuid ?? null;
        return [
            'name_company'      => $settings->where('name', SettingValueEnum::NAME_COMPANY->value)
                ->first()?->value ?? null,
            'logo_url'          => $logoUuid
                ? route('file_private', $logoUuid)
                : null
        ];
    }

    public function store(SettingStoreDto $dto): void
    {
        if ($dto->name_company !== null) {
            Setting::updateOrCreate(
                ['name' => SettingValueEnum::NAME_COMPANY->value],
                ['value' => $dto->name_company]
            );
        }

        if ($dto->delete_logo) {
            $logo = Setting::with('media')->where('name', SettingValueEnum::LOGO->value)
                ->first()?->media?->first() ?? null;
            if ($logo) {
                $logo->delete();
            }
        }

        if ($dto->logo !== null) {
            $logo = Setting::updateOrCreate(
                ['name' => SettingValueEnum::LOGO->value],
                ['value' => SettingValueEnum::LOGO->value]
            );
            $logo->addMedia($dto->logo)->preservingOriginal()->toMediaCollection(SettingValueEnum::LOGO->value);
        }

        if ($dto->image_background !== null) {
            $background = Setting::updateOrCreate(
                ['name' => SettingValueEnum::IMAGE_BACKGROUND->value],
                ['value' => SettingValueEnum::IMAGE_BACKGROUND->value]
            );
            $background->media()->delete();
            $background->addMedia($dto->image_background)->preservingOriginal()
                ->toMediaCollection(SettingValueEnum::IMAGE_BACKGROUND->value);
        }
    }
}
