<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/lib/trip.php';

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

$user = require_login();

/*
|--------------------------------------------------------------------------
| LOAD TRIP
|--------------------------------------------------------------------------
*/

$tripId = (int)($_GET['id'] ?? 0);

$trip = load_trip($tripId, $user['id']);

if(!$trip){

    http_response_code(404);

    exit('Trip not found.');

}

$pageTitle = 'Trip to ' . $trip['destination'];

require_once __DIR__ . '/includes/header.php';

?>

<style>

/*
|--------------------------------------------------------------------------
| ROOT
|--------------------------------------------------------------------------
*/

:root{
    --tg-primary:#4f46e5;
    --tg-secondary:#7c3aed;
    --tg-dark:#0f172a;
    --tg-light:#f8fafc;
    --tg-border:#e2e8f0;
    --tg-success:#10b981;
}

/*
|--------------------------------------------------------------------------
| GLOBAL
|--------------------------------------------------------------------------
*/

body{
    background:#f5f7fb;
    color:var(--tg-dark);
}

/*
|--------------------------------------------------------------------------
| HEADER CARD
|--------------------------------------------------------------------------
*/

.tg-trip-header{
    background:
        linear-gradient(
            135deg,
            rgba(79,70,229,.95),
            rgba(124,58,237,.92)
        );
    border-radius:28px;
    padding:45px;
    color:#fff;
    position:relative;
    overflow:hidden;
    box-shadow:0 15px 50px rgba(79,70,229,.20);
}

.tg-trip-header::before{
    content:'';
    position:absolute;
    width:300px;
    height:300px;
    background:rgba(255,255,255,.08);
    border-radius:50%;
    top:-120px;
    right:-100px;
}

.tg-trip-header h1{
    font-weight:800;
    margin-bottom:10px;
}

.tg-meta{
    display:flex;
    flex-wrap:wrap;
    gap:12px;
    margin-top:15px;
}

.tg-meta span{
    background:rgba(255,255,255,.14);
    padding:8px 16px;
    border-radius:50px;
    font-size:.92rem;
}

/*
|--------------------------------------------------------------------------
| BUTTONS
|--------------------------------------------------------------------------
*/

.tg-btn{
    border:none;
    border-radius:14px;
    padding:12px 20px;
    font-weight:600;
    transition:.25s ease;
}

.tg-btn:hover{
    transform:translateY(-2px);
}

.tg-btn-outline{
    background:#fff;
    color:var(--tg-primary);
}

.tg-btn-danger{
    background:#ef4444;
    color:#fff;
}

/*
|--------------------------------------------------------------------------
| SUMMARY CARD
|--------------------------------------------------------------------------
*/

.tg-summary{
    background:#fff;
    border-radius:22px;
    padding:30px;
    margin-top:30px;
    box-shadow:0 10px 30px rgba(0,0,0,.05);
}

.tg-summary-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:20px;
}

.tg-summary-item{
    background:#f8fafc;
    border-radius:18px;
    padding:20px;
}

.tg-summary-item i{
    font-size:28px;
    color:var(--tg-primary);
}

.tg-summary-item h5{
    margin-top:15px;
    font-weight:700;
}

/*
|--------------------------------------------------------------------------
| DAY CARD
|--------------------------------------------------------------------------
*/

.tg-day-card{
    background:#fff;
    border-radius:24px;
    padding:30px;
    margin-top:30px;
    box-shadow:0 10px 35px rgba(0,0,0,.05);
    position:relative;
}

.tg-day-badge{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:8px 18px;
    border-radius:50px;
    background:linear-gradient(
        135deg,
        var(--tg-primary),
        var(--tg-secondary)
    );
    color:#fff;
    font-weight:700;
    font-size:.9rem;
}

/*
|--------------------------------------------------------------------------
| PLACE CARD
|--------------------------------------------------------------------------
*/

.tg-place{
    display:flex;
    gap:18px;
    background:#f8fafc;
    border-radius:18px;
    padding:18px;
    margin-top:18px;
    transition:.25s ease;
}

.tg-place:hover{
    transform:translateY(-3px);
    background:#eef2ff;
}

.tg-place .icon{
    width:58px;
    height:58px;
    border-radius:16px;
    background:#e0e7ff;
    display:flex;
    align-items:center;
    justify-content:center;
    color:var(--tg-primary);
    font-size:26px;
}

.tg-tag{
    display:inline-block;
    margin-top:8px;
    background:#dbeafe;
    color:#1d4ed8;
    padding:5px 12px;
    border-radius:50px;
    font-size:.75rem;
    font-weight:600;
}

/*
|--------------------------------------------------------------------------
| TIMELINE
|--------------------------------------------------------------------------
*/

.tg-timeline{
    position:absolute;
    left:22px;
    top:90px;
    width:3px;
    height:calc(100% - 120px);
    background:#e2e8f0;
}

/*
|--------------------------------------------------------------------------
| COST BADGE
|--------------------------------------------------------------------------
*/

.tg-cost{
    background:#ecfdf5;
    color:var(--tg-success);
    padding:8px 14px;
    border-radius:12px;
    font-weight:700;
    font-size:.9rem;
}

