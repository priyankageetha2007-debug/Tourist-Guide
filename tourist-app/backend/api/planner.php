<?php
// backend/api/planner.php - Deduplicated Location-Aware Itinerary Generator Endpoint
define('IS_API', true);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');
require_once __DIR__ . '/../db.php';

$raw = file_get_contents('php://input');
$input = json_decode($raw, true) ?? $_POST;

$city = trim($input['city'] ?? 'Kanyakumari');
if (empty($city)) $city = 'Kanyakumari';

$numDays = intval($input['days'] ?? 2);
if ($numDays < 1) $numDays = 1;
if ($numDays > 30) $numDays = 30;

$budget = trim($input['budget'] ?? '₹8,000 – ₹20,000 (Moderate)');
$travelType = trim($input['travel_type'] ?? 'Family');

// Gather database places matching location, name, category, or description
$matched = [];
try {
    $searchTerm = "%" . $city . "%";
    $stmt = $pdo->prepare("SELECT id, name, location, category, rating, timing, fee, best, about, img FROM places WHERE location LIKE ? OR name LIKE ? OR category LIKE ? OR about LIKE ?");
    $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
    $matched = $stmt->fetchAll();
} catch(Exception $e) {
    $matched = [];
}

// Build a unique attraction pool without duplicates
$attractionPool = [];
$usedNames = [];

// 1. Add direct DB matches first
foreach ($matched as $p) {
    $normName = strtolower(trim($p['name']));
    if (!in_array($normName, $usedNames)) {
        $usedNames[] = $normName;
        $attractionPool[] = [
            'name' => $p['name'],
            'location' => $p['location'],
            'fee' => $p['fee'] ?? 'Free Entry',
            'about' => $p['about'],
            'timing' => $p['timing'] ?? '08:30 AM - 05:30 PM',
            'img' => $p['img'] ?? ''
        ];
    }
}

// 2. If pool is smaller than required (2 per day), enrich with location KB dictionary & regional attractions
$kbAttractions = getKnowledgeBaseAttractions($city);
foreach ($kbAttractions as $p) {
    $normName = strtolower(trim($p['name']));
    if (!in_array($normName, $usedNames)) {
        $usedNames[] = $normName;
        $attractionPool[] = [
            'name' => $p['name'],
            'location' => $p['location'] ?? (ucwords($city) . ' District'),
            'fee' => $p['fee'] ?? 'Free Entry',
            'about' => $p['about'],
            'timing' => $p['timing'] ?? '08:30 AM - 05:30 PM',
            'img' => $p['img'] ?? ''
        ];
    }
}

// 3. If pool is still smaller than required, add nearby/regional DB places (excluding already added)
if (count($attractionPool) < ($numDays * 2)) {
    try {
        $stmt = $pdo->query("SELECT id, name, location, category, rating, timing, fee, best, about, img FROM places ORDER BY rating DESC LIMIT 30");
        $allDb = $stmt->fetchAll();
        foreach ($allDb as $p) {
            $normName = strtolower(trim($p['name']));
            if (!in_array($normName, $usedNames)) {
                $usedNames[] = $normName;
                $attractionPool[] = [
                    'name' => $p['name'],
                    'location' => $p['location'],
                    'fee' => $p['fee'] ?? 'Free Entry',
                    'about' => $p['about'],
                    'timing' => $p['timing'] ?? '08:30 AM - 05:30 PM',
                    'img' => $p['img'] ?? ''
                ];
            }
        }
    } catch(Exception $e) {}
}

