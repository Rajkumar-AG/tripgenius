<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../lib/trip.php';

$user = current_user();
if (!$user) {
    // Stash payload so user can login then save
    $_SESSION['pending_trip'] = $_POST['payload'] ?? '';
    header('Location: ' . BASE_URL . '/user/login.php');
    exit;
}

$payload = json_decode($_POST['payload'] ?? ($_SESSION['pending_trip'] ?? ''), true);
unset($_SESSION['pending_trip']);
if (!$payload || empty($payload['form']) || empty($payload['itinerary'])) {
    exit('Invalid payload.');
}

$tripId = save_trip($user['id'], $payload['form'], $payload['itinerary']);
header('Location: ' . BASE_URL . '/trip.php?id=' . $tripId);
