<?php

define('ROOT', dirname(__DIR__));
define('CONFIG', ROOT . '/config');
define('APP', ROOT . '/app');
define('VIEWS', ROOT . '/resources/views');
define('PUBLIC_PATH', ROOT . '/public');
define('UPLOADS', ROOT . '/uploads');

define('DB_HOST', 'localhost');
define('DB_NAME', 'the_graduates');
define('DB_USER', 'root');
define('DB_PASS', 'root');

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
define('BASE_URL', "{$protocol}://{$host}/the_graduates");
define('ASSETS_URL', BASE_URL . '/public/assets');

define('DEFAULT_IMAGE', 'default.jpg');

function profile_image_url(?string $path, string $seed = ''): string
{
    if (!$path || $path === 'default.jpg' || $path === 'profile_img.jpg') {
        $seed = $seed ?: 'default';
        return 'https://api.dicebear.com/7.x/avataaars/svg?seed=' . urlencode($seed);
    }
    return BASE_URL . '/uploads/' . $path;
}

define('ROLES', [
    'super_admin' => 'Super Admin',
    'admin'       => 'Admin',
    'executive'   => 'Executive',
    'graduate'    => 'Graduate',
    'general'     => 'General',
]);

define('PAYSTACK_PUBLIC_KEY', 'pk_test_31bc503f92703b5175d8a069b7786bccee5b9356');
define('PAYSTACK_SECRET_KEY', 'sk_test_8c2c49fae8e5b3c3e22bb8c4557f95e304522bd9');
define('PAYSTACK_URL', 'https://api.paystack.co');
