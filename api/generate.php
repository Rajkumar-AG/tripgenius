<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../lib/ai.php';
header('Content-Type: application/json');

try {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true) ?: [];

    $destination = trim($data['destination'] ?? '');
    if ($destination === '') throw new Exception('Destination required');

    $itinerary = generate_itinerary([
        'destination' => $destination,
        'days'        => (int)($data['days'] ?? 3),
        'budget'      => $data['budget'] ?? 'medium',
        'travel_type' => $data['travel_type'] ?? 'solo',
        'interests'   => $data['interests'] ?? [],
    ]);
    echo json_encode($itinerary);
} catch (Throwable $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
}
