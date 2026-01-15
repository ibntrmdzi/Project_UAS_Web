<?php
session_start();
$page = $_GET['page'] ?? 'login';

switch ($page) {
    case 'login':
        include 'modules/auth/login.php';
        break;

    case 'logout':
        include 'modules/auth/logout.php';
        break;

    case 'dashboard':
        include 'dashboard.php';
        break;

    case 'mahasiswa':
        include 'mahasiswa.php';
        break;

    default:
        include 'modules/auth/login.php';
        break;
}
