<?php
// Copy to pigeon-config.php in the folder that CONTAINS the api.divertydev.com
// folder on LWS (outside the web root, so it can never be downloaded).
// pigeon.php and notify.php go IN the api.divertydev.com folder. Never commit the real file.
return [
    'db_dsn'  => 'mysql:host=localhost;dbname=TA_BASE;charset=utf8mb4',
    'db_user' => 'pigeon_api',
    'db_pass' => 'MOT_DE_PASSE',

    // Sites allowed to call the API from a browser.
    'origins' => ['https://piccione.divertydev.com', 'http://localhost:3011'],

    // Brevo (e-mail notification at arrival): https://app.brevo.com → SMTP & API → API keys
    'brevo_key'    => 'xkeysib-...',
    'mail_from'    => 'pigeon@divertydev.com',   // must be a sender validated in Brevo
    'site'         => 'https://piccione.divertydev.com',
];
