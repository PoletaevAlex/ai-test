<?php

namespace Database\Seeders\ReferenceBooks;

use App\Enums\ReferenceBooks\StatusFileEnum;
use App\Models\ReferenceBooks\StatusFile;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatusFileTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (StatusFile::all()->count() === 0) {
            $data = [
                StatusFileEnum::CHECK->value =>  '#FFFFFF',
                StatusFileEnum::NEED_CORRECTION->value => '#FFFFFF',
                StatusFileEnum::AGREED->value => '#FFFFFF',
                StatusFileEnum::CANCELLED->value => '#FFFFFF'
            ];
            foreach ($data as $key => $item) {
                $linkPortal = new StatusFile();
                $linkPortal->name = __(sprintf('enums/reference_books.status_files.%s', $key));
                $linkPortal->color = $item;
                $linkPortal->system = $key;
                $linkPortal->save();
            }
        }
    }
}
