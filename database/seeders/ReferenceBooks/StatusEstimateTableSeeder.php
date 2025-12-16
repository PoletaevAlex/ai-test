<?php

namespace Database\Seeders\ReferenceBooks;

use App\Enums\ReferenceBooks\StatusEstimateEnum;
use App\Models\ReferenceBooks\StatusEstimate;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatusEstimateTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (StatusEstimate::all()->count() === 0) {
            $data = [
                StatusEstimateEnum::CHECK->value =>  '#FFFFFF',
                StatusEstimateEnum::NEED_CORRECTION->value => '#FFFFFF',
                StatusEstimateEnum::AGREED->value => '#FFFFFF',
                StatusEstimateEnum::CANCELLED->value => '#FFFFFF'
            ];
            foreach ($data as $key => $item) {
                $linkPortal = new StatusEstimate();
                $linkPortal->name = __(sprintf('enums/reference_books.status_estimates.%s', $key));
                $linkPortal->color = $item;
                $linkPortal->system = $key;
                $linkPortal->save();
            }
        }
    }
}