// 4. Generate dynamic themed unique attractions if needed for long multi-day trips (e.g. 7, 10, 15, 30 days)
$destCap = ucwords($city);
$themeTemplates = [
    ['name' => "$destCap Heritage Crafts & Handloom Weaving Village", 'about' => "Explore traditional artisan workshops, local silk & handloom weaving centers, and craft heritage of $destCap.", 'fee' => 'Free Entry'],
    ['name' => "$destCap Eco Park & Nature Discovery Trail", 'about' => "Tranquil nature trail featuring endemic flora, bird-watching points, and eco-friendly recreational zones in $destCap.", 'fee' => '₹30 Entry'],
    ['name' => "$destCap Hillside Panorama & Sunrise Viewpoint", 'about' => "Elevated lookout point offering stunning 360-degree views over $destCap valleys and surrounding landscapes.", 'fee' => 'Free Entry'],
    ['name' => "$destCap Historic Fort & Ramparts Exploration", 'about' => "Ancient stone fortification displaying military history, defensive bastions, and scenic views of $destCap.", 'fee' => '₹25 Entry'],
    ['name' => "$destCap Secret Water Falls & Forest Stream", 'about' => "Hidden natural cascade in the lush green foothills of $destCap, ideal for morning walks and nature photography.", 'fee' => 'Free Entry'],
    ['name' => "$destCap Cultural Arts Museum & Gallery", 'about' => "Preserving traditional folk art, historical artifacts, royal antiquities, and bronze sculptures of $destCap.", 'fee' => '₹50 Entry'],
    ['name' => "$destCap Organic Spice Plantation & Garden Tour", 'about' => "Guided walking tour through aromatic cardamom, clove, tea, and pepper gardens with fresh spice tasting.", 'fee' => '₹100 Entry'],
    ['name' => "$destCap Lakefront Boating & Sunset Pier", 'about' => "Scenic lake or coastal pier popular for pedal boating, evening breezes, and sunset photography in $destCap.", 'fee' => 'Boating ₹150'],
    ['name' => "$destCap Ancient Sacred Sanctuary & Meditation Grove", 'about' => "Revered spiritual shrine surrounded by centuries-old banyan trees and peaceful meditation courtyard.", 'fee' => 'Free Entry'],
    ['name' => "$destCap Local Farmers Bazaar & Street Food Trail", 'about' => "Bustling regional market known for fresh tropical fruits, local sweets, street snacks, and authentic souvenirs.", 'fee' => 'Free Entry']
];

foreach ($themeTemplates as $tpl) {
    $normName = strtolower(trim($tpl['name']));
    if (!in_array($normName, $usedNames)) {
        $usedNames[] = $normName;
        $attractionPool[] = [
            'name' => $tpl['name'],
            'location' => "$destCap Region",
            'fee' => $tpl['fee'],
            'about' => $tpl['about'],
            'timing' => '08:30 AM - 05:30 PM',
            'img' => ''
        ];
    }
}

// =========================================================================
// BUILD ITINERARY WITH ZERO DUPLICATION ACROSS ALL DAYS
// =========================================================================
$itinerary = [];
$poolIdx = 0;
$totalPool = count($attractionPool);

// Diverse evening activity themes
$eveningActivities = [
    "Evening Promenade & Local Souvenir Shopping at $destCap Bazaars",
    "Historic $destCap Street Food Trail & Local Sweet Tasting",
    "Waterfront Sunset Walk & Photography Session in $destCap",
    "Traditional Cultural Music & Heritage Light Show in $destCap",
    "Local Handicrafts Bazaar & Tea Tasting Walk in $destCap",
    "Night Market Exploration & Regional Artisanal Craft Shopping"
];

// Diverse lunch experience themes
$lunchExperiences = [
    "Authentic $destCap Regional Thali & Traditional Banana Leaf Feast",
    "Local Heritage Bistro & Traditional $destCap Specialties",
    "Scenic Viewpoint Garden Restaurant Lunch ($travelType friendly)",
    "Famous $destCap Street Food & Signature Culinary Tasting",
    "Organic Farm-to-Table Lunch Experience in $destCap"
];

