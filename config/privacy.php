<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Privacy Policy
    |--------------------------------------------------------------------------
    |
    | The organisation responsible for the personal data (the "verwerkings-
    | verantwoordelijke" under the GDPR / AVG) and how guests can reach it.
    | These details are shown on the public privacy policy page.
    |
    */

    'controller_name' => env('PRIVACY_CONTROLLER_NAME', 'Pinoké'),

    'contact_email' => env('PRIVACY_CONTACT_EMAIL', env('MAIL_FROM_ADDRESS')),

    'processor_name' => env('PRIVACY_PROCESSOR_NAME', 'LarsFixt'),

    'last_updated' => '2026-11-14',

];
