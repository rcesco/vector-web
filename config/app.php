<?php

return [
    'name' => $_ENV['APP_NAME'] ?? 'VecView EPI System',
    'env' => $_ENV['APP_ENV'] ?? 'production',
    'debug' => $_ENV['APP_DEBUG'] === 'true',
    'url' => $_ENV['APP_URL'] ?? 'http://localhost:8000',
];
