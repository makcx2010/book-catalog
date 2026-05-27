<?php

return [
    'appName' => 'Каталог книг',
    'smsPilot' => [
        'apiKey' => getenv('SMSPILOT_API_KEY') ?: 'XXXXXXXXXXXXYYYYYYYYYYYYZZZZZZZZXXXXXXXXXXXXYYYYYYYYYYYYZZZZZZZZ',
        'sender' => getenv('SMSPILOT_SENDER') ?: 'SMSPILOT',
    ],
];
