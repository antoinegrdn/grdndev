<?php
declare(strict_types=1);

function auth_check(): bool {
  return !empty($_SESSION['admin_id']) || !empty($_SESSION['is_demo']);
}

function auth_is_demo(): bool {
  return !empty($_SESSION['is_demo']);
}

function auth_require(): void {
  if (!auth_check()) {
    redirect(base_url('admin/login.php'));
  }
}

function auth_login(int $id, string $name, bool $isDemo = false): void {
  $_SESSION['admin_id'] = $id;
  $_SESSION['admin_name'] = $name;
  $_SESSION['is_demo'] = $isDemo ? 1 : 0;
}

function auth_logout(): void {
  unset($_SESSION['admin_id'], $_SESSION['admin_name'], $_SESSION['is_demo']);
}
