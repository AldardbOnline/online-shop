<?php

$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

if ($requestUri === '/registration') {
    if ($requestMethod === 'GET') {
        require_once __DIR__ . '/registration_form.php';
    } elseif ($requestMethod === 'POST') {
        require_once __DIR__ . '/handle_registration_form.php';
    } else {
        echo "$requestMethod для адреса $requestUri не поддерживаеться";
    }
} elseif ($requestUri === '/login') {
    if ($requestMethod === 'GET') {
        require_once __DIR__ . '/login_form.php';
    } elseif ($requestMethod === 'POST') {
        require_once __DIR__ . '/handle_login.php';
    } else {
        echo "$requestMethod для адреса $requestUri не поддерживаеться";
    }
} elseif ($requestUri === '/profile') {
    if ($requestMethod === 'GET') {
        require_once __DIR__ . '/profile.php';
    }
} elseif ($requestUri === '/profile/edit') {
    if ($requestMethod === 'GET') {
        require_once __DIR__ . '/profile_edit.php';
    } elseif ($requestMethod === 'POST') {
        require_once __DIR__ . '/profile_edit.php';
    }
} elseif($requestUri === '/' || $requestUri === '/catalog') {
    require_once __DIR__ . '/catalog.php';
} else {
    http_response_code(404);
    require_once __DIR__ . '/404.php';
}