/*
|--------------------------------------------------------------------------
| RESPONSIVE
|--------------------------------------------------------------------------
*/

@media(max-width:768px){

    .tg-trip-header{
        padding:30px;
    }

    .tg-place{
        flex-direction:column;
    }

}

</style>

<div class="container py-5">

    <!-- HEADER -->

    <div class="tg-trip-header">

        <div class="d-flex justify-content-between flex-wrap gap-3 align-items-start">

            <div>

                <h1>
                    <?= htmlspecialchars($trip['destination']) ?>
                </h1>

                <p class="mb-0 opacity-75">

                    Your personalized AI-powered itinerary

                </p>

                <div class="tg-meta">

                    <span>
                        <i class="bi bi-calendar3"></i>
                        <?= (int)$trip['days'] ?> Days
                    </span>

                    <span>
                        <i class="bi bi-wallet2"></i>
                        <?= htmlspecialchars(ucfirst($trip['budget'])) ?> Budget
                    </span>

                    <span>
                        <i class="bi bi-people"></i>
                        <?= htmlspecialchars(ucfirst($trip['travel_type'])) ?>
                    </span>

                    <?php if(!empty($trip['interests'])): ?>

                        <span>
                            <i class="bi bi-stars"></i>
                            <?= htmlspecialchars($trip['interests']) ?>
                        </span>

                    <?php endif; ?>

                </div>

            </div>

            <div class="d-flex flex-wrap gap-2">

                <a
                    href="<?= BASE_URL ?>/api/pdf.php?id=<?= $trip['id'] ?>"
                    class="tg-btn tg-btn-outline text-decoration-none"
                >

                    <i class="bi bi-file-earmark-pdf"></i>
                    Download PDF

                </a>

                <a
                    href="<?= BASE_URL ?>/api/delete_trip.php?id=<?= $trip['id'] ?>"
                    class="tg-btn tg-btn-danger text-decoration-none"
                    onclick="return confirm('Delete this trip?')"
                >

                    <i class="bi bi-trash"></i>
                    Delete

                </a>

            </div>

        </div>

    </div>

    <!-- SUMMARY -->

    <div class="tg-summary">

        <div class="tg-summary-grid">

            <div class="tg-summary-item">

                <i class="bi bi-cash-stack"></i>

                <h5>
                    ₹<?= number_format((int)$trip['total_cost']) ?>
                </h5>

                <p class="text-muted mb-0">
                    Estimated cost / person
                </p>

            </div>

            <div class="tg-summary-item">

                <i class="bi bi-geo-alt-fill"></i>

                <h5>
                    <?= count($trip['days']) ?>
                </h5>

                <p class="text-muted mb-0">
                    Planned travel days
                </p>

            </div>

            <div class="tg-summary-item">

                <i class="bi bi-map"></i>

                <h5>
                    AI Generated
                </h5>

                <p class="text-muted mb-0">
                    Personalized itinerary
                </p>

            </div>

        </div>

    </div>

    <!-- DAY PLANS -->

    <?php foreach($trip['days'] as $day): ?>

        <div class="tg-day-card">

            <div class="tg-timeline"></div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                <span class="tg-day-badge">

                    Day <?= (int)$day['day_number'] ?>

                </span>

                <div class="tg-cost">

                    ₹<?= number_format(
                        array_sum(
                            array_map(
                                fn($p) => (int)$p['cost_estimate'],
                                $day['places']
                            )
                        )
                    ) ?>

                </div>

            </div>

            <h3 class="fw-bold mt-4">

                <?= htmlspecialchars($day['title']) ?>

            </h3>

            <p class="text-muted mb-4">

                <?= htmlspecialchars($day['description']) ?>

            </p>

            <!-- PLACES -->

            <?php foreach($day['places'] as $place): ?>

                <div class="tg-place">

                    <div class="icon">

                        <i class="bi bi-geo-alt-fill"></i>

                    </div>

                    <div class="flex-grow-1">

                        <div class="d-flex justify-content-between flex-wrap gap-2">

                            <strong class="fs-5">

                                <?= htmlspecialchars($place['name']) ?>

                            </strong>

                            <span class="text-muted small">

                                ₹<?= (int)$place['cost_estimate'] ?>

                                ·

                                <?= (float)$place['duration_hours'] ?>h

                            </span>

                        </div>

                        <span class="tg-tag">

                            <?= htmlspecialchars($place['category']) ?>

                        </span>

                        <div class="text-muted small mt-2">

                            <?= htmlspecialchars($place['description']) ?>

                        </div>

                        <?php if(
                            !empty($place['latitude']) &&
                            !empty($place['longitude'])
                        ): ?>

                            <a
                                target="_blank"
                                class="small text-decoration-none mt-2 d-inline-block"
                                href="https://www.google.com/maps/search/?api=1&query=<?= $place['latitude'] ?>,<?= $place['longitude'] ?>"
                            >

                                <i class="bi bi-map"></i>
                                Open in Google Maps

                            </a>

                        <?php endif; ?>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endforeach; ?>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>