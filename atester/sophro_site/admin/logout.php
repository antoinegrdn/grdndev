<?php
require_once __DIR__ . '/auth.php';
admin_session_start();
$_SESSION = [];
session_destroy();
header('Location: /admin/login.php');
exit;
