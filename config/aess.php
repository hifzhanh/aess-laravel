<?php

return [
    // NGO admins can see children's records, so an NGO account needs this code. Change it on the live server.
    'ngo_signup_code' => env('AESS_NGO_CODE', 'AESS-NGO-2026'),
];
