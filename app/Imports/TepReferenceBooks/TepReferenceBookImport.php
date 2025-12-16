<?php

namespace App\Imports\TepReferenceBooks;

use App\Models\TepReferenceBooks\TepReferenceBook;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithStartRow;

class TepReferenceBookImport implements ToCollection, WithHeadingRow, WithChunkReading, WithStartRow
{
    /**
    * @param Collection $collection
    */
    public function collection(Collection $collection): void
    {
        $tepReferenceBooks = TepReferenceBook::all()->pluck('name');
        $insert = [];
        foreach ($collection as $item) {
            $address = $item->only(['ao_okrug', 'raion', 'adres'])->implode(', ');
            if ($tepReferenceBooks->contains($address)) {
                continue;
            }

            $parameters = $item->except(['ao_okrug', 'raion', 'adres'])
                ->filter(fn ($item) => $item !== null)
                ->map(function ($value, $key) {
                    return [
                        'id' => Carbon::now()->timestamp,
                        'name' => __(sprintf('imports/tep_reference_book.files.%s', $key)),
                        'unit' => $this->getUnit($key),
                        'value' => $value,
                    ];
                })
                ->values()
                ->toArray();
            $insert[] = [
                'address' => $address,
                'parameters' => json_encode($parameters, JSON_UNESCAPED_UNICODE|JSON_NUMERIC_CHECK),
            ];
        }
        if (count($insert)){
            DB::table('tep_reference_books')->insert($insert);
        }
    }

    public function getUnit (string $key): ?string
    {
        return match ($key) {
            'stroitelnyi_obieem',
            'rloshhpd_zastroiki_proekciia',
            'ploshhad_obshhaia',
            'fasad_ploshhad' => __('imports/tep_reference_book.unit.meter'),
            'etaznost_maks',
            'podieezdy',
            'kvartiry' =>  __('imports/tep_reference_book.unit.piece'),
            default => null,
        };
    }

    public function headingRow(): int
    {
        return 1;
    }

    public function chunkSize(): int
    {
        return 100;
    }

    public function startRow(): int
    {
        return 3;
    }
}
