<?php

namespace Database\Seeders\ReferenceBooks;

use App\Enums\ReferenceBooks\LinkPortalEnum;
use App\Models\ReferenceBooks\LinkPortal;
use Illuminate\Database\Seeder;

class LinkPortalTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (LinkPortal::all()->count() === 0) {
            $data = [
                LinkPortalEnum::MGE->value =>  'https://exp.mos.ru/contacts/reception/?agree=124723d4e5fe2d016200014ef72f33d3',
                LinkPortalEnum::PSD->value =>  'https://fond.mos.ru/contacts/zapis-na-priem-podryadnykh-organizatsi/',
                LinkPortalEnum::DKN->value =>  'https://www.mos.ru/feedback/reception/?department=20488090'
            ];
            foreach ($data as $key => $item) {
                $linkPortal = new LinkPortal();
                $linkPortal->name = __(sprintf('enums/reference_books.link_portal.%s', $key));
                $linkPortal->url = $item;
                $linkPortal->system = $key;
                $linkPortal->save();
            }
        }
    }
}
