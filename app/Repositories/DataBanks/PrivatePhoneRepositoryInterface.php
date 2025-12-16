<?php

declare(strict_types=1);

namespace App\Repositories\DataBanks;

use App\Dto\DataBanks\PrivatePhoneDto;
use App\Models\DataBanks\PrivatePhone;
use Illuminate\Database\Eloquent\Builder;

interface PrivatePhoneRepositoryInterface
{
    public function getPrivatePhone(): Builder;

    public function save(PrivatePhoneDto $dto): void;

    public function update(PrivatePhoneDto $dto, PrivatePhone $privatePhone): void;

    public function getFirstPhone(int $dataBankId): ?PrivatePhone;

    public function destroy(PrivatePhone $phone): void;
}
