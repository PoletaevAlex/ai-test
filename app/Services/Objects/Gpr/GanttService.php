<?php

namespace App\Services\Objects\Gpr;

use App\Dto\Objects\Gpr\GanttDateDto;
use App\Dto\Objects\Gpr\ResultGanttDto;
use App\Models\Objects\ObjectModel;
use App\Repositories\Objects\Gpr\GanttRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class GanttService implements GanttInterface
{
    public function __construct(
        protected GanttRepositoryInterface $repository
    )
    {}

    public function saveDate(ObjectModel $objectModel, int $id, GanttDateDto $dto): void
    {
        $this->repository->saveDate($id, $dto);
    }

    public function getSection(ObjectModel $objectModel): array
    {
        $contractChats = $this->repository->getSection($objectModel);
        return $this->conversion($contractChats);
    }

    public function getListBar(ObjectModel $objectModel): ResultGanttDto
    {
        $contractChats = $this->repository->getListBar($objectModel);
        return ResultGanttDto::from([
            'gantt' => $this->transformGantt(
                $this->conversion($contractChats)
            ),
            'startDate' => $contractChats->min('start_time') ?? Carbon::now()->startOfMonth()->format('Y-m-d'),
            'endDate' => $contractChats->max('end_time') ?? Carbon::now()->endOfMonth()->addMonths(3)->format('Y-m-d')
        ]);
    }

    private function snakeToCamel(string $key): string
    {
        return lcfirst(str_replace(' ', '', ucwords(str_replace('_', ' ', $key))));
    }

    private function transformGantt(array $items): array
    {
        $result = [];

        foreach ($items as $item) {
            $newItem = [];

            foreach ($item as $key => $value) {
                $camelKey = $this->snakeToCamel($key);

                if ($camelKey === 'children' && is_array($value)) {
                    $value = $this->transformGantt($value);
                }

                $newItem[$camelKey] = $value;
            }

            if (!empty($newItem['children'])) {
                unset(
                    $newItem['startTime'],
                    $newItem['endTime'],
                    $newItem['realStart'],
                    $newItem['realEnd']
                );
            }

            $result[] = $newItem;
        }

        return $result;
    }

    private function conversion(Collection $data): array
    {
        $newArray = [];
        foreach ($data as $item) {
            $newArray[$item['id']] = array_merge($item->toArray(), ['children' => []]);
        }
        $result = [];
        foreach ($data as $item) {
            if ($item['parent_id'] === null) {
                $result[$item['id']] = $newArray[$item['id']];
            } else {
                $result[$item['parent_id']]['children'][] = $newArray[$item['id']];
            }
        }
        return array_values($result);
    }
}
