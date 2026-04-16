<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Calendar Feature
    |--------------------------------------------------------------------------
    |
    | When disabled, the calendar is only accessible to Admin and Super Admin
    | users. Calendar observers (auto-creating events from visits) are also
    | disabled. Set to true to enable for all authenticated users.
    |
    */
    'calendar_enabled' => env('CALENDAR_ENABLED', false),
];
