<?php
require_once __DIR__ . '/../src/errors.php';
require_once __DIR__ . '/../src/session.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION = [];
    session_destroy();
}
header('Location: login.php');
exit;
