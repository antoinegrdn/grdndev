<?php
// admin/auth.php
require_once __DIR__ . '/../lib/helpers.php';

function admin_session_start(): void {
  $cfg = config();
  if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name($cfg['admin']['session_name'] ?? 'SOPHRO_ADMIN');
    session_start();
  }
}

function admin_logged_in(): bool {
  admin_session_start();
  return !empty($_SESSION['admin_id']);
}

function admin_require_login(): void {
  if (!admin_logged_in()) {
    redirect('/admin/login.php');
  }
}
