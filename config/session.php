<?php
session_start();
$session_timeout = 3600;

if (isset($_SESSION['last_activity'])) {
    if (time() - $_SESSION['last_activity'] > $session_timeout) {
        session_destroy();
        unset($_SESSION);
        header("Location: ../auth/login.php?timeout=1");
        exit;
    }
}

$_SESSION['last_activity'] = time();

function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['username']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function isUser() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'user';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: ../auth/login.php");
        exit;
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        header("Location: ../pages/unauthorized.php");
        exit;
    }
}

function logout() {
    session_destroy();
    unset($_SESSION);
    header("Location: ../auth/login.php");
    exit;
}
?>