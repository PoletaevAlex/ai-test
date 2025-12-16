<?php

namespace Database\Seeders\Objects\Design;

use App\Enums\Folders\CategoryEnum;
use App\Enums\Objects\Design\FolderDesignEnum;
use App\Models\Folders\SystemCategoryFolder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DesignFolderSeeder extends Seeder
{
    public function run(): void
    {
        $documents = [
            FolderDesignEnum::ALL_FILES->value => 'Все файлы',
            FolderDesignEnum::UNASSIGNED->value => 'Нераспределенные',
            FolderDesignEnum::REQUIRES_CORRECTION->value => 'Требуют исправления',

            'Документы заявителя' => [
                'Письма',
                'Основание для проектирования',
                'Договор на разработку ПД и инженерных изысканий',
                'СРО (свидетельства саморегулируемых организаций)',
                'Сметы на ПиР',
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

            FolderDesignEnum::PROJECT_DOCUMENTATION->value => [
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

            'Результаты инженерных изысканий',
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
                $name = FolderDesignEnum::tryFrom($key) ? __('enums/folder.' . $key) : $key;
            }
            $newFolder = SystemCategoryFolder::firstOrCreate([
                'name' => $name,
                'type' => CategoryEnum::DESIGN->value
            ], [
                'system' => is_numeric($key) ? Str::slug($name) : (FolderDesignEnum::tryFrom($key) ? $key : Str::slug($key)),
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
                $name = FolderDesignEnum::tryFrom($key) ? __('enums/folder.' . $key) : $key;
            }
            $newFolder = SystemCategoryFolder::firstOrCreate([
                'name' => $name,
                'type' => CategoryEnum::DESIGN->value
            ], [
                'system' => is_numeric($key) ? Str::slug($name) : (FolderDesignEnum::tryFrom($key) ? $key : Str::slug($key)),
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
