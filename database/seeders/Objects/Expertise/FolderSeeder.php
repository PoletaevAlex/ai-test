<?php

namespace Database\Seeders\Objects\Expertise;

use App\Enums\Folders\CategoryEnum;
use App\Enums\Objects\Expertise\FolderEnum;
use App\Models\Folders\SystemCategoryFolder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FolderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $documents = [
            FolderEnum::ALL_FILES->value => 'Все файлы',
            FolderEnum::UNASSIGNED->value => 'Нераспределенные',
            FolderEnum::REQUIRES_CORRECTION->value => 'Требуют исправления',

            'Документы заявителя' => [
                'Письма',
                'Основание для проектирования',
                'Договор на разработку ПД и инженерных изысканий',
                'СРО (свидетельства саморегулируемых организаций)',
                FolderEnum::ESTIMATES_FOR_PIR->value => 'Сметы на ПиР',
                'Задание на проектирование',
                'Задания на выполнение инженерных изысканий',
                'Внешние инженерные сети и конструктивные решения фундаментов',
                'Положительное заключение экспертизы для ПД повторного использования',
                'Справка с указанием разделов, полностью соответствующих ПД повторного использования',
                'Документ, подтверждающий право на использование ПД повторного использования',
                'Документ, подтверждающий аналогичность объекта для ПД повторного использования',
                'Машиночитаемые доверенности',
            ],

            'Документы по объекту' => [
                'Технические условия, СТУ',
                'Состав отчетно-технической документации',
                'Ситуационный план',
            ],

            FolderEnum::PROJECT_DOCUMENTATION->value => [
                'Пояснительная записка',
                'Схема планировочной организации земельного участка',
                'Объемно-планировочные и архитектурные решения',
                'Конструктивные решения',

                'Сведения об инженерном оборудовании, сетях и системах инженерно-технического обеспечения' => [
                    'Система электроснабжения',
                    'Система водоснабжения',
                    'Система водоотведения',
                    'Отопление, вентиляция и кондиционирование воздуха, тепловые сети',
                    'Сети связи',
                    'Система газоснабжения',
                ],

                'Технологические решения',
                'Проект организации строительства, включая проект организации работ по сносу',
                'Мероприятия по охране окружающей среды',
                'Мероприятия по обеспечению пожарной безопасности',
                'Требования к безопасной эксплуатации ОКС',
                'Мероприятия по обеспечению доступа инвалидов',
                'Смета на строительство/реконструкцию/капремонт/снос',
                'Иная документация, предусмотренная НПА',
                'ТИМ Модель',
            ],

            FolderEnum::ENGENIRING_RESEARCH_RESULT->value => 'Результаты инженерных изысканий',
            'Инженерно-геодезические изыскания',
            'Инженерно-геологические изыскания',
            'Инженерно-гидрометеорологические изыскания',
            'Инженерно-экологические изыскания',
            'Инженерно-геотехнические изыскания',
            'Обследования состояния грунтов оснований зданий и сооружений и их конструкций',
        ];

        $sort = 1;
        foreach ($documents as $key => $document) {
            $name = $document;
            if (is_array($document)) {
                $name = FolderEnum::tryFrom($key) ? __('enums/folder.' . $key) : $key;
            }
            $newFolder = SystemCategoryFolder::firstOrCreate([
                'name' => $name,
                'type' => CategoryEnum::EXPERTISE_FILE->value
            ], [
                'system' => is_numeric($key) ? Str::slug($name) :(FolderEnum::tryFrom($key) ? $key : Str::slug($key)),
                'sort' => $sort
            ]);
            $sort++;
            if (is_array($document)) {
                $this->saveChildren($newFolder, $document);
            }
        }
    }

    private function saveChildren(SystemCategoryFolder $categoryFolder, array $documents): void
    {
        $sort = 1;
        foreach ($documents as $key => $document) {
            $name = $document;
            if (is_array($document)) {
                $name = FolderEnum::tryFrom($key) ? __('enums/folder.' . $key) : $key;
            }
            $newFolder = SystemCategoryFolder::firstOrCreate([
                'name' => $name,
                'type' => CategoryEnum::EXPERTISE_FILE->value
            ], [
                'system' => is_numeric($key) ? Str::slug($name) : (FolderEnum::tryFrom($key) ? $key : Str::slug($key)),
                'parent_id' => $categoryFolder->id,
                'sort' => $sort
            ]);
            $sort++;
            if (is_array($document)) {
                $this->saveChildren($newFolder, $document);
            }
        }
    }
}
