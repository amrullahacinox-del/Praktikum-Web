<?php
declare(strict_types=1);

// =============================================
// CAHAYA ILMU - SESSION CONFIGURATION
// =============================================

if (session_status() === PHP_SESSION_NONE) {

    session_name('CAHAYA_ILMU_SESSION');

    $isHttps = (
        isset($_SERVER['HTTPS']) &&
        $_SERVER['HTTPS'] !== 'off'
    );

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_set_cookie_params([

        'lifetime' => 0,

        'path' => '/cahaya-ilmu/',

        'domain' => '',

        'secure' => $isHttps,

        'httponly' => true,

        'samesite' => 'Lax'

    ]);

    session_start();

}
