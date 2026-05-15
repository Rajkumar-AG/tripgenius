<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

require_admin();

$pdo = db();

/*
|--------------------------------------------------------------------------
| FETCH USERS
|--------------------------------------------------------------------------
*/

$users = $pdo->query("
    SELECT
        u.id,
        u.name,
        u.email,
        u.role,
        u.created_at,
        COUNT(t.id) AS trip_count
    FROM users u
    LEFT JOIN trips t
        ON t.user_id = u.id
    GROUP BY u.id
    ORDER BY u.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Admin · Users';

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
| HERO SECTION
|--------------------------------------------------------------------------
*/

.tg-hero{
    background:
        linear-gradient(
            135deg,
            rgba(79,70,229,.96),
            rgba(124,58,237,.90)
        );
    border-radius:30px;
    padding:45px;
    color:#fff;
    margin-bottom:35px;
    position:relative;
    overflow:hidden;
    box-shadow:0 18px 50px rgba(79,70,229,.18);
}

.tg-hero::before{
    content:'';
    position:absolute;
    width:260px;
    height:260px;
    border-radius:50%;
    background:rgba(255,255,255,.08);
    top:-100px;
    right:-80px;
}

.tg-hero h1{
    font-weight:800;
}

.tg-hero p{
    opacity:.8;
}

/*
|--------------------------------------------------------------------------
| CARD
|--------------------------------------------------------------------------
*/

.tg-card{
    background:#fff;
    border-radius:28px;
    padding:28px;
    box-shadow:0 10px 35px rgba(0,0,0,.05);
}

/*
|--------------------------------------------------------------------------
| TABLE
|--------------------------------------------------------------------------
*/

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

.table tbody tr{
    transition:.2s ease;
}

.table tbody tr:hover{
    background:#fafbff;
}

/*
|--------------------------------------------------------------------------
| USER PROFILE
|--------------------------------------------------------------------------
*/

.tg-user{
    display:flex;
    align-items:center;
    gap:14px;
}

.tg-avatar{
    width:52px;
    height:52px;
    border-radius:50%;
    background:
        linear-gradient(
            135deg,
            var(--tg-primary),
            var(--tg-secondary)
        );
    display:flex;
    align-items:center;
    justify-content:center;
    color:#fff;
    font-size:20px;
    font-weight:700;
}

/*
|--------------------------------------------------------------------------
| BADGES
|--------------------------------------------------------------------------
*/

.tg-badge{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:7px 14px;
    border-radius:50px;
    font-size:.78rem;
    font-weight:700;
}

.tg-admin{
    background:#eef2ff;
    color:#4338ca;
}

.tg-user-role{
    background:#f1f5f9;
    color:#475569;
}

/*
|--------------------------------------------------------------------------
| STATS BAR
|--------------------------------------------------------------------------
*/

.tg-top-stats{
    display:flex;
    gap:18px;
    flex-wrap:wrap;
    margin-bottom:30px;
}

.tg-mini-card{
    flex:1;
    min-width:220px;
    background:#fff;
    border-radius:22px;
    padding:24px;
    box-shadow:0 8px 30px rgba(0,0,0,.05);
}

.tg-mini-label{
    color:#64748b;
    font-size:.9rem;
}

.tg-mini-value{
    font-size:2rem;
    font-weight:800;
    margin-top:6px;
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

    .tg-hero{
        padding:30px;
    }

}

</style>

<div class="container py-5">

    <!-- HERO -->

    <div class="tg-hero">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>

                <h1>

                    User Management

                </h1>

                <p class="mb-0">

                    Monitor registered users,
                    manage roles, and analyze travel activity.

                </p>

            </div>

            <div class="tg-badge tg-admin">

                <i class="bi bi-shield-check me-2"></i>

                Administrator Access

            </div>

        </div>

    </div>

    <!-- TOP STATS -->

    <div class="tg-top-stats">

        <!-- TOTAL USERS -->

        <div class="tg-mini-card">

            <div class="tg-mini-label">

                Total Users

            </div>

            <div class="tg-mini-value text-primary">

                <?= count($users) ?>

            </div>

        </div>

        <!-- ADMINS -->

        <div class="tg-mini-card">

            <div class="tg-mini-label">

                Administrators

            </div>

            <div class="tg-mini-value text-success">

                <?= count(
                    array_filter(
                        $users,
                        fn($u) => $u['role'] === 'admin'
                    )
                ) ?>

            </div>

        </div>

        <!-- TOTAL TRIPS -->

        <div class="tg-mini-card">

            <div class="tg-mini-label">

                Total Trips

            </div>

            <div class="tg-mini-value text-warning">

                <?= array_sum(
                    array_column(
                        $users,
                        'trip_count'
                    )
                ) ?>

            </div>

        </div>

    </div>

    <!-- USERS TABLE -->

    <div class="tg-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

            <div>

                <h3 class="fw-bold mb-1">

                    Registered Users

                </h3>

                <p class="text-muted mb-0">

                    All users currently registered in TripGenius.

                </p>

            </div>

            <div class="tg-badge tg-admin">

                <?= count($users) ?> Users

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
                            Email
                        </th>

                        <th>
                            Role
                        </th>

                        <th>
                            Trips
                        </th>

                        <th>
                            Joined
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <?php if(empty($users)): ?>

                        <tr>

                            <td colspan="5">

                                <div class="tg-empty">

                                    <i class="bi bi-people fs-1"></i>

                                    <div class="mt-3">

                                        No users found.

                                    </div>

                                </div>

                            </td>

                        </tr>

                    <?php endif; ?>

                    <?php foreach($users as $user): ?>

                        <tr>

                            <!-- USER -->

                            <td>

                                <div class="tg-user">

                                    <div class="tg-avatar">

                                        <?= strtoupper(
                                            substr(
                                                $user['name'],
                                                0,
                                                1
                                            )
                                        ) ?>

                                    </div>

                                    <div>

                                        <div class="fw-bold">

                                            <?= htmlspecialchars(
                                                $user['name']
                                            ) ?>

                                        </div>

                                        <div class="small text-muted">

                                            ID:
                                            #<?= (int)$user['id'] ?>

                                        </div>

                                    </div>

                                </div>

                            </td>

                            <!-- EMAIL -->

                            <td>

                                <?= htmlspecialchars(
                                    $user['email']
                                ) ?>

                            </td>

                            <!-- ROLE -->

                            <td>

                                <?php if($user['role'] === 'admin'): ?>

                                    <span class="tg-badge tg-admin">

                                        <i class="bi bi-shield-fill-check me-1"></i>

                                        Admin

                                    </span>

                                <?php else: ?>

                                    <span class="tg-badge tg-user-role">

                                        <i class="bi bi-person me-1"></i>

                                        User

                                    </span>

                                <?php endif; ?>

                            </td>

                            <!-- TRIPS -->

                            <td>

                                <strong>

                                    <?= (int)$user['trip_count'] ?>

                                </strong>

                                Trips

                            </td>

                            <!-- JOINED -->

                            <td>

                                <?= htmlspecialchars(
                                    date(
                                        'd M Y',
                                        strtotime(
                                            $user['created_at']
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