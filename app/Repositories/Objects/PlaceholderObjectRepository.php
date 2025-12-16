<?php
declare(strict_types=1);

namespace App\Repositories\Objects;

use App\Enums\Placeholders\ContractPlaceholderEnum;
use App\Enums\Placeholders\ExpertisePlaceholderEnum;
use App\Enums\Placeholders\ObjectPlaceholderEnum;
use App\Enums\Placeholders\TownPlaceholderEnum;
use App\Models\Contracts\Contract;
use App\Models\DataBanks\Customer;
use App\Models\DataBanks\DataBank;
use App\Models\Objects\Expertise\ExpertiseInfo;
use App\Models\Objects\ObjectModel;
use Carbon\Carbon;
use Illuminate\Database\Query\JoinClause;

class PlaceholderObjectRepository implements PlaceholderObjectRepositoryInterface
{
    public function findDataForTemplate(int $id): ?ObjectModel
    {

        $data = ObjectModel::selectRaw(
            sprintf(
                "objects.subject as %s,
                     objects.date as %s,
                     objects.address as %s,
                     objects.county as %s,
                     objects.district as %s,
                     objects.start_job as %s,
                     objects.end_job as %s,
                     objects.length as %s,
                     objects.width as %s,
                     objects.count_object as %s,
                     objects.location as %s,
                     customers.fio as %s,
                     contracts.subject as %s,
                     contracts.date as %s,
                     contracts.start_job as %s,
                     contracts.end_job as %s,
                     contracts.amount as %s,
                     contracts.amount as %s,
                     CONCAT(contracts.subject,' №', contracts.number, ' - ', customers.fio) as %s,
                     CONCAT(objects.subject,' №', contracts.number, ' - ', customers.fio) as %s,
                     expertise_infos.agreement as %s, 
                     expertise_infos.date as %s, 
                     expertise_infos.number as %s, 
                     expertise_infos.address as %s, 
                     expertise_infos.invoice as %s, 
                     expertise_infos.cost as %s,
                     expertise_infos.period as %s,
                     expertise_infos.period_additional as %s,
                     data_banks.fio as %s
                    ",
                ObjectPlaceholderEnum::OBJECT_SUBJECT->value,
                ObjectPlaceholderEnum::OBJECT_DATE->value,
                ObjectPlaceholderEnum::OBJECT_ADDRESS->value,
                ObjectPlaceholderEnum::OBJECT_COUNTY->value,
                ObjectPlaceholderEnum::OBJECT_DISTRICT->value,
                ObjectPlaceholderEnum::OBJECT_START_JOB->value,
                ObjectPlaceholderEnum::OBJECT_END_JOB->value,
                TownPlaceholderEnum::LENGTH->value,
                TownPlaceholderEnum::WIDTH->value,
                TownPlaceholderEnum::OBJECT_COUNT->value,
                TownPlaceholderEnum::LOCATION->value,
                ObjectPlaceholderEnum::OBJECT_CUSTOMER_NAME->value,
                ContractPlaceholderEnum::CONTRACT_SUBJECT->value,
                ContractPlaceholderEnum::CONTRACT_DATE->value,
                ContractPlaceholderEnum::CONTRACT_START_JOB->value,
                ContractPlaceholderEnum::CONTRACT_END_JOB->value,
                ContractPlaceholderEnum::CONTRACT_AMOUNT->value,
                ObjectPlaceholderEnum::OBJECT_AMOUNT->value,
                ContractPlaceholderEnum::CONTRACT_CONTRACT->value,
                ObjectPlaceholderEnum::OBJECT_CONTRACT->value,
                ExpertisePlaceholderEnum::EXPERTISE_AGREEMENT->value,
                ExpertisePlaceholderEnum::EXPERTISE_DATE->value,
                ExpertisePlaceholderEnum::EXPERTISE_NUMBER->value,
                ExpertisePlaceholderEnum::EXPERTISE_ADDRESS->value,
                ExpertisePlaceholderEnum::EXPERTISE_INVOICE->value,
                ExpertisePlaceholderEnum::EXPERTISE_COST->value,
                ExpertisePlaceholderEnum::EXPERTISE_PERIOD->value,
                ExpertisePlaceholderEnum::EXPERTISE_PERIOD_ADDITIONAL->value,
                ExpertisePlaceholderEnum::EXPERTISE_EXPERT->value,
            )
        )
            ->where('objects.id', '=', $id)
            ->leftJoinSub(Customer::query(), 'customers', function (JoinClause $join) {
                $join->on('customers.id', '=', 'objects.customer_id');
            })
            ->leftJoinSub(Contract::query(), 'contracts', function (JoinClause $join) {
                $join->on('contracts.id', '=', 'objects.contract_id');
            })
            ->leftJoinSub(ExpertiseInfo::query(), 'expertise_infos', function (JoinClause $join) {
                $join->on('expertise_infos.object_id', '=', 'objects.id');
            })
            ->leftJoinSub(DataBank::query(), 'data_banks', function (JoinClause $join) {
                $join->on('data_banks.id', '=', 'expertise_infos.expert');
            })
            ->first();

        $datePlaceholders = [
            ObjectPlaceholderEnum::OBJECT_DATE->value,
            ObjectPlaceholderEnum::OBJECT_START_JOB->value,
            ObjectPlaceholderEnum::OBJECT_END_JOB->value,
            ContractPlaceholderEnum::CONTRACT_DATE->value,
            ContractPlaceholderEnum::CONTRACT_START_JOB->value,
            ContractPlaceholderEnum::CONTRACT_END_JOB->value,
            ExpertisePlaceholderEnum::EXPERTISE_DATE->value,
        ];

        foreach ($datePlaceholders as $placeholder) {
            if ($data->{$placeholder}) {
                $data->{$placeholder} = Carbon::parse($data->{$placeholder})->format('d.m.Y');
            }
        }

         $periodArrayPlaceholders = [
            ExpertisePlaceholderEnum::EXPERTISE_PERIOD->value,
            ExpertisePlaceholderEnum::EXPERTISE_PERIOD_ADDITIONAL->value,
        ];

        foreach ($periodArrayPlaceholders as $placeholder) {
            $value = $data->{$placeholder};

            if (empty($value)) {
                continue;
            }

            $dates = is_string($value) ? json_decode($value, true) : $value;

            if (is_array($dates) && count($dates) >= 2) {
                $start = Carbon::parse($dates[0])->format('d.m.Y');
                $end   = Carbon::parse($dates[1])->format('d.m.Y');
                
                $data->{$placeholder} = "{$start} - {$end}";
            } else {
                $data->{$placeholder} = '';
            }
        }

        return $data;
    }
}