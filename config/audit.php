<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Audit Logging Enabled
    |--------------------------------------------------------------------------
    |
    | This option controls whether audit logging is enabled for the application.
    | When disabled, no audit logs will be written.
    |
    */
    'enabled' => env('AUDIT_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Audit Log Channel
    |--------------------------------------------------------------------------
    |
    | Specify which log channel should be used for audit logging.
    | This should match a channel defined in config/logging.php.
    |
    */
    'channel' => env('AUDIT_CHANNEL', 'audit'),

    /*
    |--------------------------------------------------------------------------
    | Auditable Events
    |--------------------------------------------------------------------------
    |
    | List of event types that should be audited.
    |
    */
    'events' => [
        'auth.login',
        'auth.logout',
        'user.created',
        'user.updated',
        'user.deleted',
        'role.assigned',
        'role.removed',
        'permission.granted',
        'permission.revoked',
    ],

    /*
    |--------------------------------------------------------------------------
    | Exclude Paths
    |--------------------------------------------------------------------------
    |
    | List of URL paths that should be excluded from audit logging.
    |
    */
    'exclude_paths' => [
        'api/v1/health',
        'api/documentation',
    ],
];
