<?php

namespace App\Imports\Objects;

use App\Models\Objects\DesignDocumentation;
use App\Models\Objects\Gpr\ContractChart;
use App\Models\Objects\ObjectModel;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithStartRow;

class GanttImport implements ToCollection
{
    public int $objectId;

    public function __construct(int $objectId)
    {
        $this->objectId = $objectId;
    }

    public array $monthsMap = [
        'январь'   => 1,
        'февраль'  => 2,
        'март'     => 3,
        'апрель'   => 4,
        'май'      => 5,
        'июнь'     => 6,
        'июль'     => 7,
        'август'   => 8,
        'сентябрь' => 9,
        'октябрь'  => 10,
        'ноябрь'   => 11,
        'декабрь'  => 12,
    ];

    public function collection(Collection $collection)
    {
        $designDoc = DesignDocumentation::where('object_id', $this->objectId)->get();
        $headers = [];
        $currentYear = null;
        $currentMonth = null;
        foreach ($collection[6] as $key => $dayRange) {
            if ($collection[3][$key] !== null) {
                $currentYear = preg_replace('/\D/', '', $collection[3][$key]);
            }

            if ($collection[5][$key] !== null) {
                $currentMonth = $this->monthsMap[$collection[5][$key]];
            }

            if ($dayRange === null || $currentYear === null || $currentMonth === null) {
                continue;
            }

            if ($dayRange === '*') {
                $headers[$key] = [
                    'start' => sprintf('%04d-%02d-%02d', $currentYear, $currentMonth, 11),
                    'end' => sprintf('%04d-%02d-%02d', $currentYear, $currentMonth, 20),
                ];
                continue;
            }

            [$startDay, $endDay] = explode('-', $dayRange);
            $headers[$key] = [
                'start' => sprintf('%04d-%02d-%02d', $currentYear, $currentMonth, $startDay),
                'end' => sprintf('%04d-%02d-%02d', $currentYear, $currentMonth, $endDay),
            ];
        }

        $currentNumber = 0;
        $parent = [];
        $children = [];

        foreach ($collection as $key => $item) {
            if ($key < 7) {
                continue;
            }

            if (mb_stripos($item[0], 'итог') !== false) {
                break;
            }

            if ($item[2] == 0 && $item[2] !== null) {
                continue;
            }

            preg_match('/^(\d+)\.\s*(.+)$/u', $item[0], $matches);
            if (count($matches) >= 2 && $matches[1] > $currentNumber) {
                $currentNumber = $matches[1];
                $parent[$currentNumber] = [
                    'name' => $item[0],
                    'cost' => $item[2],
                    'object_id' => $this->objectId
                ];
                similar_text(__('validation/objects.design_doc_cost'), $item[0], $objectPercent);
                if ($objectPercent >= 95) {
                    $object = ObjectModel::find($this->objectId);
                    $object->design_doc_cost = $item[2];
                    $object->save();
                }
                continue;
            }
            $keyHeaderLast = array_key_last($headers);
            $dateRange = $item->filter(function($value, $key) use ($keyHeaderLast) {
               return !is_null($value) && $key >= 4 && $key <= $keyHeaderLast;
            });
            $startKey = $dateRange->keys()->first();
            $endKey = $dateRange->keys()->last();
            $child  = [
                'name' => $item[0],
                'cost' => $item[2],
                'object_id' => $this->objectId,
                'start_time' => isset($headers[$startKey]) ? $headers[$startKey]['start'] : null,
                'end_time' => isset($headers[$endKey]) ? $headers[$endKey]['end'] : null,
            ];

            $children[$currentNumber][] = $child;

            foreach ($designDoc as $design) {
                similar_text($design->name, $item[0], $percent);
                if ($percent >= 80) {
                    $design->start_time = $child['start_time'];
                    $design->end_time = $child['end_time'];
                    $design->cost = $child['cost'];
                    $design->save();
                    break;
                }
            }
        }

        ContractChart::where('object_id', $this->objectId)->delete();

        foreach ($parent as $key => $item) {
            $contract = ContractChart::create($item);
            $newChildren = collect($children[$key])->map(function ($item) use ($contract) {
                $item['parent_id'] = $contract->id;
                return $item;
            });
            DB::table('contract_charts')->insert($newChildren->toArray());
        }
    }
}
