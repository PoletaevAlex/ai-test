<?php
declare(strict_types=1);

namespace App\Services\Objects\Expertise;

use App\Enums\Objects\Design\DefaultStatusEnum;
use App\Enums\Objects\Expertise\ExpertiseProgressColorEnum;
use App\Enums\Objects\Expertise\FolderEnum;
use App\Models\Objects\ObjectModel;
use App\Repositories\Objects\Expertise\ExpertiseFileRepositoryInterface;
use App\Repositories\ReferenceBooks\StatusFileRepositoryInterface;
use Illuminate\Support\Collection;

class ExpertiseProgressService
{
    private ?Collection $statusMap = null;

    public function __construct(
        protected ExpertiseFileRepositoryInterface $expertiseFileRepository,
        protected StatusFileRepositoryInterface $statusFileRepository
    ) {
    }

    public function getData(ObjectModel $objectModel): array
    {
        $this->loadStatuses();
        return [
            'projectDocumentation' => $this->getProjectDocumentation($objectModel),
            'estimates' => $this->getEstimates($objectModel),
        ];
    }

    private function loadStatuses(): void
    {
        $this->statusMap = $this->statusFileRepository
            ->datatableBuilder()
            ->select(['id', 'system'])
            ->get()
            ->pluck('system', 'id');
    }

    private function getProjectDocumentation(ObjectModel $objectModel): array
    {
        $researchFiles = $this->expertiseFileRepository->getByFolder($objectModel, FolderEnum::ENGENIRING_RESEARCH_RESULT->value);
        $pdFiles = $this->expertiseFileRepository->getByFolder($objectModel, FolderEnum::PROJECT_DOCUMENTATION->value);

        $allFiles = $researchFiles->merge($pdFiles);

        return [
            'items' => $this->formatFilesToProgressItems($allFiles)
        ];
    }

    private function getEstimates(ObjectModel $objectModel): array
    {
        $files = $this->expertiseFileRepository->getByFolder($objectModel, FolderEnum::ESTIMATES_FOR_PIR->value);

        return [
            'items' => $this->formatFilesToProgressItems($files)
        ];
    }

    private function formatFilesToProgressItems(Collection $files): array
    {
        $items = [];

        foreach ($files as $file) {
            $color = $this->getColorByStatus($this->statusMap->get($file->status_file_id));

            $items[] = [
                'label' => $file->file_name,
                'color' => $color,
                'value' => 1,
                'id' => $file->id,
            ];
        }

        return $items;
    }

    private function getColorByStatus(string $statusSystem): string
    {
        return match ($statusSystem) {
            DefaultStatusEnum::CHECK->value => ExpertiseProgressColorEnum::BLUE->value,
            DefaultStatusEnum::AGREED->value => ExpertiseProgressColorEnum::GREEN->value,
            DefaultStatusEnum::CANCELLED->value => ExpertiseProgressColorEnum::RED->value,
            DefaultStatusEnum::NEED_CORRECTION->value => ExpertiseProgressColorEnum::ORANGE->value,
            default => ExpertiseProgressColorEnum::GREY->value,
        };
    }
}