<?php
declare(strict_types=1);

namespace App\Services\Objects\Design;

use App\Dto\Folders\CategoryFolderListDto;
use App\Enums\Objects\Design\DefaultStatusEnum;
use App\Enums\Objects\Design\DesignProgressColorsEnum;
use App\Enums\Objects\Design\FolderDesignEnum;
use App\Enums\ReferenceBooks\StatusDesignEnum;
use App\Enums\ReferenceBooks\StatusTzkEnum;
use App\Models\Objects\Gpr\ContractChart;
use App\Models\Objects\ObjectModel;
use App\Repositories\Folders\CategoryFolderRepositoryInterface;
use App\Repositories\Objects\Design\DesignDocumentRepositoryInterface;
use App\Repositories\Objects\Design\DesignStatusTzkRepositoryInterface;
use App\Repositories\Objects\Design\EstimateRepositoryInterface;
use App\Repositories\Objects\Gpr\ContractChartRepositoryInterface;
use App\Repositories\ReferenceBooks\StatusDesignRepositoryInterface;
use App\Repositories\ReferenceBooks\StatusTzkRepositoryInterface;
use Carbon\Carbon;

class DesignProgressService
{
    private const STATUS_TZK = 'status_tzk';
    private const PD = 'pd';
    private const ESTIMATES = 'smety';

    public function __construct(
        protected EstimateRepositoryInterface $estimateRepository,
        protected ContractChartRepositoryInterface $contractChartRepository,
        protected DesignStatusTzkRepositoryInterface $designStatusTzkRepository,
        protected StatusTzkRepositoryInterface $statusTzkRepository,
        protected DesignDocumentRepositoryInterface $designDocumentRepository,
        protected StatusDesignRepositoryInterface $statusDesignRepository,
        protected CategoryFolderRepositoryInterface $categoryFolderRepository
    ) {
    }

    public function getData(ObjectModel $objectModel): array
    {
        return [
            'header' => $this->getHeaderData($objectModel),

            'statusTzk' => $this->getStatusTzk($objectModel),
            'designDocument' => $this->getDesignDocument($objectModel),
            'estimates' => $this->getEstimates($objectModel),
        ];
    }


    private function getHeaderData(ObjectModel $objectModel): array
    {
        $tzk = $this->contractChartRepository->findByName($objectModel, self::STATUS_TZK);
        $pd = $this->contractChartRepository->findByName($objectModel, self::PD);
        $estimate = $this->contractChartRepository->findByName($objectModel, self::ESTIMATES);

        return [
            'tzk_dates' => $this->formatDates($tzk),
            'pd_dates' => $this->formatDates($pd),
            'estimate_dates' => $this->formatDates($estimate),
        ];
    }

    private function formatDates(?ContractChart $contractChart)
    {
        if (!$contractChart || !$contractChart->start_time || !$contractChart->end_time) {
            return '-';
        }

        return sprintf(
            '%s-%s',
            Carbon::parse($contractChart->start_time)->format('d.m.Y'),
            Carbon::parse($contractChart->real_start)->format('d.m.Y')
        );
    }

    public function getStatusTzk(ObjectModel $objectModel): array
    {
        $tzkDocuments = $this->designStatusTzkRepository->findByObject($objectModel);

        $statusCorrectionId = $this->statusTzkRepository->findByStatus(StatusTzkEnum::NEED_CORRECTION->value)->id;
        $statusAgreedId = $this->statusTzkRepository->findByStatus(StatusTzkEnum::AGREED->value)->id;

        $draftDocs = $tzkDocuments->where('draft', true);
        $cleanDocs = $tzkDocuments->where('draft', false);

        $colorSector1 = $draftDocs->isNotEmpty() ? DesignProgressColorsEnum::GREEN->value : DesignProgressColorsEnum::GREY->value;

        $colorSector2 = $cleanDocs->isNotEmpty() ? DesignProgressColorsEnum::GREEN->value : DesignProgressColorsEnum::GREY->value;

        $colorSector3 = DesignProgressColorsEnum::GREY->value;

        if ($cleanDocs->isNotEmpty()) {
            $hasRemark = $cleanDocs->contains('status_tzk_id', $statusCorrectionId);
            $hasAgreed = $cleanDocs->contains('status_tzk_id', $statusAgreedId);

            if ($hasRemark) {
                $colorSector3 = DesignProgressColorsEnum::RED->value;
            } elseif ($hasAgreed) {
                $colorSector3 = DesignProgressColorsEnum::GREEN->value;
            }
        }

        return [
            'items' => [
                ['label' => __('design_progress.inspected'), 'color' => $colorSector2, 'value' => 1],
                ['label' => __('design_progress.agreed'), 'color' => $colorSector3, 'value' => 1],
                ['label' => __('design_progress.loaded'), 'color' => $colorSector1, 'value' => 1],
                ['label' => __('design_progress.need_correction'), 'color' => DesignProgressColorsEnum::RED->value, 'value' => 0],
            ]
        ];
    }

