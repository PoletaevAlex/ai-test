<?php

declare(strict_types=1);

namespace App\Services\Ciphers;

use App\Enums\Objects\Design\DefaultStatusEnum;
use App\Enums\ReferenceBooks\StatusTzkEnum;
use App\Models\Objects\Design\CipherModel;
use App\Repositories\Objects\Design\CipherLogicInterface;
use App\Repositories\ReferenceBooks\StatusTzkRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class CipherLogicService implements CipherLogicServiceInterface
{
    public function __construct(
        protected CipherLogicInterface $repository,
        protected StatusTzkRepositoryInterface $statusTzkRepository
    ) {
    }

    public function getName(string $name): string
    {
        return preg_replace('/^\d{2}-\d{2}-\d{2}-\d{2}-\d{2}\s*/u', '', $name);
    }

    public function saveParent(CipherModel $model): void
    {
        $elements = $this->repository->getElementByCipher($model);
        if ($elements->isEmpty()) {
            return;
        }
        if ($elements->max('version') > $model->version) {
            $parent = $elements->whereNull('parent_id')->first();
            $model->parent_id = $parent->id;
            $model->save();
            return;
        }

        $parent = $elements->whereNull('parent_id')->first();
        $parent->statusOnOld();
        $parent->save();

        $this->repository->updateParent($model);
    }

    public function move(CipherModel $model): void
    {
        $newModel = $model->replicate();

        $newModel->agreed = false;
        $newModel->draft = !$model->draft;
        $newModel->parent_id = null;
        $newModel->version = 1;

        if (!$model->draft) {
            $model->color = true;
            $model->statusOnOld();
        }

        $newModel->statusOnNew();

        $model->save();
        $newModel->save();
        $elements = $this->repository->getElementByCipher($newModel);

        if ($elements->isNotEmpty()) {
            $newModel->version = $elements->max('version') + 1;
            $newModel->save();
        }
        $this->saveParent($newModel);
    }
}
