<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Full-page component layout
    |--------------------------------------------------------------------------
    |
    | Livewire 4 renamed the "layout" setting to "component_layout" and defaults
    | to a new layouts::app view. The application already has a single app
    | layout at components/layouts/app.blade.php, so keep full-page components
    | using it after the Livewire 3 -> 4 upgrade.
    |
    */
    'component_layout' => 'components.layouts.app',
];
