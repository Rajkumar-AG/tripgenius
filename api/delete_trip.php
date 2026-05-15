<?php
require_once __DIR__ . '/../includes/auth.php';
$user = require_login();
$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare("DELETE FROM trips WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $user['id']]);
header('Location: ' . BASE_URL . '/user/trips.php');
