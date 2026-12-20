<?php

$localConfig = __DIR__ . '/google_config.local.php';

if (is_file($localConfig)) {
    return require $localConfig;
}

return [
    'client_id' => '',
    'client_secret' => '',
    'redirect_uri' => 'http://localhost/BOOK_SHOP/backend/auth/google.php'
];
