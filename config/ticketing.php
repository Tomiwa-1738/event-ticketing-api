<?php

return [
    // Secret used to HMAC-sign every ticket token. Never commit a real
    // value — set it in .env as TICKET_SIGNING_KEY. Generate one with:
    // php -r "echo bin2hex(random_bytes(32));"
    'signing_key' => env('TICKET_SIGNING_KEY'),
];
