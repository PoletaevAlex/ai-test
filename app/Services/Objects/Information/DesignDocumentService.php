<?php

declare(strict_types=1);

namespace App\Services\Objects\Information;

use App\Models\Objects\DataTemplate;
use App\Models\Objects\DesignDocumentation;
use App\Models\Objects\ObjectModel;
use Illuminate\Support\Facades\DB;

class DesignDocumentService
{
    public function insertTemplate(ObjectModel $objectModel, DataTemplate $dataTemplate): void
    {
        $result = collect($dataTemplate->template)->map(function ($item, $key) use ($objectModel) {
            $item['number'] = $key + 1;
            $item['object_id'] = $objectModel->id;
            return $item;
        })->toArray();
        DB::transaction(function () use ($objectModel, $result) {
            DesignDocumentation::where('object_id', $objectModel->id)->delete();
            DB::table('design_documentations')->insert($result);
        });
    }
}
