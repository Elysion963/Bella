<?php
// public/logout.php
require_once __DIR__ . '/../app/lib/auth.php';
logout();
header('Location: /login.php');
exit;
