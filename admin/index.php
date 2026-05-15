<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

require_admin();

$pageTitle = 'Admin Dashboard · TripGenius';

$pdo = db();

/*
|--------------------------------------------------------------------------
| FETCH STATS
|--------------------------------------------------------------------------
*/

$stats = [

    'users' => $pdo
        ->query("SELECT COUNT(*) FROM users")
        ->fetchColumn(),

    'trips' => $pdo
        ->query("SELECT COUNT(*) FROM trips")
        ->fetchColumn(),

    'cities' => $pdo
        ->query("SELECT COUNT(*) FROM cities")
        ->fetchColumn(),

    'places' => $pdo
        ->query("SELECT COUNT(*) FROM places")
        ->fetchColumn(),

];

/*
|--------------------------------------------------------------------------
| FETCH RECENT TRIPS
|--------------------------------------------------------------------------
*/

$stmt = $pdo->query("
    SELECT
        t.*,
        u.name  AS user_name,
        u.email AS user_email
    FROM trips t
    JOIN users u
        ON u.id = t.user_id
    ORDER BY t.created_at DESC
    LIMIT 10
");

$recent = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/../includes/header.php';

?>

<style>

/*
|--------------------------------------------------------------------------
| ROOT COLORS
|--------------------------------------------------------------------------
*/

:root{
    --tg-primary:#4f46e5;
    --tg-secondary:#7c3aed;
    --tg-success:#10b981;
    --tg-warning:#f59e0b;
    --tg-danger:#ef4444;
    --tg-dark:#0f172a;
    --tg-light:#f8fafc;
    --tg-border:#e2e8f0;
}

/*
|--------------------------------------------------------------------------
| GLOBAL
|--------------------------------------------------------------------------
*/

body{
    background:#f4f7fb;
    color:var(--tg-dark);
}

/*
|--------------------------------------------------------------------------
| DASHBOARD HERO
|--------------------------------------------------------------------------
*/

.tg-dashboard-hero{
    background:
        linear-gradient(
            135deg,
            rgba(79,70,229,.96),
            rgba(124,58,237,.92)
        );
    border-radius:30px;
    padding:45px;
    color:#fff;
    position:relative;
    overflow:hidden;
    box-shadow:0 18px 50px rgba(79,70,229,.18);
}

.tg-dashboard-hero::before{
    content:'';
    position:absolute;
    width:260px;
    height:260px;
    background:rgba(255,255,255,.08);
    border-radius:50%;
    top:-110px;
    right:-80px;
}

.tg-dashboard-hero h1{
    font-weight:800;
    margin-bottom:10px;
}

/*
|--------------------------------------------------------------------------
| STATS CARD
|--------------------------------------------------------------------------
*/

.tg-stat-card{
    background:#fff;
    border-radius:24px;
    padding:30px;
    box-shadow:0 10px 35px rgba(0,0,0,.05);
    transition:.25s ease;
    height:100%;
    position:relative;
    overflow:hidden;
}

.tg-stat-card:hover{
    transform:translateY(-5px);
}

.tg-stat-icon{
    width:68px;
    height:68px;
    border-radius:20px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:28px;
    margin-bottom:18px;
}

.tg-users{
    background:#eef2ff;
    color:var(--tg-primary);
}

.tg-trips{
    background:#ede9fe;
    color:var(--tg-secondary);
}

.tg-cities{
    background:#ecfdf5;
    color:var(--tg-success);
}

.tg-places{
    background:#fff7ed;
    color:var(--tg-warning);
}

.tg-stat-number{
    font-size:2.3rem;
    font-weight:800;
    line-height:1;
}

.tg-stat-label{
    color:#64748b;
    margin-top:8px;
}

/*
|--------------------------------------------------------------------------
| ACTION BUTTONS
|--------------------------------------------------------------------------
*/

.tg-action-btn{
    background:#fff;
    border:none;
    border-radius:18px;
    padding:16px 22px;
    text-decoration:none;
    color:var(--tg-primary);
    font-weight:700;
    display:inline-flex;
    align-items:center;
    gap:10px;
    box-shadow:0 8px 25px rgba(0,0,0,.04);
    transition:.25s ease;
}

.tg-action-btn:hover{
    transform:translateY(-3px);
    background:var(--tg-primary);
    color:#fff;
}

/*
|--------------------------------------------------------------------------
| TABLE CARD
|--------------------------------------------------------------------------
*/

.tg-table-card{
    background:#fff;
    border-radius:28px;
    padding:25px;
    box-shadow:0 10px 35px rgba(0,0,0,.05);
}

.table{
    margin-bottom:0;
}

.table thead{
    background:#eef2ff;
}

.table thead th{
    border:none;
    color:#4338ca;
    font-weight:700;
    padding:18px;
}

.table tbody td{
    padding:18px;
    vertical-align:middle;
    border-color:#f1f5f9;
}

.table tbody tr:hover{
    background:#fafbff;
}

/*
|--------------------------------------------------------------------------
| BADGES
|--------------------------------------------------------------------------
*/

.tg-badge{
    display:inline-flex;
    align-items:center;
    gap:6px;
    padding:7px 14px;
    border-radius:50px;
    background:#eef2ff;
    color:#4338ca;
    font-size:.8rem;
    font-weight:700;
}

.tg-cost{
    color:var(--tg-success);
    font-weight:700;
}

/*
|--------------------------------------------------------------------------
| EMPTY STATE
|--------------------------------------------------------------------------
*/

.tg-empty{
    text-align:center;
    padding:60px 20px;
    color:#64748b;
}

/*
|--------------------------------------------------------------------------
| RESPONSIVE
|--------------------------------------------------------------------------
*/

@media(max-width:768px){

    .tg-dashboard-hero{
        padding:30px;
    }

    .tg-stat-card{
        padding:24px;
    }

}

</style>

<div class="container py-5">

    <!-- HERO -->

    <div class="tg-dashboard-hero mb-5">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>

                <h1>
                    Admin Dashboard
                </h1>

                <p class="mb-0 opacity-75">

                    Monitor platform growth, user activity,
                    and AI-generated trips in real time.

                </p>

            </div>

            <div class="tg-badge">

                <i class="bi bi-shield-check"></i>

                Administrator Access

            </div>

        </div>

    </div>

    <!-- STATS -->

    <div class="row g-4 mb-5">

        <!-- USERS -->

        <div class="col-6 col-lg-3">

            <div class="tg-stat-card">

                <div class="tg-stat-icon tg-users">

                    <i class="bi bi-people-fill"></i>

                </div>

                <div class="tg-stat-number">

                    <?= (int)$stats['users'] ?>

                </div>

                <div class="tg-stat-label">

                    Registered Users

                </div>

            </div>

        </div>

        <!-- TRIPS -->

        <div class="col-6 col-lg-3">

            <div class="tg-stat-card">

                <div class="tg-stat-icon tg-trips">

                    <i class="bi bi-airplane-fill"></i>

                </div>

                <div class="tg-stat-number">

                    <?= (int)$stats['trips'] ?>

                </div>

                <div class="tg-stat-label">

                    Trips Generated

                </div>

            </div>

        </div>

        <!-- CITIES -->

        <div class="col-6 col-lg-3">

            <div class="tg-stat-card">

                <div class="tg-stat-icon tg-cities">

                    <i class="bi bi-buildings-fill"></i>

                </div>

                <div class="tg-stat-number">

                    <?= (int)$stats['cities'] ?>

                </div>

                <div class="tg-stat-label">

                    Available Cities

                </div>

            </div>

        </div>

        <!-- PLACES -->

        <div class="col-6 col-lg-3">

            <div class="tg-stat-card">

                <div class="tg-stat-icon tg-places">

                    <i class="bi bi-geo-alt-fill"></i>

                </div>

                <div class="tg-stat-number">

                    <?= (int)$stats['places'] ?>

                </div>

                <div class="tg-stat-label">

                    Tourist Places

                </div>

            </div>

        </div>

    </div>

    <!-- ACTIONS -->

    <div class="d-flex flex-wrap gap-3 mb-5">

        <a
            href="<?= BASE_URL ?>/admin/cities.php"
            class="tg-action-btn"
        >

            <i class="bi bi-buildings"></i>

            Manage Cities

        </a>

        <a
            href="<?= BASE_URL ?>/admin/places.php"
            class="tg-action-btn"
        >

            <i class="bi bi-geo-alt"></i>

            Manage Places

        </a>

        <a
            href="<?= BASE_URL ?>/admin/users.php"
            class="tg-action-btn"
        >

            <i class="bi bi-people"></i>

            Manage Users

        </a>

    </div>

    <!-- RECENT TRIPS -->

    <div class="tg-table-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

            <div>

                <h3 class="fw-bold mb-1">

                    Recent Trips

                </h3>

                <p class="text-muted mb-0">

                    Latest trips generated using AI itinerary planner.

                </p>

            </div>

            <div class="tg-badge">

                <?= count($recent) ?> Recent Records

            </div>

        </div>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>

                    <tr>

                        <th>
                            User
                        </th>

                        <th>
                            Destination
                        </th>

                        <th>
                            Days
                        </th>

                        <th>
                            Budget
                        </th>

                        <th>
                            Cost
                        </th>

                        <th>
                            Created
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <?php if(empty($recent)): ?>

                        <tr>

                            <td colspan="6">

                                <div class="tg-empty">

                                    <i class="bi bi-inbox fs-1"></i>

                                    <div class="mt-3">

                                        No trips found.

                                    </div>

                                </div>

                            </td>

                        </tr>

                    <?php endif; ?>

                    <?php foreach($recent as $trip): ?>

                        <tr>

                            <!-- USER -->

                            <td>

                                <div class="fw-bold">

                                    <?= htmlspecialchars(
                                        $trip['user_name']
                                    ) ?>

                                </div>

                                <div class="small text-muted">

                                    <?= htmlspecialchars(
                                        $trip['user_email']
                                    ) ?>

                                </div>

                            </td>

                            <!-- DESTINATION -->

                            <td>

                                <span class="fw-semibold">

                                    <?= htmlspecialchars(
                                        $trip['destination']
                                    ) ?>

                                </span>

                            </td>

                            <!-- DAYS -->

                            <td>

                                <?= (int)$trip['days'] ?> Days

                            </td>

                            <!-- BUDGET -->

                            <td>

                                <span class="tg-badge">

                                    <?= htmlspecialchars(
                                        ucfirst($trip['budget'])
                                    ) ?>

                                </span>

                            </td>

                            <!-- COST -->

                            <td class="tg-cost">

                                ₹<?= number_format(
                                    (int)$trip['total_cost']
                                ) ?>

                            </td>

                            <!-- CREATED -->

                            <td>

                                <?= htmlspecialchars(
                                    date(
                                        'd M Y',
                                        strtotime(
                                            $trip['created_at']
                                        )
                                    )
                                ) ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>