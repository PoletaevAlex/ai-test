<?php

namespace Database\Seeders\ReferenceBooks;

use App\Enums\ReferenceBooks\StatusTzkEnum;
use App\Models\ReferenceBooks\StatusTzk;

use Illuminate\Database\Seeder;

class StatusTzkTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (StatusTzk::all()->count() === 0) {
            $data = [
                StatusTzkEnum::CHECK->value =>  '#FFFFFF',
                StatusTzkEnum::NEED_CORRECTION->value => '#FFFFFF',
                StatusTzkEnum::AGREED->value => '#FFFFFF',
                StatusTzkEnum::CANCELLED->value => '#FFFFFF'
            ];
            foreach ($data as $key => $item) {
                $linkPortal = new StatusTzk();
                $linkPortal->name = __(sprintf('enums/reference_books.status_tzk.%s', $key));
                $linkPortal->color = $item;
                $linkPortal->system = $key;
                $linkPortal->save();
            }
        }
    }
}