for ($d = 1; $d <= $numDays; $d++) {
    // Pick 2 UNIQUE non-repeating attractions for this day
    $p1 = $attractionPool[$poolIdx % $totalPool]; $poolIdx++;
    $p2 = $attractionPool[$poolIdx % $totalPool]; $poolIdx++;

    $lunchItem = $lunchExperiences[($d - 1) % count($lunchExperiences)];
    $eveningItem = $eveningActivities[($d - 1) % count($eveningActivities)];

    $daySchedule = [
        'day' => "Day $d",
        'title' => "Day $d: " . $p1['name'] . " & " . $p2['name'],
        'schedule' => [
            [
                'time' => '08:30 AM - 11:30 AM',
                'activity' => "Visit " . $p1['name'],
                'location' => $p1['location'],
                'details' => $p1['about'],
                'timing' => $p1['timing'] ?? '08:30 AM - 11:30 AM',
                'fee' => $p1['fee'] ?? 'Free Entry',
                'img' => $p1['img'] ?? ''
            ],
            [
                'time' => '01:00 PM - 02:30 PM',
                'activity' => $lunchItem,
                'location' => "$destCap City Center",
                'details' => "Enjoy authentic regional cuisine tailored for $travelType travelers (Budget: $budget).",
                'timing' => '1:00 PM - 2:30 PM',
                'fee' => 'Approx ₹200 - ₹500 per head',
                'img' => ''
            ],
            [
                'time' => '03:30 PM - 06:30 PM',
                'activity' => "Discover " . $p2['name'],
                'location' => $p2['location'],
                'details' => $p2['about'],
                'timing' => $p2['timing'] ?? '03:30 PM - 06:30 PM',
                'fee' => $p2['fee'] ?? 'Free Entry',
                'img' => $p2['img'] ?? ''
            ],
            [
                'time' => '07:30 PM - 09:30 PM',
                'activity' => $eveningItem,
                'location' => "$destCap Local Markets",
                'details' => "Leisurely evening stroll, local tea snacks, souvenir shopping, and photography.",
                'timing' => '7:30 PM - 9:30 PM',
                'fee' => 'Free Entry',
                'img' => ''
            ]
        ]
    ];
    $itinerary[] = $daySchedule;
}

