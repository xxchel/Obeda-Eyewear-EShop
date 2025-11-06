<?php

if (session_status() === PHP_SESSION_NONE) {

  
    $session_options = [
        'cookie_lifetime' => 0,               
        'use_strict_mode' => true,           
        'use_only_cookies' => true,          
        'cookie_secure' => isset($_SERVER['HTTPS']), 
        'name' => 'obeda_session',           
    ];

    session_start($session_options);
}

if (!isset($_SESSION['initialized'])) {
    session_regenerate_id(true);
    $_SESSION['initialized'] = true;
}
?>
