<?php
declare(strict_types=1);

$pageTitle = 'AI Travel Planner';
require_once __DIR__ . '/includes/header.php';

/*
|--------------------------------------------------------------------------
| PRELOAD VALUES
|--------------------------------------------------------------------------
*/
$pre = [
    'destination' => trim($_GET['destination'] ?? ''),
    'days'        => max(1, min(14, (int)($_GET['days'] ?? 3))),
    'budget'      => $_GET['budget'] ?? 'medium',
];

/*
|--------------------------------------------------------------------------
| FETCH CITIES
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

:root{
    --tg-primary:#4f46e5;
    --tg-secondary:#6366f1;
    --tg-light:#f8fafc;
    --tg-dark:#0f172a;
    --tg-border:#e2e8f0;
}

body{
    background:#f5f7fb;
}

/* HERO */

.tg-hero{
    background:
    linear-gradient(rgba(0,0,0,.55),rgba(0,0,0,.55)),
    url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=1600');
    background-size:cover;
    background-position:center;
    border-radius:28px;
    padding:80px 40px;
    color:#fff;
    margin-bottom:40px;
    position:relative;
    overflow:hidden;
}

.tg-hero h1{
    font-size:52px;
    font-weight:800;
}

.tg-hero p{
    font-size:18px;
    max-width:700px;
    opacity:.92;
}

/* CARD */

.tg-card{
    background:#fff;
    border-radius:24px;
    box-shadow:0 10px 40px rgba(0,0,0,.06);
    border:none;
    overflow:hidden;
}

/* PROGRESS */

.tg-progress{
    height:10px;
    background:#e2e8f0;
    border-radius:50px;
    overflow:hidden;
}

#tgBar{
    height:100%;
    width:25%;
    background:linear-gradient(90deg,var(--tg-primary),var(--tg-secondary));
    transition:.3s ease;
}

/* STEP */

.tg-step{
    display:none;
    animation:fade .3s ease;
}

.tg-step.active{
    display:block;
}

