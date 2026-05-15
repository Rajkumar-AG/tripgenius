<?php
require_once __DIR__ . '/auth.php';
$user = current_user();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= isset($pageTitle) ? e($pageTitle).' · ' : '' ?><?= APP_NAME ?> — AI Travel Planner</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/app.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark tg-navbar sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/index.php">
      <i class="bi bi-compass-fill me-1"></i> TripGenius
    </a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/planner.php">Plan a Trip</a></li>
        <?php if ($user): ?>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/user/trips.php">My Trips</a></li>
          <?php if ($user['role']==='admin'): ?>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/index.php">Admin</a></li>
          <?php endif; ?>
          <li class="nav-item"><span class="nav-link text-white-50">Hi, <?= e($user['name']) ?></span></li>
          <li class="nav-item"><a class="btn btn-outline-light btn-sm" href="<?= BASE_URL ?>/user/logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/user/login.php">Login</a></li>
          <li class="nav-item"><a class="btn btn-light btn-sm text-primary fw-semibold" href="<?= BASE_URL ?>/user/register.php">Sign up</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<main class="tg-main">
