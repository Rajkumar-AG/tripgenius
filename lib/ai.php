<?php
// =====================================================
// AI Itinerary Engine
// Uses OpenAI if OPENAI_API_KEY is set, else rule-based.
// =====================================================
require_once __DIR__ . '/../config/config.php';

function generate_itinerary(array $params): array {
    // params: destination, days, budget, travel_type, interests[]
    $destination = trim($params['destination'] ?? '');
    $days        = max(1, min(14, (int)($params['days'] ?? 3)));
    $budget      = in_array($params['budget'] ?? '', ['low','medium','luxury']) ? $params['budget'] : 'medium';
    $travel_type = in_array($params['travel_type'] ?? '', ['solo','family','friends','couple']) ? $params['travel_type'] : 'solo';
    $interests   = array_values(array_filter((array)($params['interests'] ?? [])));

    if (OPENAI_API_KEY !== '') {
        $ai = openai_itinerary($destination, $days, $budget, $travel_type, $interests);
        if ($ai) return $ai;
    }
    return rule_based_itinerary($destination, $days, $budget, $travel_type, $interests);
}

// ----------------- OPENAI -----------------
function openai_itinerary($destination,$days,$budget,$travel_type,$interests): ?array {
    $sys = "You are TripGenius, an expert Indian travel planner. Always reply with valid minified JSON only.";
    $user = "Create a {$days}-day itinerary for {$destination}.\n"
          . "Travel style: {$travel_type}. Budget: {$budget}.\n"
          . "Interests: " . (implode(', ',$interests) ?: 'general sightseeing') . ".\n"
          . "Return JSON with keys: best_time (string), tips (array of 3 short strings), "
          . "estimated_cost_inr (integer for full trip per person), "
          . "days (array). Each day: {day, title, summary, places: [{name, category, description, cost_inr, duration_hours, lat, lng}]}. "
          . "Use realistic Indian INR prices. 3-5 places per day mixing food, sightseeing, and the user's interests.";

    $body = [
        'model' => OPENAI_MODEL,
        'messages' => [
            ['role'=>'system','content'=>$sys],
            ['role'=>'user','content'=>$user],
        ],
        'response_format' => ['type'=>'json_object'],
        'temperature' => 0.8,
    ];

    $ch = curl_init('https://api.openai.com/v1/chat/completions');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_TIMEOUT => 45,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . OPENAI_API_KEY,
            'Content-Type: application/json',
        ],
        CURLOPT_POSTFIELDS => json_encode($body),
    ]);
    $resp = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($code !== 200 || !$resp) return null;

    $json = json_decode($resp, true);
    $content = $json['choices'][0]['message']['content'] ?? '';
    $data = json_decode($content, true);
    if (!is_array($data) || empty($data['days'])) return null;
    $data['source'] = 'openai';
    return $data;
}

// ----------------- RULE-BASED FALLBACK -----------------
function rule_based_itinerary($destination,$days,$budget,$travel_type,$interests): array {
    $pdo = db();
    // Find city (case-insensitive, contains)
    $stmt = $pdo->prepare("SELECT * FROM cities WHERE LOWER(name) = LOWER(?) LIMIT 1");
    $stmt->execute([$destination]);
    $city = $stmt->fetch();

    $places = [];
    if ($city) {
        $stmt = $pdo->prepare("SELECT * FROM places WHERE city_id = ?");
        $stmt->execute([$city['id']]);
        $places = $stmt->fetchAll();
    }

    $best_time = $city['best_time'] ?? 'October to March';
    $tips = [
        "Carry a valid ID card and keep digital backups.",
        "Book inter-city travel and stays in advance during peak season.",
        "Try local cuisine — it's often the highlight of the trip!",
    ];

    if (empty($places)) {
        // Generic fallback when city not in DB
        $generic = generic_places($destination);
        return assemble_days($generic, $days, $budget, $interests, $best_time, $tips, 'fallback-generic');
    }

    // Filter by budget tier (allow same or lower)
    $tierRank = ['low'=>1,'medium'=>2,'luxury'=>3];
    $maxTier = $tierRank[$budget];
    $eligible = array_filter($places, fn($p)=> $tierRank[$p['budget_tier']] <= $maxTier);

    // Boost interest matches
    $interestMap = [
        'food'=>['food'], 'adventure'=>['adventure','nature'],
        'temples'=>['temple'], 'nightlife'=>['nightlife'],
        'shopping'=>['shopping'], 'nature'=>['nature','adventure'],
        'sightseeing'=>['attraction'],
    ];
    $boostCats = [];
    foreach ($interests as $i) {
        $boostCats = array_merge($boostCats, $interestMap[strtolower($i)] ?? []);
    }
    usort($eligible, function($a,$b) use ($boostCats){
        $aw = in_array($a['category'],$boostCats) ? 1 : 0;
        $bw = in_array($b['category'],$boostCats) ? 1 : 0;
        return $bw <=> $aw;
    });

    return assemble_days(array_values($eligible), $days, $budget, $interests, $best_time, $tips, 'rule-based');
}