@keyframes fade{
    from{
        opacity:0;
        transform:translateY(10px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* CHIP */

.tg-chip{
    border:1px solid var(--tg-border);
    padding:12px 18px;
    border-radius:14px;
    cursor:pointer;
    transition:.2s ease;
    background:#fff;
    font-weight:500;
}

.tg-chip:hover{
    border-color:var(--tg-primary);
    background:#eef2ff;
}

.tg-chip input{
    display:none;
}

.tg-chip.active{
    background:var(--tg-primary);
    color:#fff;
    border-color:var(--tg-primary);
}

/* LOADER */

.tg-loader{
    display:none;
    text-align:center;
    padding:40px;
}

.tg-loader.active{
    display:block;
}

.tg-spinner{
    width:70px;
    height:70px;
    border:6px solid #ddd;
    border-top-color:var(--tg-primary);
    border-radius:50%;
    margin:auto;
    animation:spin 1s linear infinite;
}

@keyframes spin{
    to{
        transform:rotate(360deg);
    }
}

/* RESULT */

.tg-day-card{
    background:#fff;
    border-radius:20px;
    padding:25px;
    margin-bottom:20px;
    box-shadow:0 8px 25px rgba(0,0,0,.05);
}

.tg-day-badge{
    background:var(--tg-primary);
    color:#fff;
    padding:6px 14px;
    border-radius:50px;
    font-size:13px;
    font-weight:600;
}

.tg-place{
    display:flex;
    gap:15px;
    margin-top:18px;
    padding:15px;
    border-radius:16px;
    background:#f8fafc;
}

.tg-place .icon{
    width:50px;
    height:50px;
    border-radius:14px;
    background:#eef2ff;
    display:flex;
    align-items:center;
    justify-content:center;
    color:var(--tg-primary);
    font-size:22px;
}

.tg-tag{
    display:inline-block;
    background:#e0e7ff;
    color:#4338ca;
    padding:4px 10px;
    border-radius:50px;
    font-size:12px;
    margin-top:5px;
}

.tg-feature{
    background:#fff;
    border-radius:18px;
    padding:20px;
    height:100%;
    box-shadow:0 5px 20px rgba(0,0,0,.04);
}

.tg-feature i{
    font-size:24px;
    color:var(--tg-primary);
    margin-bottom:10px;
}

@media(max-width:768px){

    .tg-hero{
        padding:50px 25px;
    }

    .tg-hero h1{
        font-size:34px;
    }

}

</style>

<div class="container py-5">

    <!-- HERO -->

    <div class="tg-hero">

        <h1>AI Travel Planner</h1>

        <p>
            Plan smarter trips with AI-generated itineraries,
            budget estimation, hotel suggestions, attractions,
            and day-wise schedules.
        </p>

    </div>

    <div class="row justify-content-center">

        <div class="col-lg-9">

            <!-- CARD -->

            <div class="tg-card p-4 p-lg-5">

                <h2 class="fw-bold mb-1">
                    Plan your next adventure
                </h2>

                <p class="text-muted mb-4">
                    Answer a few questions and let AI create your trip instantly.
                </p>

                <!-- PROGRESS -->

                <div class="tg-progress mb-4">
                    <div id="tgBar"></div>
                </div>

                <!-- FORM -->

                <form id="plannerForm">

                    <!-- STEP 1 -->

                    <div class="tg-step active" data-step="1">

                        <h4 class="fw-bold">
                            📍 Destination
                        </h4>

                        <input
                            type="text"
                            name="destination"
                            class="form-control form-control-lg mt-3"
                            list="cities"
                            placeholder="Enter destination"
                            value="<?= htmlspecialchars($pre['destination']) ?>"
                            required
                        >

                        <datalist id="cities">

                            <?php foreach($cities as $city): ?>

                                <option value="<?= htmlspecialchars($city['name']) ?>">

                            <?php endforeach; ?>

                        </datalist>

                    </div>

                    <!-- STEP 2 -->

                    <div class="tg-step" data-step="2">

                        <h4 class="fw-bold">
                            🗓️ Trip Duration
                        </h4>

                        <input
                            type="number"
                            min="1"
                            max="14"
                            name="days"
                            class="form-control form-control-lg mt-3"
                            value="<?= (int)$pre['days'] ?>"
                            required
                        >

                        <h4 class="fw-bold mt-5">
                            💰 Budget
                        </h4>

                        <div class="d-flex flex-wrap gap-2 mt-3">

                            <?php
                            $budgets = [
                                'low' => 'Budget',
                                'medium' => 'Comfort',
                                'luxury' => 'Luxury'
                            ];
                            ?>

                            <?php foreach($budgets as $value => $label): ?>

                                <label class="tg-chip <?= $pre['budget'] === $value ? 'active' : '' ?>">

                                    <input
                                        type="radio"
                                        name="budget"
                                        value="<?= $value ?>"
                                        <?= $pre['budget'] === $value ? 'checked' : '' ?>
                                    >

                                    <?= $label ?>

                                </label>

                            <?php endforeach; ?>

                        </div>

                    </div>

                    <!-- STEP 3 -->

                    <div class="tg-step" data-step="3">

                        <h4 class="fw-bold">
                            👥 Travel Type
                        </h4>

                        <div class="d-flex flex-wrap gap-2 mt-3">

                            <?php
                            $travelTypes = [
                                'solo' => 'Solo',
                                'couple' => 'Couple',
                                'family' => 'Family',
                                'friends' => 'Friends'
                            ];
                            ?>

                            <?php foreach($travelTypes as $value => $label): ?>

                                <label class="tg-chip">

                                    <input
                                        type="radio"
                                        name="travel_type"
                                        value="<?= $value ?>"
                                        <?= $value === 'solo' ? 'checked' : '' ?>
                                    >

                                    <?= $label ?>

                                </label>

                            <?php endforeach; ?>

                        </div>

                    </div>

                    <!-- STEP 4 -->

                    <div class="tg-step" data-step="4">

                        <h4 class="fw-bold">
                            ❤️ Interests
                        </h4>

                        <p class="text-muted">
                            Select all that match your vibe.
                        </p>

                        <div class="d-flex flex-wrap gap-2">

                            <?php
                            $interests = [
                                'food',
                                'adventure',
                                'temples',
                                'nightlife',
                                'shopping',
                                'nature',
                                'sightseeing'
                            ];
                            ?>

                            <?php foreach($interests as $interest): ?>

                                <label class="tg-chip">

                                    <input
                                        type="checkbox"
                                        name="interests[]"
                                        value="<?= $interest ?>"
                                    >

                                    <?= ucfirst($interest) ?>

                                </label>

                            <?php endforeach; ?>

                        </div>

                    </div>

                    <!-- BUTTONS -->

                    <div class="d-flex justify-content-between mt-5">

                        <button
                            type="button"
                            class="btn btn-light px-4"
                            id="tgBack"
                            disabled
                        >
                            Back
                        </button>

                        <button
                            type="button"
                            class="btn btn-primary px-4"
                            id="tgNext"
                        >
                            Next
                        </button>

                        <button
                            type="submit"
                            class="btn btn-primary px-4 d-none"
                            id="tgGenerate"
                        >
                            Generate AI Trip
                        </button>

                    </div>

                </form>

            </div>

            <!-- LOADER -->

            <div class="tg-loader" id="tgLoader">

                <div class="tg-spinner"></div>

                <p class="text-muted mt-3">
                    AI is building your itinerary...
                </p>

            </div>

            <!-- RESULT -->

            <div id="tgResult" class="mt-4"></div>

        </div>

    </div>

</div>

<script>

(() => {

    const form = document.getElementById('plannerForm');
    const steps = document.querySelectorAll('.tg-step');

    const nextBtn = document.getElementById('tgNext');
    const backBtn = document.getElementById('tgBack');
    const generateBtn = document.getElementById('tgGenerate');

    const progressBar = document.getElementById('tgBar');

    let current = 1;

    function updateStep(){

        steps.forEach(step => {

            step.classList.toggle(
                'active',
                parseInt(step.dataset.step) === current
            );

        });

        progressBar.style.width = (current * 25) + '%';

        backBtn.disabled = current === 1;

        nextBtn.classList.toggle('d-none', current === 4);

        generateBtn.classList.toggle('d-none', current !== 4);

    }

    nextBtn.addEventListener('click', () => {

        const activeStep = document.querySelector('.tg-step.active');

        const required = activeStep.querySelector('[required]');

        if(required && !required.value){

            required.reportValidity();
            return;

        }

        current++;

        updateStep();

    });

    backBtn.addEventListener('click', () => {

        current--;

        updateStep();

    });

    /*
    |--------------------------------------------------------------------------
    | ACTIVE CHIP
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll('.tg-chip').forEach(chip => {

        chip.addEventListener('click', () => {

            const input = chip.querySelector('input');

            if(input.type === 'radio'){

                document.querySelectorAll(
                    `input[name="${input.name}"]`
                ).forEach(el => {

                    el.parentElement.classList.remove('active');

                });

                chip.classList.add('active');

            }else{

                chip.classList.toggle('active');

            }

        });

    });

    /*
    |--------------------------------------------------------------------------
    | SUBMIT
    |--------------------------------------------------------------------------
    */

    form.addEventListener('submit', async (e) => {

        e.preventDefault();

        document.getElementById('tgLoader').classList.add('active');

        document.getElementById('tgResult').innerHTML = '';

        const fd = new FormData(form);

        const payload = {
            destination: fd.get('destination'),
            days: fd.get('days'),
            budget: fd.get('budget'),
            travel_type: fd.get('travel_type'),
            interests: fd.getAll('interests[]')
        };

        try{

            const response = await fetch(
                'api/generate.php',
                {
                    method:'POST',
                    headers:{
                        'Content-Type':'application/json'
                    },
                    body:JSON.stringify(payload)
                }
            );

            const data = await response.json();

            renderItinerary(data);

        }catch(error){

            console.error(error);

            document.getElementById('tgResult').innerHTML = `
                <div class="alert alert-danger">
                    Failed to generate itinerary.
                </div>
            `;

        }finally{

            document.getElementById('tgLoader').classList.remove('active');

        }

    });

    /*
    |--------------------------------------------------------------------------
    | RENDER ITINERARY
    |--------------------------------------------------------------------------
    */

    function renderItinerary(data){

        let html = '';

        html += `
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

                <h2 class="fw-bold">
                    ${data.destination} Travel Plan
                </h2>

                <div class="badge bg-primary p-2">
                    ${data.days.length} Days
                </div>

            </div>
        `;

        data.days.forEach(day => {

            html += `
                <div class="tg-day-card">

                    <span class="tg-day-badge">
                        Day ${day.day}
                    </span>

                    <h4 class="fw-bold mt-3">
                        ${day.title}
                    </h4>

                    <p class="text-muted">
                        ${day.summary}
                    </p>
            `;

            day.places.forEach(place => {

                html += `
                    <div class="tg-place">

                        <div class="icon">
                            📍
                        </div>

                        <div class="flex-grow-1">

                            <div class="d-flex justify-content-between">

                                <strong>
                                    ${place.name}
                                </strong>

                                <span class="small text-muted">
                                    ₹${place.cost_inr}
                                </span>

                            </div>

                            <div class="tg-tag">
                                ${place.category}
                            </div>

                            <div class="small text-muted mt-2">
                                ${place.description}
                            </div>

                        </div>

                    </div>
                `;

            });

            html += `
                    <div class="text-end mt-3 small text-muted">
                        Day Budget:
                        <strong>
                            ₹${day.day_cost_inr}
                        </strong>
                    </div>

                </div>
            `;

        });

        html += `
            <div class="tg-feature mt-4">

                <h5 class="fw-bold mb-3">
                    AI Travel Insights
                </h5>

                <ul>

                    ${data.tips.map(tip => `
                        <li>${tip}</li>
                    `).join('')}

                </ul>

                <div class="mt-3">

                    <strong>
                        Estimated Total Cost:
                    </strong>

                    ₹${data.estimated_cost_inr}

                </div>

            </div>
        `;

        document.getElementById('tgResult').innerHTML = html;

        window.scrollTo({
            top:document.getElementById('tgResult').offsetTop - 100,
            behavior:'smooth'
        });

    }

})();
</script>

<?php
require_once __DIR__ . '/includes/footer.php';
?>