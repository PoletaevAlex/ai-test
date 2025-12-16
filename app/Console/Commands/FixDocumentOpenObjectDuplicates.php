<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ReferenceBooks\DocumentOpenObject;
use App\Enums\ReferenceBooks\DocumentOpenObjectEnum;

class FixDocumentOpenObjectDuplicates extends Command
{
    protected $signature = 'fix:document-objects';
    protected $description = 'Убирает дубликаты из document_objects_table';

    public function handle()
    {
        $this->info('Starting cleanup...');
        foreach (DocumentOpenObjectEnum::cases() as $enumCase) {
            $rows = DocumentOpenObject::where('system', $enumCase->value)
                ->orderBy('id')
                ->get();

            if ($rows->count() > 1) {
                $rows->shift();
                foreach ($rows as $duplicate) {
                    $duplicate->delete();
                }
            }
        }
        $this->info('Done.');
    }
}