function assemble_days(array $pool, int $days, string $budget, array $interests, string $best_time, array $tips, string $source): array {
    $perDay = 4;
    $result = ['best_time'=>$best_time, 'tips'=>$tips, 'days'=>[], 'source'=>$source];
    $total = 0;
    $idx = 0;
    $count = count($pool);

    for ($d=1; $d<=$days; $d++){
        $dayPlaces = [];
        $dayCost = 0;
        for ($k=0; $k<$perDay && $count>0; $k++){
            $p = $pool[$idx % $count];
            $dayPlaces[] = [
                'id'    => $p['id'] ?? null,
                'name'  => $p['name'],
                'category' => $p['category'],
                'description' => $p['description'],
                'cost_inr' => (int)$p['cost_estimate'],
                'duration_hours' => (float)$p['duration_hours'],
                'lat' => $p['latitude'] ?? null,
                'lng' => $p['longitude'] ?? null,
            ];
            $dayCost += (int)$p['cost_estimate'];
            $idx++;
        }
        $themes = ['Arrival & Highlights','Culture & Cuisine','Adventure & Nature','Hidden Gems','Markets & Local Life','Relax & Reflect','Farewell Day'];
        $title = $themes[($d-1) % count($themes)];
        $result['days'][] = [
            'day' => $d,
            'title' => "Day {$d} · {$title}",
            'summary' => "A curated mix tailored to your {$budget} budget" . ($interests ? " and interests in " . implode(', ',$interests) : '') . ".",
            'places' => $dayPlaces,
            'day_cost_inr' => $dayCost,
        ];
        $total += $dayCost;
    }
    $result['estimated_cost_inr'] = $total + ($budget==='luxury' ? 8000*$days : ($budget==='medium' ? 3500*$days : 1500*$days));
    return $result;
}

function generic_places(string $destination): array {
    $base = [
        ['name'=>"Old Town of {$destination}",'category'=>'attraction','description'=>"Walk through the historic centre.",'cost_estimate'=>100,'duration_hours'=>3,'latitude'=>null,'longitude'=>null,'budget_tier'=>'low'],
        ['name'=>"Local Market in {$destination}",'category'=>'shopping','description'=>"Souvenirs, spices and street food.",'cost_estimate'=>500,'duration_hours'=>2,'latitude'=>null,'longitude'=>null,'budget_tier'=>'low'],
        ['name'=>"Famous Temple of {$destination}",'category'=>'temple','description'=>"Iconic spiritual landmark.",'cost_estimate'=>0,'duration_hours'=>1.5,'latitude'=>null,'longitude'=>null,'budget_tier'=>'low'],
        ['name'=>"Signature Restaurant in {$destination}",'category'=>'food','description'=>"Try the regional thali.",'cost_estimate'=>800,'duration_hours'=>1.5,'latitude'=>null,'longitude'=>null,'budget_tier'=>'medium'],
        ['name'=>"Scenic Viewpoint near {$destination}",'category'=>'nature','description'=>"Best at sunset.",'cost_estimate'=>200,'duration_hours'=>2,'latitude'=>null,'longitude'=>null,'budget_tier'=>'low'],
        ['name'=>"Night Bazaar of {$destination}",'category'=>'nightlife','description'=>"Lively evening atmosphere.",'cost_estimate'=>600,'duration_hours'=>2,'latitude'=>null,'longitude'=>null,'budget_tier'=>'medium'],
    ];
    return $base;
}
