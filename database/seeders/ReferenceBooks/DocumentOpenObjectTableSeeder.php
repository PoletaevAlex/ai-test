<?php

namespace Database\Seeders\ReferenceBooks;

use App\Enums\ReferenceBooks\DocumentOpenObjectEnum;
use App\Models\ReferenceBooks\DocumentOpenObject;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DocumentOpenObjectTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (DocumentOpenObject::all()->count() === 0) {
            foreach (DocumentOpenObjectEnum::cases() as $item) {
                $document = new DocumentOpenObject();
                $document->name = __(sprintf('enums/documentOpenObject.%s', $item->value));
                $document->system = $item->value;
                $document->save();
            }
        }
    }
}
