<?php
declare(strict_types=1);

$pageTitle = 'TripGenius — AI Powered Travel Planner';

require_once __DIR__ . '/includes/header.php';

/*
|--------------------------------------------------------------------------
| FETCH DESTINATIONS
|--------------------------------------------------------------------------
*/

$stmt = db()->prepare("
    SELECT name
    FROM cities
    ORDER BY name ASC
");

$stmt->execute();

$cities = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
    --tg-warning:#f59e0b;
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
    position:relative;
    padding:130px 0 140px;
    overflow:hidden;
    background:
        linear-gradient(rgba(15,23,42,.70),rgba(15,23,42,.75)),
        url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=1800');
    background-size:cover;
    background-position:center;
    color:#fff;
}

.tg-hero::before{
    content:'';
    position:absolute;
    inset:0;
    background:
        radial-gradient(circle at top right, rgba(255,255,255,.12), transparent 30%);
}

.tg-hero h1{
    font-weight:800;
    line-height:1.1;
    font-size:clamp(2.8rem,6vw,5rem);
}

.tg-hero .lead{
    font-size:1.15rem;
    color:rgba(255,255,255,.85);
}

.btn-hero{
    background:linear-gradient(135deg,var(--tg-primary),var(--tg-secondary));
    color:#fff;
    border:none;
    padding:15px 32px;
    border-radius:16px;
    font-weight:700;
    font-size:1rem;
    transition:.3s ease;
    box-shadow:0 10px 30px rgba(79,70,229,.35);
}

.btn-hero:hover{
    transform:translateY(-2px);
    color:#fff;
}

/*
|--------------------------------------------------------------------------
| SEARCH CARD
|--------------------------------------------------------------------------
*/

.tg-search-card{
    margin-top:-70px;
    position:relative;
    z-index:20;
    background:#fff;
    padding:35px;
    border-radius:28px;
    box-shadow:0 15px 50px rgba(0,0,0,.08);
    border:1px solid rgba(255,255,255,.3);
    backdrop-filter:blur(14px);
}

.form-control,
.form-select{
    border-radius:14px;
    padding:14px 18px;
    border:1px solid var(--tg-border);
    transition:.2s ease;
}

.form-control:focus,
.form-select:focus{
    border-color:var(--tg-primary);
    box-shadow:0 0 0 .2rem rgba(79,70,229,.15);
}

.btn-primary{
    background:linear-gradient(135deg,var(--tg-primary),var(--tg-secondary));
    border:none;
    border-radius:14px;
    font-weight:700;
}

.btn-primary:hover{
    opacity:.95;
}

/*
|--------------------------------------------------------------------------
| FEATURE CARDS
|--------------------------------------------------------------------------
*/

.tg-feature{
    background:#fff;
    border-radius:24px;
    padding:35px 28px;
    text-align:center;
    height:100%;
    transition:.3s ease;
    box-shadow:0 10px 30px rgba(0,0,0,.05);
}

.tg-feature:hover{
    transform:translateY(-8px);
}

