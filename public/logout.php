<?php
require_once __DIR__ . '/../src/Models/User.php';

$user = new User();
$user->logout();

header("Location: /health_database_system/public/login.php");
exit();
