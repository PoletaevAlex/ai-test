<?php

declare(strict_types=1);

namespace App\Repositories\DataBanks;

use App\Dto\DataBanks\PrivatePhoneDto;
use App\Models\DataBanks\PrivatePhone;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

class PrivatePhoneRepository implements PrivatePhoneRepositoryInterface
{
    public function getPrivatePhone(): Builder
    {
        return PrivatePhone::select('data_bank_id', 'value')
            ->where('user_id', Auth::user()->id)
            ->groupBy('data_bank_id', 'value');
    }

    public function save(PrivatePhoneDto $dto): void
    {
        PrivatePhone::create($dto->toArray());
    }

    public function update(PrivatePhoneDto $dto, PrivatePhone $privatePhone): void
    {
        $privatePhone->value = $dto->value;
        $privatePhone->save();
    }

    public function getFirstPhone(int $dataBankId): ?PrivatePhone
    {
        return PrivatePhone::where('user_id', Auth::user()->id)
            ->where('data_bank_id', $dataBankId)
            ->first();
    }

    public function destroy(PrivatePhone $phone): void
    {
        $phone->delete();
    }
}
