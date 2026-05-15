<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

require_admin();

$pdo = db();

/*
|--------------------------------------------------------------------------
| HANDLE FORM SUBMISSION
|--------------------------------------------------------------------------
*/

if(
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    csrf_check($_POST['csrf'] ?? '')
){

    /*
    |--------------------------------------------------------------------------
    | DELETE CITY
    |--------------------------------------------------------------------------
    */

    if(!empty($_POST['delete'])){

        $cityId = (int)$_POST['delete'];

        /*
        |--------------------------------------------------------------------------
        | DELETE RELATED PLACES FIRST
        |--------------------------------------------------------------------------
        */

        $deletePlaces = $pdo->prepare("
            DELETE FROM places
            WHERE city_id = ?
        ");

        $deletePlaces->execute([$cityId]);

        /*
        |--------------------------------------------------------------------------
        | DELETE CITY
        |--------------------------------------------------------------------------
        */

        $deleteCity = $pdo->prepare("
            DELETE FROM cities
            WHERE id = ?
        ");

        $deleteCity->execute([$cityId]);

        $_SESSION['success'] = 'City deleted successfully.';

    }

    /*
    |--------------------------------------------------------------------------
    | ADD CITY
    |--------------------------------------------------------------------------
    */

    else{

        $name        = trim($_POST['name'] ?? '');
        $country     = trim($_POST['country'] ?? 'India');
        $bestTime    = trim($_POST['best_time'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if(empty($name)){

            $_SESSION['error'] = 'City name is required.';

        }else{

            /*
            |--------------------------------------------------------------------------
            | CHECK DUPLICATE
            |--------------------------------------------------------------------------
            */

            $check = $pdo->prepare("
                SELECT id
                FROM cities
                WHERE name = ?
                LIMIT 1
            ");

            $check->execute([$name]);

            if($check->fetch()){

                $_SESSION['error'] = 'City already exists.';

            }else{

                /*
                |--------------------------------------------------------------------------
                | INSERT CITY
                |--------------------------------------------------------------------------
                */

                $insert = $pdo->prepare("
                    INSERT INTO cities
                    (
                        name,
                        country,
                        best_time,
                        description
                    )
                    VALUES
                    (
                        ?,
                        ?,
                        ?,
                        ?
                    )
                ");

                $insert->execute([
                    $name,
                    $country,
                    $bestTime,
                    $description
                ]);

                $_SESSION['success'] = 'City added successfully.';

            }

        }

    }

    header('Location: ' . BASE_URL . '/admin/cities.php');
    exit;

}

/*
|--------------------------------------------------------------------------
| FETCH CITIES
|--------------------------------------------------------------------------
*/

$stmt = $pdo->query("
    SELECT *
    FROM cities
    ORDER BY name ASC
");

$cities = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Admin Panel · Manage Cities';

require_once __DIR__ . '/../includes/header.php';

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
    --tg-danger:#ef4444;
    --tg-success:#10b981;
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
| PAGE HEADER
|--------------------------------------------------------------------------
*/

.tg-admin-header{
    background:
        linear-gradient(
            135deg,
            rgba(79,70,229,.95),
            rgba(124,58,237,.90)
        );
    border-radius:28px;
    padding:45px;
    color:#fff;
    margin-bottom:35px;
    position:relative;
    overflow:hidden;
}

.tg-admin-header::before{
    content:'';
    position:absolute;
    width:250px;
    height:250px;
    background:rgba(255,255,255,.08);
    border-radius:50%;
    top:-100px;
    right:-80px;
}

.tg-admin-header h1{
    font-weight:800;
}

/*
|--------------------------------------------------------------------------
| CARD
|--------------------------------------------------------------------------
*/

.tg-card{
    background:#fff;
    border-radius:24px;
    padding:30px;
    box-shadow:0 10px 35px rgba(0,0,0,.05);
    border:none;
}

/*
|--------------------------------------------------------------------------
| FORM
|--------------------------------------------------------------------------
*/

.form-control{
    border-radius:14px;
    padding:14px 16px;
    border:1px solid var(--tg-border);
}

.form-control:focus{
    border-color:var(--tg-primary);
    box-shadow:0 0 0 .2rem rgba(79,70,229,.12);
}

.btn-primary{
    background:linear-gradient(
        135deg,
        var(--tg-primary),
        var(--tg-secondary)
    );
    border:none;
    border-radius:14px;
    font-weight:700;
}

.btn-primary:hover{
    opacity:.95;
}

.btn-danger-soft{
    background:#fef2f2;
    color:var(--tg-danger);
    border:none;
    border-radius:12px;
    width:42px;
    height:42px;
    transition:.25s ease;
}

.btn-danger-soft:hover{
    background:var(--tg-danger);
    color:#fff;
}

/*
|--------------------------------------------------------------------------
| TABLE
|--------------------------------------------------------------------------
*/

.tg-table{
    overflow:hidden;
    border-radius:24px;
}

.table{
    margin:0;
}

.table thead{
    background:#eef2ff;
}

.table thead th{
    font-weight:700;
    color:#4338ca;
    border:none;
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
    background:#eef2ff;
    color:#4338ca;
    padding:6px 14px;
    border-radius:50px;
    font-size:.8rem;
    font-weight:700;
}

/*
|--------------------------------------------------------------------------
| ALERTS
|--------------------------------------------------------------------------
*/

.tg-alert{
    border-radius:16px;
    padding:16px 20px;
    margin-bottom:20px;
    font-weight:600;
}

.tg-alert-success{
    background:#ecfdf5;
    color:#047857;
}

.tg-alert-danger{
    background:#fef2f2;
    color:#b91c1c;
}

/*
|--------------------------------------------------------------------------
| RESPONSIVE
|--------------------------------------------------------------------------
*/

@media(max-width:768px){

    .tg-admin-header{
        padding:30px;
    }

}

</style>

<div class="container py-5">

    <!-- HEADER -->

    <div class="tg-admin-header">

        <div class="d-flex justify-content-between flex-wrap gap-3 align-items-center">

            <div>

                <h1>
                    Manage Cities
                </h1>

                <p class="mb-0 opacity-75">

                    Add, organize, and maintain travel destinations
                    available in TripGenius.

                </p>

            </div>

            <div class="tg-badge">

                <?= count($cities) ?> Cities Available

            </div>

        </div>

    </div>

    <!-- ALERTS -->

    <?php if(!empty($_SESSION['success'])): ?>

        <div class="tg-alert tg-alert-success">

            <i class="bi bi-check-circle-fill"></i>

            <?= htmlspecialchars($_SESSION['success']) ?>

        </div>

        <?php unset($_SESSION['success']); ?>

    <?php endif; ?>

    <?php if(!empty($_SESSION['error'])): ?>

        <div class="tg-alert tg-alert-danger">

            <i class="bi bi-exclamation-circle-fill"></i>

            <?= htmlspecialchars($_SESSION['error']) ?>

        </div>

        <?php unset($_SESSION['error']); ?>

    <?php endif; ?>

    <!-- ADD CITY -->

    <div class="tg-card mb-4">

        <div class="d-flex align-items-center gap-2 mb-4">

            <i class="bi bi-plus-circle-fill text-primary fs-4"></i>

            <h4 class="fw-bold mb-0">

                Add New City

            </h4>

        </div>

        <form method="POST">

            <input
                type="hidden"
                name="csrf"
                value="<?= csrf_token() ?>"
            >

            <div class="row g-3">

                <!-- CITY -->

                <div class="col-lg-3">

                    <label class="form-label fw-semibold">

                        City Name

                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        placeholder="e.g. Goa"
                        required
                    >

                </div>

                <!-- COUNTRY -->

                <div class="col-lg-2">

                    <label class="form-label fw-semibold">

                        Country

                    </label>

                    <input
                        type="text"
                        name="country"
                        class="form-control"
                        value="India"
                    >

                </div>

                <!-- BEST TIME -->

                <div class="col-lg-3">

                    <label class="form-label fw-semibold">

                        Best Time

                    </label>

                    <input
                        type="text"
                        name="best_time"
                        class="form-control"
                        placeholder="Oct - Feb"
                    >

                </div>

                <!-- DESCRIPTION -->

                <div class="col-lg-3">

                    <label class="form-label fw-semibold">

                        Description

                    </label>

                    <input
                        type="text"
                        name="description"
                        class="form-control"
                        placeholder="Short description"
                    >

                </div>

                <!-- BUTTON -->

                <div class="col-lg-1 d-grid">

                    <label class="form-label invisible">

                        Add

                    </label>

                    <button class="btn btn-primary">

                        <i class="bi bi-plus-lg"></i>

                    </button>

                </div>

            </div>

        </form>

    </div>

    <!-- TABLE -->

    <div class="tg-card tg-table">

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>

                    <tr>

                        <th>
                            City
                        </th>

                        <th>
                            Country
                        </th>

                        <th>
                            Best Time
                        </th>

                        <th>
                            Description
                        </th>

                        <th width="80">
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <?php if(empty($cities)): ?>

                        <tr>

                            <td colspan="5" class="text-center py-5 text-muted">

                                No cities found.

                            </td>

                        </tr>

                    <?php endif; ?>

                    <?php foreach($cities as $city): ?>

                        <tr>

                            <!-- NAME -->

                            <td>

                                <div class="fw-bold">

                                    <?= htmlspecialchars($city['name']) ?>

                                </div>

                            </td>

                            <!-- COUNTRY -->

                            <td>

                                <?= htmlspecialchars($city['country']) ?>

                            </td>

                            <!-- BEST TIME -->

                            <td>

                                <span class="tg-badge">

                                    <?= htmlspecialchars(
                                        $city['best_time'] ?: 'Anytime'
                                    ) ?>

                                </span>

                            </td>

                            <!-- DESCRIPTION -->

                            <td class="text-muted small">

                                <?= htmlspecialchars(
                                    $city['description'] ?: '-'
                                ) ?>

                            </td>

                            <!-- DELETE -->

                            <td>

                                <form
                                    method="POST"
                                    onsubmit="return confirm(
                                        'Delete this city and all related places?'
                                    )"
                                >

                                    <input
                                        type="hidden"
                                        name="csrf"
                                        value="<?= csrf_token() ?>"
                                    >

                                    <button
                                        type="submit"
                                        name="delete"
                                        value="<?= (int)$city['id'] ?>"
                                        class="btn-danger-soft"
                                    >

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>