    private function getDesignDocument(ObjectModel $objectModel): array
    {
        $statusCorrectionId = $this->statusDesignRepository->findByStatus(StatusDesignEnum::NEED_CORRECTION->value)->id;
        $statusAgreedId = $this->statusDesignRepository->findByStatus(StatusDesignEnum::AGREED->value)->id;

        $designDocuments = $this->designDocumentRepository->findByObject($objectModel)->whereNull('parent_id');

        $sections = $this->categoryFolderRepository->getFoldersRecursivelyBySystemName(CategoryFolderListDto::from([
            'type' => 'design',
            'objectModel' => $objectModel
        ]), FolderDesignEnum::PROJECT_DOCUMENTATION->value)->whereNotNull('system');

        $items = [];

        foreach ($sections as $section) {
            $sectionDocs = $designDocuments->where('category_folder_id', $section->id);

            $cleanDocs = $sectionDocs->where('draft', false);

            if ($cleanDocs->isEmpty()) {
                $color = DesignProgressColorsEnum::GREY->value;
            } else {
                $isAgreed = $cleanDocs->contains('status_design_id', $statusAgreedId);

                if ($isAgreed) {
                    $color = DesignProgressColorsEnum::GREEN->value;
                } else {
                    $hasCorrections = $cleanDocs->contains('status_design_id', $statusCorrectionId);

                    if ($hasCorrections) {
                        $color = DesignProgressColorsEnum::RED->value;
                    } else {
                        $color = DesignProgressColorsEnum::BLUE->value;
                    }
                }
            }

            $items[] = [
                'label' => $section->name,
                'color' => $color,
                'value' => 1,
            ];
        }

        return ['items' => $items];
    }

    private function getEstimates(ObjectModel $objectModel): array
    {
        $estimates = $this->estimateRepository->getCleanParents($objectModel);

        $items = [];
        foreach ($estimates as $est) {
            $color = match ($est->status) {
                DefaultStatusEnum::NEED_CORRECTION->value => DesignProgressColorsEnum::RED->value,
                DefaultStatusEnum::AGREED->value => DesignProgressColorsEnum::GREEN->value,
                default => DesignProgressColorsEnum::BLUE->value
            };

            $contract = (float) $est->contract_cost;
            $estimate = (float) $est->estimate_cost;

            if ($est->contract_cost !== null && $est->estimate_cost !== null) {
                $shortfall = round($contract - $estimate, 2);
            } else {
                $shortfall = '-';
            }

            $percent = (float) $est->difference_ratio * 100;

            $tooltipRows = [
                [
                    'label' => __('design_progress.contract_cost'),
                    'value' => $est->contract_cost ?? '-'
                ],
                [
                    'label' => __('design_progress.estimate_cost'),
                    'value' => $est->estimate_cost ?? '-'
                ],
                [
                    'label' => __('design_progress.shortfall'),
                    'value' => $shortfall
                ]
            ];

            $items[] = [
                'label' => pathinfo($est->file_name, PATHINFO_FILENAME),
                'color' => $color,
                'value' => 1,
                'percent' => $percent,
                'tooltip_rows' => $tooltipRows
            ];
        }
        return ['items' => $items];
    }
}