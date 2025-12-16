<?php

declare(strict_types=1);

namespace App\Services\DataBanks;

use App\Dto\DataBanks\PrivatePhoneDto;
use App\Repositories\DataBanks\PrivatePhoneRepositoryInterface;

class PrivatePhoneService
{
    public function __construct(
        protected PrivatePhoneRepositoryInterface $phoneRepository
    )
    {}

    public function save(PrivatePhoneDto $dto): void
    {
        $phone = $this->phoneRepository->getFirstPhone($dto->dataBankId);
        if ($phone !== null && $dto->value == null) {
            $this->phoneRepository->destroy($phone);
            return;
        }
        if ($dto->value) {
            if ($phone !== null) {
                $this->phoneRepository->update($dto, $phone);
                return;
            }
            $this->phoneRepository->save($dto);
        }
    }
}
