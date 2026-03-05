<?php

return [
    'adminEmail' => 'admin@example.com',
    'senderEmail' => 'noreply@example.com',
    'senderName' => 'Book Catalog',
    'smsPilotApiKey' => $_ENV['SMSPILOT_API_KEY'] ?? '',
];
