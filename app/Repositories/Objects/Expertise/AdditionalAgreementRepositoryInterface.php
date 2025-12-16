<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Expertise;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Expertise\AdditionalAgreementDto;
use App\Models\Objects\Expertise\AdditionalAgreement;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

interface AdditionalAgreementRepositoryInterface
{
    public function datatableBuilder(ObjectModel $objectModel): Builder;

    public function store(AdditionalAgreementDto $dto): AdditionalAgreement;

    public function update(AdditionalAgreement $additionalAgreement, AdditionalAgreementDto $dto): void;
}
