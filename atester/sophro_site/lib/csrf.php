<?php
// lib/csrf.php

function csrf_init(): void {
  if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
  }
  if (empty($_SESSION['_csrf'])) {
    $_SESSION['_csrf'] = bin2hex(random_bytes(32));
  }
}

function csrf_token(): string {
  csrf_init();
  return $_SESSION['_csrf'];
}

function csrf_validate(): void {
  csrf_init();
  $token = $_POST['_csrf'] ?? '';
  if (!$token || !hash_equals($_SESSION['_csrf'], $token)) {
    http_response_code(419);
    exit('CSRF token mismatch.');
  }
}
