<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

if ($requestUri === '/registration') {
    if ($requestMethod === 'GET') {
        require_once __DIR__ . '/registration/registration_form.php';
    } elseif ($requestMethod === 'POST') {
        require_once __DIR__ . '/registration/handle_registration_form.php';
    } else {
        echo "$requestMethod для адреса $requestUri не поддерживаеться";
    }
} elseif ($requestUri === '/login') {
    if ($requestMethod === 'GET') {
        require_once __DIR__ . '/login/login_form.php';
    } elseif ($requestMethod === 'POST') {
        require_once __DIR__ . '/login/handle_login.php';
    } else {
        echo "$requestMethod для адреса $requestUri не поддерживаеться";
    }
} elseif ($requestUri === '/profile') {
    if ($requestMethod === 'GET') {
        require_once __DIR__ . '/profile/profile.php';
    }
} elseif ($requestUri === '/profile/edit') {
    if ($requestMethod === 'GET') {
        require_once __DIR__ . '/editProfile/profile_edit.php';
    } elseif ($requestMethod === 'POST') {
        require_once __DIR__ . '/editProfile/profile_edit.php';
    }
} elseif($requestUri === '/' || $requestUri === '/catalog') {
    require_once __DIR__ . '/catalog/catalog.php';
} elseif ($requestUri === '/cart/add') {
    if ($requestMethod === 'GET') {
        require_once __DIR__ . '/addProduct/add_product_form.php';
    } elseif ($requestMethod === 'POST') {
        require_once __DIR__ . '/addProduct/handle_add_product.php';
    }
} elseif ($requestUri === '/cart') {
    require_once __DIR__ . '/cart/cart.php';
} else {
    http_response_code(404);
    require_once __DIR__ . '/404.php';
}

