<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Expertise;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Expertise\AdditionalAgreementDto;
use App\Models\Objects\Expertise\AdditionalAgreement;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Builder;

class AdditionalAgreementRepository implements AdditionalAgreementRepositoryInterface
{
    public function datatableBuilder(ObjectModel $objectModel): Builder
    {
        return AdditionalAgreement::select('id', 'name', 'number', 'file', 'file_name', 'type', 'final_date')
            ->where('object_id', $objectModel->id);
    }

    public function store(AdditionalAgreementDto $dto): AdditionalAgreement
    {
        return AdditionalAgreement::create($dto->toArray());
    }

    public function update(AdditionalAgreement $additionalAgreement, AdditionalAgreementDto $dto): void
    {
        $additionalAgreement->update($dto->toArray());
    }
}
