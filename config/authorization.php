<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Permission catalogue
    |--------------------------------------------------------------------------
    |
    | Permissions are named action boundaries, not workflow code. Domain
    | modules opt in by applying the permission middleware to a route or by
    | calling SchoolPermissions directly from a server-side action.
    |
    */

    'permissions' => [
        'school.view' => ['label' => 'View the authorised school context'],
        'school_identifiers.view' => ['label' => 'View school identifiers'],
        'school_settings.view' => ['label' => 'View school settings'],
        'school_settings.manage' => ['label' => 'Update school settings'],
        'academic_calendar.view' => ['label' => 'View academic calendars'],
        'academic_calendar.manage' => ['label' => 'Create and update academic calendars'],
        'academic_structure.view' => ['label' => 'View school structure configuration'],
        'academic_structure.manage' => ['label' => 'Create and update school structure configuration'],
        'learners.view' => ['label' => 'View school learner records'],
        'learners.manage' => ['label' => 'Register and correct school learner records'],
        'roles.view' => ['label' => 'View role assignments'],
        'roles.manage' => ['label' => 'Assign and remove school roles'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Role catalogue
    |--------------------------------------------------------------------------
    |
    | The database stores only role assignments. Role contents remain in
    | configuration so future roles can be added without schema changes or
    | hardcoded workflow checks. The bootstrap admin role uses '*' to receive
    | future permissions automatically and should be assigned sparingly.
    |
    */

    'roles' => [
        'school_member' => [
            'label' => 'School member',
            'permissions' => [
                'school.view',
                'school_identifiers.view',
                'school_settings.view',
                'academic_calendar.view',
                'academic_structure.view',
            ],
        ],
        'school_editor' => [
            'label' => 'School editor',
            'permissions' => [
                'school.view',
                'school_identifiers.view',
                'school_settings.view',
                'school_settings.manage',
                'academic_calendar.view',
                'academic_calendar.manage',
                'academic_structure.view',
                'academic_structure.manage',
            ],
        ],
        'role_viewer' => [
            'label' => 'Role viewer',
            'permissions' => [
                'school.view',
                'roles.view',
            ],
        ],
        'school_admin' => [
            'label' => 'School administrator',
            'permissions' => ['*'],
        ],
    ],

    'assignment_sources' => [
        'domain' => ['label' => 'Domain action'],
        'cli' => ['label' => 'Operator command'],
        'import' => ['label' => 'Controlled import'],
    ],

];
