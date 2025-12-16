<?php

namespace App\Imports;

use App\Enums\DataBanks\DataBankTypeEnum;
use App\Models\DataBanks\DataBank;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class DataBankImport implements ToCollection, WithHeadingRow, WithChunkReading
{

    public function __construct(protected DataBankTypeEnum $typeEnum)
    {
    }

    /**
     * @param Collection $collection
     */
    public function collection(Collection $collection)
    {
        $dataBanks = DataBank::where('type', $this->typeEnum->value)->pluck('fio');
        $dataBankNumber = DataBank::where('type', $this->typeEnum->value)->max('number') ?: 0;
        $insert = [];
        foreach ($collection as $item) {
            if ($dataBanks->contains($item['fio'])) {
                continue;
            }
            $dataBankNumber++;
            $insert[] = [
                'position' => $item['dolznost'],
                'fio' => $item['fio'],
                'county' => in_array($this->typeEnum->value, [
                    DataBankTypeEnum::CUSTOMER->value,
                    DataBankTypeEnum::LOCAL_BODIES->value], true) ? $item['okrug'] : null,
                'district' => in_array($this->typeEnum->value, [
                    DataBankTypeEnum::CUSTOMER->value,
                    DataBankTypeEnum::LOCAL_BODIES->value], true) ? $item['raion'] : null,
                'address' => $item['adres'],
                'phone' => $item['obshhedostupnyi_telefon'],
                'email' => $item['email'],
                'contact_person' => in_array($this->typeEnum->value, [
                    DataBankTypeEnum::CUSTOMER->value,
                    DataBankTypeEnum::LOCAL_BODIES->value], true) ? $item['kontaktnoe_lico'] : null,
                'organization' => in_array($this->typeEnum->value, [
                    DataBankTypeEnum::SUBCONTRACTOR->value,
                    DataBankTypeEnum::OTHER_CONTACT->value], true) ? $item['organizaciia'] : null,
                'designation_organization' => in_array($this->typeEnum->value, [
                    DataBankTypeEnum::SUBCONTRACTOR->value,
                    DataBankTypeEnum::OTHER_CONTACT->value], true) ? $item['oboznacenie_organizacii'] : null,
                'number' => $dataBankNumber,
                'type' => $this->typeEnum->value
            ];
        }
        if (count($insert)){
            DB::table('data_banks')->insert($insert);
        }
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
        return 2;
    }
}
