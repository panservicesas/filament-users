<?php

use App\Models\User;
use Filament\Pages\Enums\SubNavigationPosition;
use Panservice\FilamentUsers\Filament\Resources\UserResource;
use Panservice\FilamentUsers\Notifications\NewCredentials;

return [
    'resource' => [
        'slug' => 'users',
        'group' => null,
        'cluster' => null,
        'sub_navigation_position' => SubNavigationPosition::Start,
        'class' => UserResource::class,
        'model' => User::class,
        'roles' => [
            'type' => 'select', // can be 'select' or 'checkbox'
            'multiple' => false,
        ],
        'datetime_format' => 'd/m/Y H:i:s',
        'filters' => [
            'date_format' => 'd/m/Y',
        ],
        'global_search' => [
            'title' => '',
            'attributes' => [],
            'enabled' => false,
        ],
    ],
    'email' => [
        'logo' => null,
        'footer_text' => null,
        'layout' => 'filament-users::layouts.email',
    ],
    'notifications' => [
        // must extend Panservice\FilamentUsers\Notifications\NewCredentials
        'new_credentials' => NewCredentials::class,
    ],
];
