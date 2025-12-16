<?php

namespace Database\Seeders\ReferenceBooks;

use App\Enums\ReferenceBooks\StatusDesignEnum;
use App\Models\ReferenceBooks\StatusDesign;
use Illuminate\Database\Seeder;

class StatusDesignTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (StatusDesign::all()->count() === 0) {
            $data = [
                StatusDesignEnum::CHECK->value =>  '#FFFFFF',
                StatusDesignEnum::NEED_CORRECTION->value => '#FFFFFF',
                StatusDesignEnum::AGREED->value => '#FFFFFF',
                StatusDesignEnum::CANCELLED->value => '#FFFFFF'
            ];
            foreach ($data as $key => $item) {
                $linkPortal = new StatusDesign();
                $linkPortal->name = __(sprintf('enums/reference_books.status_designs.%s', $key));
                $linkPortal->color = $item;
                $linkPortal->system = $key;
                $linkPortal->save();
            }
        }
    }
}