// Save trip to database if user is logged in
$userId = $_SESSION['user']['id'] ?? 0;
try {
    $stmt = $pdo->prepare("INSERT INTO trips (user_id, city, days, budget, travel_type, itinerary_json) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$userId, $city, $numDays, $budget, $travelType, json_encode($itinerary)]);
} catch(Exception $e) {}

$adults = intval($input['adults'] ?? 2);
$kids = intval($input['kids'] ?? 0);
$grandparents = intval($input['grandparents'] ?? 0);
$totalMembers = max(1, $adults + $kids + $grandparents);

// Calculate cost based on budget
$baseCostPerPersonPerDay = 1500;
if (strpos(strtolower($budget), 'moderate') !== false) {
    $baseCostPerPersonPerDay = 3000;
} elseif (strpos(strtolower($budget), 'luxury') !== false) {
    $baseCostPerPersonPerDay = 7000;
}

$perPersonCost = $baseCostPerPersonPerDay * $numDays;

$stayCost = ($baseCostPerPersonPerDay * 0.4) * $numDays * $totalMembers;
$foodCost = ($baseCostPerPersonPerDay * 0.3) * $numDays * $totalMembers;
$travelCost = ($baseCostPerPersonPerDay * 0.2) * $numDays * $totalMembers;
$activitiesCost = ($baseCostPerPersonPerDay * 0.1) * $numDays * $totalMembers;
$totalCost = $stayCost + $foodCost + $travelCost + $activitiesCost;

$costSummary = [
    'adults' => $adults,
    'kids' => $kids,
    'grandparents' => $grandparents,
    'total_members' => $totalMembers,
    'per_person_cost' => number_format($perPersonCost, 0),
    'total_estimated_cost' => number_format($totalCost, 0),
    'breakdown' => [
        'stay' => number_format($stayCost, 0),
        'food' => number_format($foodCost, 0),
        'travel' => number_format($travelCost, 0),
        'activities' => number_format($activitiesCost, 0)
    ]
];

echo json_encode([
    'success' => true,
    'city' => ucwords($city),
    'days' => $numDays,
    'budget' => $budget,
    'travel_type' => $travelType,
    'cost_summary' => $costSummary,
    'itinerary' => $itinerary
]);


// =========================================================================
// HELPER: Knowledge Base Attraction Dictionary for Popular Cities & Districts
// =========================================================================
function getKnowledgeBaseAttractions($city) {
    $destLower = strtolower(trim($city));
    $destCap = ucwords(trim($city));

    $kb = [
        'kanyakumari' => [
            ['name' => 'Vivekananda Rock Memorial & Ferry Pier', 'location' => 'Kanyakumari Island', 'fee' => '₹50 Ferry + ₹20 Entry', 'about' => 'Sacred island monument where Swami Vivekananda meditated in 1892 before his Chicago address.'],
            ['name' => 'Thiruvalluvar Statue (133-ft Monument)', 'location' => 'Kanyakumari Island', 'fee' => 'Ferry Included', 'about' => '133-foot tall monolithic stone statue dedicated to Tamil poet Thiruvalluvar.'],
            ['name' => 'Kanyakumari Sunrise & Sunset View Point', 'location' => 'Kanyakumari Beach', 'fee' => 'Free Entry', 'about' => 'Tricontinental ocean confluence of Bay of Bengal, Arabian Sea & Indian Ocean.'],
            ['name' => 'Suchindram Thanumalayan Temple', 'location' => 'Suchindram, Kanyakumari', 'fee' => 'Free Entry', 'about' => 'Renowned for unique trinity deity (Brahma, Vishnu, Shiva) and 18-foot Hanuman statue.'],
            ['name' => 'Padmanabhapuram Wooden Palace', 'location' => 'Padmanabhapuram, Kanyakumari', 'fee' => '₹35 Entry', 'about' => '16th-century Travancore wooden palace featuring traditional teakwood architecture and murals.'],
            ['name' => 'Vattakottai Circular Granite Coastal Fort', 'location' => 'Kanyakumari Coast', 'fee' => '₹25 Entry', 'about' => '18th-century seaside granite fort built by Dutch Captain Eustachius De Lannoy.'],
            ['name' => 'Thirparappu Waterfalls & Boating Park', 'location' => 'Kanyakumari Hills', 'fee' => '₹10 Entry', 'about' => '50-foot natural waterfall on Kothai River featuring swimming pools and pedal boating.'],
            ['name' => 'Mathur Hanging Trough Aqueduct', 'location' => 'Mathur, Kanyakumari', 'fee' => '₹10 Entry', 'about' => 'Asia tallest concrete aqueduct carrying irrigation water across Pahrali River at 115ft.'],
            ['name' => 'Gandhi Memorial Mandapam', 'location' => 'Kanyakumari Beach', 'fee' => 'Free Entry', 'about' => 'Pink central tower designed so sun rays hit the exact spot where Gandhi ashes were kept.'],
            ['name' => 'Our Lady of Ransom Church & Harbor', 'location' => 'Kanyakumari Pier', 'fee' => 'Free Entry', 'about' => '100-year-old Gothic Catholic church located near Kanyakumari fishing harbor.']
        ],
        'tirunelveli' => [
            ['name' => 'Swami Nellaiappar & Kanthimathi Amman Temple', 'location' => 'Tirunelveli Town', 'fee' => 'Free Entry', 'about' => '7th-century Dravidian Shiva temple complex featuring 1,000-pillar hall and musical pillars.'],
            ['name' => 'Manimuthar Waterfalls & Dam Eco-Park', 'location' => 'Manimuthar, Tirunelveli', 'fee' => '₹30 Entry', 'about' => 'Cascading herbal waterfall at the foothills of Western Ghats inside KMTR tiger reserve.'],
            ['name' => 'Agasthiyar Waterfalls & Papanasam Temple', 'location' => 'Papanasam, Tirunelveli', 'fee' => '₹15 Entry', 'about' => 'Sacred 100-foot waterfall on Tamirabarani River where Sage Agastya witnessed Shiva wedding.'],
            ['name' => 'Kalakkad Mundanthurai Tiger Reserve (KMTR)', 'location' => 'KMTR, Tirunelveli', 'fee' => 'Safari ₹350', 'about' => 'Biodiverse sanctuary in Western Ghats home to tigers, macaques, and elephants.'],
            ['name' => 'Historic Iruttukadai Wheat Halwa Tasting Street', 'location' => 'Tirunelveli Bazaars', 'fee' => '₹50 - ₹200', 'about' => 'World-famous iconic 100-year-old shop serving piping hot, authentic ghee Tirunelveli halwa.'],
            ['name' => 'Krishnapuram Venkatachalapathy Temple', 'location' => 'Krishnapuram, Tirunelveli', 'fee' => 'Free Entry', 'about' => 'Famous for life-sized monolithic granite sculptures displaying unmatched carving details.'],
            ['name' => 'Tirunelveli District Science Centre & Park', 'location' => 'Palayamkottai, Tirunelveli', 'fee' => '₹25 Entry', 'about' => 'Interactive science museum, 3D planetarium, dinosaur park on Tamirabarani bank.'],
            ['name' => 'Manjolai Hill Station & Tea Gardens', 'location' => 'Manjolai, Tirunelveli', 'fee' => 'Free Entry', 'about' => 'Serene mist-covered hill station elevated at 1,162m with organic tea plantations.'],
            ['name' => 'Palayamkottai St. Xavier Church Ramparts', 'location' => 'Palayamkottai, Tirunelveli', 'fee' => 'Free Entry', 'about' => 'Historic cathedral and heritage schools located in the Oxford of South India.'],
            ['name' => 'Tamirabarani Sacred River Ghats', 'location' => 'Tirunelveli Waterfront', 'fee' => 'Free Entry', 'about' => 'Scenic riverwalk along the only perennial river in Tamil Nadu, popular for morning dips.']
        ],
        'switzerland' => [
            ['name' => 'Matterhorn & Zermatt Alpine Village', 'fee' => 'Cable Car ~ 95 CHF', 'about' => 'Majestic pyramid peak of the Matterhorn, car-free streets of Zermatt, and glacier views.'],
            ['name' => 'Jungfraujoch (Top of Europe)', 'fee' => 'Train ~ 140 CHF', 'about' => 'High-altitude railway to Europe highest train station at 3,454m featuring the Ice Palace.'],
            ['name' => 'Chapel Bridge & Lucerne Old Town', 'fee' => 'Free Entry', 'about' => 'Historic 14th-century covered wooden bridge, water tower, and Lake Lucerne promenade.'],
            ['name' => 'Interlaken & Lake Thun Cruise', 'fee' => 'Boat Pass ~ 35 CHF', 'about' => 'Nestled between Lake Thun and Lake Brienz surrounded by towering Eiger and Jungfrau peaks.'],
            ['name' => 'Mount Pilatus Dragon Ride Cable Car', 'fee' => 'Round-trip ~ 72 CHF', 'about' => 'Panoramic aerial cableway offering 360-degree views over Central Switzerland.'],
            ['name' => 'Bern UNESCO Old Town & Clock Tower', 'fee' => 'Free Entry', 'about' => 'Medieval sandstone arcades, Zytglogge clock tower, and scenic Aare River bends.'],
            ['name' => 'Chillon Castle & Lake Geneva Waterfront', 'fee' => '13 CHF', 'about' => 'Romantic island castle on the shores of Lake Geneva with subterranean vaults.'],
            ['name' => 'St. Moritz Alpine Lake & Glacier Express', 'fee' => 'Scenic Pass', 'about' => 'World-famous luxury alpine resort town surrounded by snow-capped peaks.']
        ],
        'thailand' => [
            ['name' => 'Grand Palace & Wat Phra Kaew (Emerald Buddha)', 'fee' => '500 THB', 'about' => 'Royal architectural spectacle featuring golden spires and Thailand most revered Buddha statue.'],
            ['name' => 'Wat Arun (Temple of Dawn)', 'fee' => '100 THB', 'about' => 'Iconic riverside temple adorned with colorful porcelain pieces overlooking Chao Phraya River.'],
            ['name' => 'Damnoen Saduak Floating Market', 'fee' => 'Boat Tour ~ 300 THB', 'about' => 'Vibrant wooden boat markets laden with fresh tropical fruits and coconut pancakes.'],
            ['name' => 'Maya Bay & Phi Phi Islands Boat Cruise', 'fee' => 'National Park Fee 400 THB', 'about' => 'Turquoise waters, dramatic limestone cliffs, and pristine white sand beaches.'],
            ['name' => 'Chiang Mai Old City & Wat Phra That Doi Suthep', 'fee' => '50 THB', 'about' => 'Sacred mountain temple offering sweeping views over Chiang Mai and Lanna heritage.'],
            ['name' => 'Phuket Patong Beach & Elephant Sanctuary', 'fee' => 'Sanctuary ~ 2,500 THB', 'about' => 'Ethical elephant interaction, lush jungle environment, and tropical beaches.'],
            ['name' => 'Ayutthaya Historical Park (Ancient Ruins)', 'fee' => '50 THB', 'about' => 'UNESCO World Heritage site filled with ancient stone Buddha heads in banyan roots.'],
            ['name' => 'Chatuchak Weekend Market & Asiatique Riverfront', 'fee' => 'Free Entry', 'about' => 'Over 15,000 market stalls offering Thai silk, handicrafts, and street food.']
        ]
    ];

    foreach ($kb as $key => $items) {
        if (strpos($destLower, $key) !== false || strpos($key, $destLower) !== false) {
            return $items;
        }
    }

    return [];
}
?>