.tg-feature i{
    width:80px;
    height:80px;
    margin:auto;
    border-radius:20px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:34px;
    background:linear-gradient(135deg,#eef2ff,#ede9fe);
    color:var(--tg-primary);
}

/*
|--------------------------------------------------------------------------
| DESTINATION BUTTONS
|--------------------------------------------------------------------------
*/

.tg-destination-btn{
    border-radius:50px;
    padding:12px 24px;
    font-weight:600;
    transition:.25s ease;
}

.tg-destination-btn:hover{
    background:var(--tg-primary);
    color:#fff;
    border-color:var(--tg-primary);
    transform:translateY(-2px);
}

/*
|--------------------------------------------------------------------------
| STATS
|--------------------------------------------------------------------------
*/

.tg-stats{
    background:#fff;
    border-radius:28px;
    padding:45px;
    box-shadow:0 10px 40px rgba(0,0,0,.05);
}

.tg-stat{
    text-align:center;
}

.tg-stat h2{
    font-size:2.5rem;
    font-weight:800;
    color:var(--tg-primary);
}

.tg-stat p{
    margin:0;
    color:#64748b;
}

/*
|--------------------------------------------------------------------------
| RESPONSIVE
|--------------------------------------------------------------------------
*/

@media(max-width:768px){

    .tg-search-card{
        padding:25px;
        margin-top:-50px;
    }

    .tg-hero{
        padding:90px 0 110px;
    }

}

</style>

<!-- HERO -->

<section class="tg-hero">

    <div class="container text-center position-relative">

        <span class="badge bg-light text-primary px-4 py-2 rounded-pill shadow-sm mb-4">
            ✨ AI-Powered Travel Marketplace
        </span>

        <h1>
            Plan your dream trip
            <br>
            in <span class="text-warning">seconds.</span>
        </h1>

        <p class="lead mt-4 mx-auto" style="max-width:720px">

            Discover personalized AI itineraries,
            book travel packages,
            explore destinations,
            estimate budgets,
            and travel smarter with TripGenius.

        </p>

        <a
            href="<?= BASE_URL ?>/planner.php"
            class="btn btn-hero mt-4"
        >
            <i class="bi bi-stars me-2"></i>
            Start AI Planning
        </a>

    </div>

</section>

<!-- SEARCH -->

<div class="container">

    <div class="tg-search-card">

        <form
            action="<?= BASE_URL ?>/planner.php"
            method="GET"
            class="row g-4 align-items-end"
        >

            <!-- DESTINATION -->

            <div class="col-lg-5">

                <label class="form-label fw-bold">
                    <i class="bi bi-geo-alt-fill text-primary"></i>
                    Destination
                </label>

                <input
                    type="text"
                    list="cities"
                    name="destination"
                    class="form-control form-control-lg"
                    placeholder="Goa, Jaipur, Ooty, Manali..."
                    required
                >

                <datalist id="cities">

                    <?php foreach($cities as $city): ?>

                        <option value="<?= htmlspecialchars($city['name']) ?>">

                    <?php endforeach; ?>

                </datalist>

            </div>

            <!-- DAYS -->

            <div class="col-lg-2">

                <label class="form-label fw-bold">
                    <i class="bi bi-calendar-event text-primary"></i>
                    Days
                </label>

                <input
                    type="number"
                    name="days"
                    min="1"
                    max="14"
                    value="3"
                    class="form-control form-control-lg"
                >

            </div>

            <!-- BUDGET -->

            <div class="col-lg-3">

                <label class="form-label fw-bold">
                    <i class="bi bi-wallet2 text-primary"></i>
                    Budget
                </label>

                <select
                    name="budget"
                    class="form-select form-select-lg"
                >

                    <option value="low">
                        Budget
                    </option>

                    <option value="medium" selected>
                        Comfortable
                    </option>

                    <option value="luxury">
                        Luxury
                    </option>

                </select>

            </div>

            <!-- BUTTON -->

            <div class="col-lg-2 d-grid">

                <button class="btn btn-primary btn-lg">

                    <i class="bi bi-magic me-1"></i>
                    Plan Trip

                </button>

            </div>

        </form>

    </div>

    <!-- FEATURES -->

    <div class="row g-4 my-5">

        <div class="col-md-4">

            <div class="tg-feature">

                <i class="bi bi-robot"></i>

                <h4 class="fw-bold mt-4">
                    AI Itinerary
                </h4>

                <p class="text-muted mt-2 mb-0">

                    Smart day-wise plans
                    generated based on your
                    interests, travel type,
                    and budget.

                </p>

            </div>

        </div>

        <div class="col-md-4">

            <div class="tg-feature">

                <i class="bi bi-cash-coin"></i>

                <h4 class="fw-bold mt-4">
                    Budget Estimation
                </h4>

                <p class="text-muted mt-2 mb-0">

                    Get realistic INR
                    cost breakdowns for hotels,
                    food, attractions,
                    and transportation.

                </p>

            </div>

        </div>

        <div class="col-md-4">

            <div class="tg-feature">

                <i class="bi bi-cloud-arrow-down"></i>

                <h4 class="fw-bold mt-4">
                    Save & Export
                </h4>

                <p class="text-muted mt-2 mb-0">

                    Save trips to your account,
                    download itineraries,
                    and revisit plans anytime.

                </p>

            </div>

        </div>

    </div>

    <!-- STATS -->

    <div class="tg-stats my-5">

        <div class="row g-4">

            <div class="col-md-4">

                <div class="tg-stat">

                    <h2>10K+</h2>

                    <p>
                        AI itineraries generated
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="tg-stat">

                    <h2>500+</h2>

                    <p>
                        Travel packages available
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="tg-stat">

                    <h2>4.9★</h2>

                    <p>
                        User satisfaction rating
                    </p>

                </div>

            </div>

        </div>

    </div>

    <!-- DESTINATIONS -->

    <div class="text-center mb-5">

        <h2 class="fw-bold">
            Popular destinations
        </h2>

        <p class="text-muted mt-2">

            Explore India’s most loved destinations.

        </p>

        <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">

            <?php foreach($cities as $city): ?>

                <a
                    href="<?= BASE_URL ?>/planner.php?destination=<?= urlencode($city['name']) ?>"
                    class="btn btn-outline-primary tg-destination-btn"
                >

                    <?= htmlspecialchars($city['name']) ?>

                </a>

            <?php endforeach; ?>

        </div>

    </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>