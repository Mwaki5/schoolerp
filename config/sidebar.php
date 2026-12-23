<?php

return [
    'brand' => [
        'route' => 'dashboard',
    ],

    'sections' => [
        [
            'items' => [
                [
                    'label' => 'Dashboard',
                    'route' => 'dashboard',
                    'active' => 'dashboard',
                    'icon' => 'dashboard',
                ],
                [
                    'label' => 'Profile',
                    'route' => 'profile.edit',
                    'active' => 'profile.*',
                    'icon' => 'profile',
                ],
            ],
        ],
        [
            'label' => 'Academic',
            'icon' => 'academic',
            'nested' => true,
            'collapsible' => true,
            'items' => [
                [
                    'label' => 'Departments',
                    'route' => 'departments.index',
                    'active' => 'departments.*',
                ],
                [
                    'label' => 'Courses',
                    'route' => 'courses.index',
                    'active' => 'courses.*',
                ],
            ],
        ],
    ],
];
