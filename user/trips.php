<?php
require_once __DIR__ . '/../includes/auth.php';
$user = require_login();
$stmt = db()->prepare("SELECT * FROM trips WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user['id']]);
$trips = $stmt->fetchAll();
$pageTitle = 'My Trips';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">My trips</h2>
    <a class="btn btn-primary" href="<?= BASE_URL ?>/planner.php"><i class="bi bi-plus-lg"></i> New trip</a>
  </div>
  <?php if (!$trips): ?>
    <div class="text-center py-5">
      <i class="bi bi-suitcase2 display-1 text-muted"></i>
      <p class="text-muted mt-3">No trips yet. Plan your first adventure!</p>
      <a class="btn btn-primary" href="<?= BASE_URL ?>/planner.php">Plan a trip</a>
    </div>
  <?php else: ?>
    <div class="row g-3">
      <?php foreach ($trips as $t): ?>
        <div class="col-md-6 col-lg-4">
          <div class="tg-trip-card h-100">
            <div class="d-flex justify-content-between">
              <h5 class="fw-bold mb-1"><?= e($t['destination']) ?></h5>
              <span class="badge text-bg-light"><?= (int)$t['days'] ?> days</span>
            </div>
            <div class="text-muted small mb-2">
              <?= e(ucfirst($t['budget'])) ?> · <?= e(ucfirst($t['travel_type'])) ?>
            </div>
            <p class="small mb-2">Estimated: <strong>₹<?= number_format((int)$t['total_cost']) ?></strong></p>
            <p class="text-muted small mb-3">Saved <?= e(date('d M Y', strtotime($t['created_at']))) ?></p>
            <a href="<?= BASE_URL ?>/trip.php?id=<?= $t['id'] ?>" class="btn btn-outline-primary btn-sm w-100">View itinerary</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
