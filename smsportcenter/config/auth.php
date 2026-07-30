<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';

// Belum login
if (!isset($_SESSION['login'])) {

    header("Location: " . BASE_URL . "login.php");
    exit;
}

// Role tidak sesuai
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {

    header("Location: " . BASE_URL . "login.php");
    exit;
}