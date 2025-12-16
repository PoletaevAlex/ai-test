<?php
declare(strict_types=1);

namespace App\Services\Enums;

use App\Enums\ActiveEnum;
use App\Enums\Breadcrumb\BreadcrumbModelEnum;
use App\Enums\Contracts\ContractTypeEnum;
use App\Enums\DataBanks\DataBankTypeEnum;
use App\Enums\DocumentTemplates\ChapterEnum;
use App\Enums\Events\RealTimeModuleEnum;
use App\Enums\Folders\CategoryEnum;
use App\Enums\Objects\AuctionDocumentEnum;
use App\Enums\Objects\DataTemplateEnum;
use App\Enums\Objects\Design\DefaultStatusColorEnum;
use App\Enums\Objects\Design\DefaultStatusEnum;
use App\Enums\Objects\Design\StatusCompletedEnum;
use App\Enums\Objects\Design\TeoStatusEnum;
use App\Enums\Objects\GprEnum;
use App\Enums\ReferenceBooks\DocumentOpenObjectEnum;
use App\Enums\ReferenceBooks\LinkPortalEnum;
use App\Enums\ReferenceBooks\StatusDesignEnum;
use App\Enums\ReferenceBooks\StatusEstimateEnum;
use App\Enums\ReferenceBooks\StatusFileEnum;
use App\Enums\ReferenceBooks\StatusTzkEnum;
use App\Enums\Roles\RoleNameEnum;
use App\Enums\Settings\SettingTableNameEnum;
use App\Models\Objects\AuctionDocuments\AuctionDocument;
use Illuminate\Support\Str;

class EnumService
{
    public function getEnums(): array
    {
        return [
            'RealTimeModule' => enum_with_translation(RealTimeModuleEnum::class, 'enums/real_time_module'),
            'BreadcrumbModel' => enum_with_translation(BreadcrumbModelEnum::class, 'enums/breadcrumb'),
            'TableName' => enum_with_translation(SettingTableNameEnum::class, 'enums/breadcrumb'),
            'Active' => enum_with_translation(ActiveEnum::class, 'enums/active'),
            'Roles' => enum_with_translation(RoleNameEnum::class, 'enums/active'),

            'LinkPortal' => enum_with_translation(LinkPortalEnum::class, 'enums/active'),
            'StatusTzk' => enum_with_translation(StatusTzkEnum::class, 'enums/active'),
            'StatusDesign' => enum_with_translation(StatusDesignEnum::class, 'enums/active'),
            'StatusEstimate' => enum_with_translation(StatusEstimateEnum::class, 'enums/active'),
            'StatusFile' => enum_with_translation(StatusFileEnum::class, 'enums/active'),
            'DocumentOpenObject' => enum_with_translation(DocumentOpenObjectEnum::class, 'enums/documentOpenObject'),
            'DocumentTemplateChapter' => enum_with_translation(ChapterEnum::class, 'enums/documentTemplates.chapters'),
            'DataBanks' => $this->getDataBanks(),
            'Contracts' => enum_with_translation(ContractTypeEnum::class, 'enums/contracts'),
            'DataTemplate' => enum_with_translation(DataTemplateEnum::class, 'enums/data_template'),
            'AuctionDocuments' => enum_with_translation(AuctionDocumentEnum::class, 'enums/auction_document'),
            'Gpr' => enum_with_translation(GprEnum::class, 'enums/gpr'),
            'StatusCompleted' => enum_with_translation(StatusCompletedEnum::class, 'enums/status_completed'),
            'StatusTzkEnum' => enum_with_translation(StatusTzkEnum::class, 'enums/reference_books.status_tzk'),
            'TeoStatus' => enum_with_translation(TeoStatusEnum::class, 'enums/teo_status'),
            'DefaultStatusEnum' => $this->getDefaultStatusesWithColors(),
            'CategoryFolderEnum' => enum_with_translation(CategoryEnum::class, 'enums/category_folder')
        ];
    }

    public function findByTranslation(string $enumName, string $translation, string $search): array
    {
        $result = [];
        foreach ($enumName::cases() as $case) {
            if (str_contains(
                Str::lower(
                    __(sprintf(
                        '%s.%s',
                        $translation,
                        Str::lower($case->name)
                    ))
                ),
                Str::lower($search)
            )) {
                array_push($result, $case->value);
            }
        }
        return $result;
    }

    private function getDataBanks(): array
    {
        return array_map(
            function ($type) {
                return [
                    'key' => $type->name,
                    'name' => Str::camel($type->value),
                    'value' => $type->value
                ];
            },
            DataBankTypeEnum::cases()
        );
    }

    private function getDefaultStatusesWithColors(): array
    {
        $colorsMap = array_column(DefaultStatusColorEnum::cases(), 'value', 'name');
        return array_map(
            function (DefaultStatusEnum $status) use ($colorsMap) {
                return [
                    'key' => $status->name,
                    'name' => __(sprintf(
                        '%s.%s',
                        'enums/default_status',
                        Str::lower($status->name)
                    )),
                    'value' => $status->value,
                    'color' => $colorsMap[$status->name] ?? null
                ];
            },
            DefaultStatusEnum::cases()
        );
    }
}
