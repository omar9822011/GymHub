<?php

return [
    'roles' => [
        'super_admin' => ['*'],

        'admin' => ['*'],

        'sub_admin' => [
            'dashboard.view',
            'members.view',
            'members.edit',
            'subscriptions.view',
            'subscriptions.edit',
            'classes.view',
            'classes.edit',
            'trainers.view',
            'workouts.view',
            'workouts.edit',
            'equipment.view',
            'equipment.edit',
            'payments.view',
            'payments.edit',
        ],
    ],
];
