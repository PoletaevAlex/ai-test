<?php

namespace App\Imports\Objects;

use App\Models\Objects\Design\Estimate;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\BeforeSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CostCardImport implements ToCollection, WithChunkReading, WithEvents
{
    public int $objectId;
    private ?Worksheet $sheet = null;

    private const REQUIRED_SLUG_NAME = 'vid_rabot';
    private const MONEY_SLUGS = [
        'stoimost_po_dogovoru',
        'stoimost_po_smete_s_nds_vzis_i_nr',
        'raznica_v_sootnosenii_ot_dogovornoi_stoimosti_i_smety'
    ];

    private array $headerMap = [];
    private bool $headerFound = false;
    private bool $isFinished = false;
    private ?Collection $groupedEstimates = null;

    public function __construct(int $objectId)
    {
        $this->objectId = $objectId;
        $this->loadAndGroupEstimates();
    }

    public function registerEvents(): array
    {
        return [
            BeforeSheet::class => function (BeforeSheet $event) {
                $this->sheet = $event->getSheet()->getDelegate();
            },
        ];
    }

    private function loadAndGroupEstimates(): void
    {
        $estimates = Estimate::where('object_id', $this->objectId)->get();
        $this->groupedEstimates = $estimates->groupBy(function ($item) {
            if (!$item->file_name)
                return 'unknown';
            return $this->normalizeString(pathinfo($item->file_name, PATHINFO_FILENAME));
        });
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    public function collection(Collection $rows)
    {
        if ($this->isFinished) {
            return;
        }

        foreach ($rows as $rowIndex => $row) {

            $rowArray = $row->toArray();
            if (!$this->headerFound) {
                $rowSlugs = array_map(function ($cell) {
                    return $cell ? Str::slug($cell, '_') : '';
                }, $rowArray);

                $vidRabotIndex = array_search(self::REQUIRED_SLUG_NAME, $rowSlugs);

                if ($vidRabotIndex !== false) {
                    $currentMap = [self::REQUIRED_SLUG_NAME => $vidRabotIndex];
                    foreach (self::MONEY_SLUGS as $moneySlug) {
                        $slugIndex = array_search($moneySlug, $rowSlugs);
                        if ($slugIndex !== false) {
                            $currentMap[$moneySlug] = $slugIndex;
                        }
                    }

                    if (count($currentMap) > 1) {
                        $this->headerFound = true;
                        $this->headerMap = $currentMap;
                    }
                }
                continue;
            }


            $nameIndex = $this->headerMap[self::REQUIRED_SLUG_NAME];
            $excelRawName = $rowArray[$nameIndex] ?? null;

            if (empty($excelRawName)) {
                $this->isFinished = true;
                return;
            }

            $excelNormalized = $this->normalizeString((string) $excelRawName);
            $matches = $this->groupedEstimates->get($excelNormalized);

            if ($matches && $matches->count() > 0) {
                $contract = $this->getMappedValueWithLog($rowArray, $rowIndex, 'stoimost_po_dogovoru');
                $estimate = $this->getMappedValueWithLog($rowArray, $rowIndex, 'stoimost_po_smete_s_nds_vzis_i_nr');
                $diff = $this->getMappedValueWithLog($rowArray, $rowIndex, 'raznica_v_sootnosenii_ot_dogovornoi_stoimosti_i_smety');

                foreach ($matches as $matchModel) {
                    $matchModel->update([
                        'contract_cost' => $contract,
                        'estimate_cost' => $estimate,
                        'difference_ratio' => $diff,
                    ]);
                }
            }
        }
    }

    private function getMappedValueWithLog(array $rowArray, int $rowIndex, string $slugKey): ?float
    {
        if (!isset($this->headerMap[$slugKey])) {
            return null;
        }

        $colIndex0 = $this->headerMap[$slugKey];
        $rawValue = $rowArray[$colIndex0] ?? null;

        if (!is_string($rawValue) || !str_starts_with($rawValue, '=')) {
            return $this->parseMoney($rawValue);
        }

        $colIndex1 = $colIndex0 + 1;
        $excelRowIndex = $rowIndex + 1;

        try {
            $cell = $this->sheet->getCell([$colIndex1, $excelRowIndex]);

            $val = $cell->getOldCalculatedValue();

            if ($val !== null && $val !== '') {
                return $this->parseMoney($val);
            }
            $val = $cell->getCalculatedValue();
            return $this->parseMoney($val);

        } catch (\Throwable $e) {
            return null;
        }
    }

    private function normalizeString(?string $string): string
    {
        if (!$string)
            return '';
        if (str_starts_with($string, '='))
            return 'formula_skipped';
        $string = Str::lower($string);
        $string = str_replace('ё', 'е', $string);
        $string = preg_replace('/[^a-zа-я0-9]+/u', '', $string);
        return trim($string);
    }

    private function parseMoney($value): ?float
    {
        if ($value === null || $value === '')
            return null;
        if (is_float($value) || is_int($value))
            return (float) $value;

        if (is_string($value)) {
            if (str_starts_with($value, '#'))
                return null;
            $value = str_replace([' ', "\xC2\xA0"], '', $value);
            $value = str_replace(',', '.', $value);
            $value = preg_replace('/[^0-9.-]/', '', $value);
            return $value === '' ? null : (float) $value;
        }
        return null;
    }
}