<?php

declare(strict_types=1);

namespace App\Services\Objects\Information;

use App\Models\Objects\ObjectModel;

class ProgressService
{
    private const BASE_PERCENT = 6;

    private const POINTS = [
        'information' => ['contract_id' => 1, 'subject' => 1, 'date' => 1, 'amount' => 1],
        'auctionDoc'     => 12,
        'designDocument' => [ 'user_id' => 4, 'data_bank_id' => 4, 'doc' => 4 ],
        'ird'            => 11,
        'tepObject'      => 11,
        'contractManager'=> 11,
        'official'       => 11,
        'paramTown'      => [ 'length' => 2, 'width' => 2, 'count_object' => 2, 'location' => 2, 'file' => 2 ],
        'gpr'            => [ 'contract' => 3, 'dateContract' => 3, 'design' => 3, 'smr' => 3 ]
    ];

    public function getPercent(ObjectModel $objectModel): int
    {
        $objectModel->loadMissing([
            'auctionDocuments',
            'designDocumentations',
            'irds',
            'tepObject',
            'contractManagers',
            'officials',
            'parameterTowns',
            'contractCharts'
        ]);

        $percent = self::BASE_PERCENT;

        $percent += $this->getInformation($objectModel);
        $percent += $this->getAuctionDoc($objectModel);
        $percent += $this->getDesignDocument($objectModel);
        $percent += $this->getIrd($objectModel);
        $percent += $this->getTepObject($objectModel);
        $percent += $this->getContractManager($objectModel);
        $percent += $this->getOfficial($objectModel);
        $percent += $this->getParamTown($objectModel);
        $percent += $this->getGpr($objectModel);
        return $percent;
    }

    private function getInformation(ObjectModel $objectModel): int{
        $percent = 0;
        if ($objectModel->contract_id !== null) {
            $percent += self::POINTS['information']['contract_id'];
        }
        if ($objectModel->subject !== null) {
            $percent += self::POINTS['information']['subject'];
        }
        if ($objectModel->date !== null) {
            $percent += self::POINTS['information']['date'];
        }
        if ($objectModel->amount !== null) {
            $percent += self::POINTS['information']['amount'];
        }
        return $percent;
    }

    private function getGpr(ObjectModel $objectModel): int
    {
        $percent = 0;
        if ($objectModel->contractCharts->isNotEmpty()) {
            $percent += self::POINTS['gpr']['contract'];
        }
        if ($objectModel->contractCharts->whereNotNull('start_time')->isNotEmpty()) {
            $percent += self::POINTS['gpr']['dateContract'];
        }
        if ($objectModel->designDocumentations->isNotEmpty()) {
            $percent += self::POINTS['gpr']['design'];
        }
        //TODO необходимы еще добавить для графика СМР
        return $percent;
    }

    private function getAuctionDoc(ObjectModel $objectModel): int
    {
        return $objectModel->auctionDocuments->whereNotNull('file')->isNotEmpty()
            ? self::POINTS['auctionDoc']
            : 0;
    }

    private function getDesignDocument(ObjectModel $objectModel): int
    {
        $points = 0;

        if ($objectModel->user_id !== null) {
            $points += self::POINTS['designDocument']['user_id'];
        }

        if ($objectModel->data_bank_id !== null) {
            $points += self::POINTS['designDocument']['data_bank_id'];
        }

        if ($objectModel->designDocumentations
            ->whereNotNull('user_id')
            ->whereNotNull('completion_date')
            ->isNotEmpty()
        ) {
            $points += self::POINTS['designDocument']['doc'];
        }

        return $points;
    }

    private function getIrd(ObjectModel $objectModel): int
    {
        return $objectModel->irds->whereNotNull('file')->isNotEmpty()
            ? self::POINTS['ird']
            : 0;
    }

    private function getTepObject(ObjectModel $objectModel): int
    {
        return $objectModel->tepObject->isNotEmpty()
            ? self::POINTS['tepObject']
            : 0;
    }

    private function getContractManager(ObjectModel $objectModel): int
    {
        return $objectModel->contractManagers->isNotEmpty()
            ? self::POINTS['contractManager']
            : 0;
    }

    private function getOfficial(ObjectModel $objectModel): int
    {
        return $objectModel->officials->isNotEmpty()
            ? self::POINTS['official']
            : 0;
    }

    private function getParamTown(ObjectModel $objectModel): int
    {
        $points = 0;

        if ($objectModel->length !== null) {
            $points += self::POINTS['paramTown']['length'];
        }
        if ($objectModel->width !== null) {
            $points += self::POINTS['paramTown']['width'];
        }
        if ($objectModel->count_object !== null) {
            $points += self::POINTS['paramTown']['count_object'];
        }
        if ($objectModel->location !== null) {
            $points += self::POINTS['paramTown']['location'];
        }
        if ($objectModel->parameterTowns->whereNotNull('file')->isNotEmpty()) {
            $points += self::POINTS['paramTown']['file'];
        }
        return $points;
    }
}
