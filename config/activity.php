<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Activity Log Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains the configuration for activity logging.
    |
    */

    'enabled' => env('ACTIVITY_LOG_ENABLED', true),

    'log_level' => env('ACTIVITY_LOG_LEVEL', 'info'),

    'log_events' => [
        'user.created',
        'user.updated',
        'user.deleted',
        'user.login',
        'user.logout',
        'courrier.created',
        'courrier.updated',
        'courrier.deleted',
        'courrier.transition',
    ],

    'exclude_fields' => [
        'password',
        'password_confirmation',
        'current_password',
        'new_password',
    ],
]; 