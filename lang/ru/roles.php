<?php

return [
    \App\Enums\Roles\RoleNameEnum::ADMIN->value     => 'Администратор',

    'permissions' => [
        'modules' => [
            'applications' => 'Заявки',
            'chats' => 'Чаты',
            'customers' => 'Клиенты',
            'organizations' => 'Организации',
            'houses' => 'Дома',
            'users' => 'Сотрудники',
            'reports' => 'Отчеты',
            'roles' => 'Справочник: Роли',
            'positions' => 'Справочник: Должности',
            'schedules' => 'Справочник: График ОО',
            'categories' => 'Справочник: Категории',
            'branches' => 'Справочник: Филиалы',
            'resource_organizations' => 'Справочник: Ресурсные организации',
        ],
        'name_permissions' => [
            'open' => 'Открыт',
            'close' => 'Закрыт',
            'read' => 'Только просмотр',
        ]
    ]
];
