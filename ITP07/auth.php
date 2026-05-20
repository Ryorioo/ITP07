<?php
function requireLogin(): void {
  if (session_status() === PHP_SESSION_NONE) {
    session_start();
  }
  if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
  }
}

function currentUser(): array {
  return [
    'id'        => $_SESSION['user_id']   ?? 0,
    'username'  => $_SESSION['username']  ?? '',
    'full_name' => $_SESSION['full_name'] ?? '',
  ];
}
