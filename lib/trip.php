<?php
// Save a generated itinerary to DB
require_once __DIR__ . '/../config/config.php';

function save_trip(int $userId, array $form, array $itinerary): int {
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("INSERT INTO trips (user_id,destination,days,budget,travel_type,interests,total_cost) VALUES (?,?,?,?,?,?,?)");
        $stmt->execute([
            $userId,
            $form['destination'],
            (int)$form['days'],
            $form['budget'],
            $form['travel_type'],
            implode(',', (array)($form['interests'] ?? [])),
            (int)($itinerary['estimated_cost_inr'] ?? 0),
        ]);
        $tripId = (int)$pdo->lastInsertId();

        $insIt = $pdo->prepare("INSERT INTO itineraries (trip_id,day_number,title,description) VALUES (?,?,?,?)");
        $insTp = $pdo->prepare("INSERT INTO trip_places (itinerary_id,place_id,slot_order) VALUES (?,?,?)");

        foreach ($itinerary['days'] as $day) {
            $insIt->execute([$tripId, (int)$day['day'], $day['title'] ?? '', $day['summary'] ?? '']);
            $itinId = (int)$pdo->lastInsertId();
            $order = 1;
            foreach (($day['places'] ?? []) as $p) {
                if (!empty($p['id'])) {
                    $insTp->execute([$itinId, (int)$p['id'], $order]);
                }
                $order++;
            }
        }
        $pdo->commit();
        return $tripId;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function load_trip(int $tripId, ?int $userId = null): ?array {
    $pdo = db();
    $sql = "SELECT * FROM trips WHERE id = ?";
    $args = [$tripId];
    if ($userId !== null) { $sql .= " AND user_id = ?"; $args[] = $userId; }
    $stmt = $pdo->prepare($sql);
    $stmt->execute($args);
    $trip = $stmt->fetch();
    if (!$trip) return null;

    $stmt = $pdo->prepare("SELECT * FROM itineraries WHERE trip_id = ? ORDER BY day_number");
    $stmt->execute([$tripId]);
    $days = $stmt->fetchAll();

    $stmtP = $pdo->prepare("
        SELECT p.* FROM trip_places tp
        JOIN places p ON p.id = tp.place_id
        WHERE tp.itinerary_id = ?
        ORDER BY tp.slot_order");
    foreach ($days as &$d) {
        $stmtP->execute([$d['id']]);
        $d['places'] = $stmtP->fetchAll();
    }
    $trip['days'] = $days;
    return $trip;
}
