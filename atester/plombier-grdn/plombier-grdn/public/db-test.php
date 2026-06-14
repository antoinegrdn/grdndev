<?php
require_once __DIR__ . '/../src/bootstrap.php';

try {
  db();
  echo "DB OK";
} catch (Throwable $e) {
  echo "DB ERROR: " . $e->getMessage();
}
