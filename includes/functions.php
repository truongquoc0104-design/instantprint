<?php

function sanitize($value)
{
    return htmlspecialchars(
        trim($value),
        ENT_QUOTES,
        'UTF-8'
    );
}

function redirect($url)
{
    header("Location: $url");
    exit;
}

function isLoggedIn()
{
    return isset($_SESSION['admin_id']);
}

function getAdminName()
{
    return $_SESSION['admin_name'] ?? '';
}

function generateUUID()
{
    return sprintf(
        '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0x0fff) | 0x4000,
        mt_rand(0, 0x3fff) | 0x8000,
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff)
    );
}

function setFlash($type, $message)
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function showFlash()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION['flash'])) {
        return;
    }

    $type = $_SESSION['flash']['type'];
    $message = $_SESSION['flash']['message'];

    $class = 'alert-info';

    if ($type === 'success') {
        $class = 'alert-success';
    } elseif ($type === 'error') {
        $class = 'alert-error';
    } elseif ($type === 'warning') {
        $class = 'alert-warning';
    }

    echo '
    <div class="custom-alert ' . $class . '" role="alert">
        ' . htmlspecialchars($message) . '
    </div>
    ';

    unset($_SESSION['flash']);
}