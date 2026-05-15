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
    | DELETE PLACE
    |--------------------------------------------------------------------------
    */

    if(!empty($_POST['delete'])){

        $placeId = (int)$_POST['delete'];

        $delete = $pdo->prepare("
            DELETE FROM places
            WHERE id = ?
        ");

        $delete->execute([$placeId]);

        $_SESSION['success'] = 'Place deleted successfully.';

    }

    /*
    |--------------------------------------------------------------------------
    | ADD PLACE
    |--------------------------------------------------------------------------
    */

    else{

        $stmt = $pdo->prepare("
            INSERT INTO places
            (
                city_id,
                name,
                category,
                description,
                cost_estimate,
                duration_hours,
                latitude,
                longitude,
                budget_tier
            )
            VALUES
            (
                ?,
                ?,
                ?,
                ?,
                ?,
                ?,
                ?,
                ?,
                ?
            )
        ");

        $stmt->execute([

            (int)$_POST['city_id'],

            trim($_POST['name']),

            $_POST['category'],

            trim($_POST['description']),

            (int)$_POST['cost_estimate'],

            (float)$_POST['duration_hours'],

            !empty($_POST['latitude'])
                ? $_POST['latitude']
                : null,

            !empty($_POST['longitude'])
                ? $_POST['longitude']
                : null,

            $_POST['budget_tier']

        ]);

        $_SESSION['success'] = 'Place added successfully.';

    }

    header('Location: ' . BASE_URL . '/admin/places.php');
    exit;

}

/*
|--------------------------------------------------------------------------
| FETCH CITIES
|--------------------------------------------------------------------------
*/

$cities = $pdo->query("
    SELECT
        id,
        name
    FROM cities
    ORDER BY name
")->fetchAll(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| FETCH PLACES
|--------------------------------------------------------------------------
*/

$places = $pdo->query("
    SELECT
        p.*,
        c.name AS city
    FROM places p
    JOIN cities c
        ON c.id = p.city_id
    ORDER BY c.name, p.name
")->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Admin · Places';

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
    --tg-danger:#ef4444;
    --tg-warning:#f59e0b;
    --tg-dark:#0f172a;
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
| HERO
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
    background:rgba(255,255,255,.08);
    border-radius:50%;
    top:-100px;
    right:-80px;
}

.tg-hero h1{
    font-weight:800;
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
| FORM
|--------------------------------------------------------------------------
*/

.form-control,
.form-select{
    border-radius:14px;
    padding:13px 15px;
    border:1px solid var(--tg-border);
}

.form-control:focus,
.form-select:focus{
    border-color:var(--tg-primary);
    box-shadow:0 0 0 .2rem rgba(79,70,229,.12);
}

.btn-primary{
    background:
        linear-gradient(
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
    width:42px;
    height:42px;
    border:none;
    border-radius:12px;
    background:#fef2f2;
    color:var(--tg-danger);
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

.table{
    margin-bottom:0;
}

.table thead{
    background:#eef2ff;
}

.table thead th{
    border:none;
    padding:18px;
    color:#4338ca;
    font-weight:700;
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
    padding:7px 14px;
    border-radius:50px;
    font-size:.78rem;
    font-weight:700;
}

.tg-category{
    background:#eef2ff;
    color:#4338ca;
}

.tg-low{
    background:#ecfdf5;
    color:#047857;
}

.tg-medium{
    background:#fef3c7;
    color:#92400e;
}

.tg-luxury{
    background:#ede9fe;
    color:#6d28d9;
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

.tg-success-alert{
    background:#ecfdf5;
    color:#047857;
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

        <div class="d-flex justify-content-between flex-wrap gap-3 align-items-center">

            <div>

                <h1>
                    Manage Places
                </h1>

                <p class="mb-0 opacity-75">

                    Add and manage tourist attractions,
                    hotels, adventure spots, shopping areas,
                    food destinations and more.

                </p>

            </div>

            <div class="tg-badge tg-category">

                <?= count($places) ?> Places Available

            </div>

        </div>

    </div>

    <!-- SUCCESS ALERT -->

    <?php if(!empty($_SESSION['success'])): ?>

        <div class="tg-alert tg-success-alert">

            <i class="bi bi-check-circle-fill"></i>

            <?= htmlspecialchars($_SESSION['success']) ?>

        </div>

        <?php unset($_SESSION['success']); ?>

    <?php endif; ?>

    <!-- ADD PLACE FORM -->

    <div class="tg-card mb-5">

        <div class="d-flex align-items-center gap-2 mb-4">

            <i class="bi bi-plus-circle-fill text-primary fs-4"></i>

            <h4 class="fw-bold mb-0">

                Add New Place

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

                <div class="col-lg-2">

                    <label class="form-label fw-semibold">

                        City

                    </label>

                    <select
                        class="form-select"
                        name="city_id"
                        required
                    >

                        <option value="">
                            Select
                        </option>

                        <?php foreach($cities as $city): ?>

                            <option value="<?= $city['id'] ?>">

                                <?= htmlspecialchars(
                                    $city['name']
                                ) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <!-- NAME -->

                <div class="col-lg-2">

                    <label class="form-label fw-semibold">

                        Place Name

                    </label>

                    <input
                        type="text"
                        class="form-control"
                        name="name"
                        placeholder="e.g Marina Beach"
                        required
                    >

                </div>

                <!-- CATEGORY -->

                <div class="col-lg-2">

                    <label class="form-label fw-semibold">

                        Category

                    </label>

                    <select
                        class="form-select"
                        name="category"
                    >

                        <?php foreach([
                            'attraction',
                            'food',
                            'adventure',
                            'temple',
                            'nightlife',
                            'hotel',
                            'shopping',
                            'nature'
                        ] as $category): ?>

                            <option>

                                <?= $category ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <!-- DESCRIPTION -->

                <div class="col-lg-3">

                    <label class="form-label fw-semibold">

                        Description

                    </label>

                    <input
                        type="text"
                        class="form-control"
                        name="description"
                        placeholder="Short description"
                    >

                </div>

                <!-- COST -->

                <div class="col-lg-1">

                    <label class="form-label fw-semibold">

                        Cost

                    </label>

                    <input
                        type="number"
                        class="form-control"
                        name="cost_estimate"
                        placeholder="₹"
                    >

                </div>

                <!-- HOURS -->

                <div class="col-lg-1">

                    <label class="form-label fw-semibold">

                        Hours

                    </label>

                    <input
                        type="number"
                        step="0.5"
                        class="form-control"
                        name="duration_hours"
                        placeholder="hrs"
                    >

                </div>

                <!-- TIER -->

                <div class="col-lg-1">

                    <label class="form-label fw-semibold">

                        Budget

                    </label>

                    <select
                        class="form-select"
                        name="budget_tier"
                    >

                        <option value="low">
                            Low
                        </option>

                        <option value="medium" selected>
                            Medium
                        </option>

                        <option value="luxury">
                            Luxury
                        </option>

                    </select>

                </div>

                <!-- LAT -->

                <div class="col-lg-2">

                    <label class="form-label fw-semibold">

                        Latitude

                    </label>

                    <input
                        type="text"
                        class="form-control"
                        name="latitude"
                        placeholder="11.1271"
                    >

                </div>

                <!-- LNG -->

                <div class="col-lg-2">

                    <label class="form-label fw-semibold">

                        Longitude

                    </label>

                    <input
                        type="text"
                        class="form-control"
                        name="longitude"
                        placeholder="78.6569"
                    >

                </div>

                <!-- BUTTON -->

                <div class="col-lg-2 d-grid">

                    <label class="form-label invisible">

                        Button

                    </label>

                    <button class="btn btn-primary">

                        <i class="bi bi-plus-lg"></i>

                        Add Place

                    </button>

                </div>

            </div>

        </form>

    </div>

    <!-- PLACES TABLE -->

    <div class="tg-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

            <div>

                <h4 class="fw-bold mb-1">

                    Available Places

                </h4>

                <p class="text-muted mb-0">

                    Tourist destinations available in TripGenius.

                </p>

            </div>

            <div class="tg-badge tg-category">

                <?= count($places) ?> Records

            </div>

        </div>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>

                    <tr>

                        <th>
                            City
                        </th>

                        <th>
                            Place
                        </th>

                        <th>
                            Category
                        </th>

                        <th>
                            Cost
                        </th>

                        <th>
                            Budget
                        </th>

                        <th width="80">
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <?php if(empty($places)): ?>

                        <tr>

                            <td colspan="6" class="text-center py-5 text-muted">

                                No places found.

                            </td>

                        </tr>

                    <?php endif; ?>

                    <?php foreach($places as $place): ?>

                        <tr>

                            <!-- CITY -->

                            <td>

                                <strong>

                                    <?= htmlspecialchars(
                                        $place['city']
                                    ) ?>

                                </strong>

                            </td>

                            <!-- PLACE -->

                            <td>

                                <div class="fw-bold">

                                    <?= htmlspecialchars(
                                        $place['name']
                                    ) ?>

                                </div>

                                <div class="small text-muted">

                                    <?= htmlspecialchars(
                                        $place['description']
                                    ) ?>

                                </div>

                            </td>

                            <!-- CATEGORY -->

                            <td>

                                <span class="tg-badge tg-category">

                                    <?= htmlspecialchars(
                                        ucfirst(
                                            $place['category']
                                        )
                                    ) ?>

                                </span>

                            </td>

                            <!-- COST -->

                            <td>

                                ₹<?= number_format(
                                    (int)$place['cost_estimate']
                                ) ?>

                            </td>

                            <!-- TIER -->

                            <td>

                                <span class="tg-badge tg-<?= htmlspecialchars($place['budget_tier']) ?>">

                                    <?= htmlspecialchars(
                                        ucfirst(
                                            $place['budget_tier']
                                        )
                                    ) ?>

                                </span>

                            </td>

                            <!-- DELETE -->

                            <td>

                                <form
                                    method="POST"
                                    onsubmit="return confirm(
                                        'Delete this place?'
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
                                        value="<?= (int)$place['id'] ?>"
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