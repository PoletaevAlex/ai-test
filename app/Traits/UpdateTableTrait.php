<?php

declare(strict_types=1);

namespace App\Traits;

use App\Dto\Objects\Design\UpdateFromTableDto;
use App\Models\UpdateModelTableInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

trait UpdateTableTrait
{
    public function updateFromTable(UpdateModelTableInterface $model, UpdateFromTableDto $dto): void
    {
        $columnNullable = DB::table('information_schema.columns')
            ->where('table_name', $model->getTable())
            ->where('column_name',  $dto->name)
            ->value('is_nullable');

        if ($columnNullable === 'NO' && $dto->value === null) {
            throw ValidationException::withMessages([$dto->name => __('message.required_element')]);
        }
        if (in_array(
            DB::getSchemaBuilder()->getColumnType($model->getTable(), $dto->name),
            ['bool', 'boolean'], true)
        ) {
            $model->{$dto->name} = !$model->{$dto->name};
            $model->save();
            return;
        }
        $model->{$dto->name} = $dto->value;
        $model->save();
    }
}
