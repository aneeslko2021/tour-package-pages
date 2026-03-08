<?php

declare(strict_types=1);

return [
    'app_name' => 'ZenTrail Tours',
    'base_url' => getenv('APP_URL') ?: 'http://localhost:8000',
    'env' => getenv('APP_ENV') ?: 'production',
    'debug' => (bool) (getenv('APP_DEBUG') ?: false),
    'timezone' => 'UTC',
    'csrf_token_name' => '_csrf',
    'session_name' => 'zentrail_admin_session',
    'cache_ttl' => 300,
    'upload_path' => __DIR__ . '/../uploads/package-images',
    'allowed_image_types' => ['image/jpeg', 'image/png', 'image/webp'],
    'max_upload_size' => 5 * 1024 * 1024,
];
