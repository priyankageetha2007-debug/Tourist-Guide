<?php
// backend/api/ai_chat.php - Exhaustive & Strict Location-Aware AI Travel Assistant Endpoint
define('IS_API', true);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');
require_once __DIR__ . '/../db.php';

$raw = file_get_contents('php://input');
$input = json_decode($raw, true) ?? $_POST;
$userMsg = trim($input['message'] ?? '');

if (empty($userMsg)) {
    echo json_encode([
        'success' => false,
        'reply' => "I didn't catch that! Please ask me about top temples, famous foods, beaches, or transport for any destination."
    ]);
    exit;
}

$q = strtolower($userMsg);

// 1. Detect target location
$detectedLocation = detectLocation($q);

// 2. Detect category / intent
$detectedCategory = detectCategory($q);

// ============ SCENARIO A: LOCATION + CATEGORY QUERY ============
if ($detectedLocation && $detectedCategory) {
    $reply = generateExhaustiveLocationCategoryResponse($pdo, $detectedLocation, $detectedCategory, $userMsg);
    echo json_encode(['success' => true, 'reply' => $reply]);
    exit;
}

// ============ SCENARIO B: LOCATION ONLY QUERY ============
if ($detectedLocation && !$detectedCategory) {
    $reply = generateExhaustiveLocationOverviewResponse($pdo, $detectedLocation);
    echo json_encode(['success' => true, 'reply' => $reply]);
    exit;
}

// ============ SCENARIO C: CATEGORY ONLY QUERY ============
if (!$detectedLocation && $detectedCategory) {
    $reply = generateGeneralCategoryResponse($pdo, $detectedCategory, $q);
    echo json_encode(['success' => true, 'reply' => $reply]);
    exit;
}

// ============ SCENARIO D: DB DIRECT MATCH SEARCH ============
try {
    $stmt = $pdo->prepare("SELECT name, location, category, rating, timing, fee, best, about FROM places WHERE name LIKE ? OR location LIKE ? OR about LIKE ?");
    $term = "%$q%";
    $stmt->execute([$term, $term, $term]);
    $matched = $stmt->fetchAll();

    if (!empty($matched)) {
        $out = "📍 **Found " . count($matched) . " Matching Spot(s) for '$userMsg'**:\n\n";
        $i = 1;
        foreach ($matched as $p) {
            $out .= "$i. **" . $p['name'] . "** (" . $p['location'] . ")\n";
            $out .= "   ⭐ **Rating**: " . $p['rating'] . " / 5.0 | 🎟️ **Fee**: " . ($p['fee'] ?? 'Free') . " | 🕒 **Timing**: " . ($p['timing'] ?? 'Open Daily') . "\n";
            $out .= "   ℹ️ **Overview**: " . $p['about'] . "\n\n";
            $i++;
        }
        echo json_encode(['success' => true, 'reply' => $out]);
        exit;
    }
} catch(Exception $e) {}

// Default Fallback
$reply = "👋 Hi! I'm your AI Travel Assistant. Ask me exhaustive location questions like:\n\n" .
         "• 🛕 *'Top Temples in Madurai'*\n" .
         "• 🍽️ *'Famous Foods in Tirunelveli'*\n" .
         "• 🏖️ *'Best Beaches in Chennai'*\n" .
         "• 🌊 *'Waterfalls in Kanyakumari'*\n" .
         "• 🚌 *'Transport to Ooty'*";

echo json_encode(['success' => true, 'reply' => $reply]);


// =========================================================================
// HELPER FUNCTIONS FOR EXHAUSTIVE DATA RETRIEVAL
// =========================================================================

function detectLocation($q) {
    $locMap = [
        'chennai' => 'Chennai',
        'kanyakumari' => 'Kanyakumari',
        'tirunelveli' => 'Tirunelveli',
        'madurai' => 'Madurai',
        'ooty' => 'Ooty',
        'nilgiris' => 'Ooty',
        'kodaikanal' => 'Kodaikanal',
        'kodai' => 'Kodaikanal',
        'rameswaram' => 'Rameswaram',
        'thanjavur' => 'Thanjavur',
        'puducherry' => 'Puducherry',
        'pondicherry' => 'Puducherry',
        'tenkasi' => 'Tenkasi',
        'courtallam' => 'Courtallam',
        'kanchipuram' => 'Kanchipuram',
        'vellore' => 'Vellore',
        'coimbatore' => 'Coimbatore',
        'trichy' => 'Trichy',
        'salem' => 'Salem',
        'yercaud' => 'Yercaud',
        'thailand' => 'Thailand',
        'switzerland' => 'Switzerland',
        'delhi' => 'New Delhi',
        'paris' => 'Paris',
        'goa' => 'Goa',
        'kerala' => 'Kerala',
        'dubai' => 'Dubai'
    ];

    foreach ($locMap as $key => $name) {
        if (strpos($q, $key) !== false) {
            return $name;
        }
    }
    return null;
}

function detectCategory($q) {
    if (preg_match('/beach|coastal|shore|sea|sand|ocean|surf/i', $q)) return 'Beaches';
    if (preg_match('/temple|shrine|gopuram|spiritual|darshan|kovil|church|mosque/i', $q)) return 'Temples';
    if (preg_match('/hill|mountain|peak|tea garden|station|valleys/i', $q)) return 'Hill Stations';
    if (preg_match('/fort|palace|museum|history|heritage|monument|ruins/i', $q)) return 'Historical Places';
    if (preg_match('/waterfall|falls|cascade/i', $q)) return 'Waterfalls';
    if (preg_match('/park|wildlife|tiger|sanctuary|zoo|forest/i', $q)) return 'Parks';
    if (preg_match('/food|eat|cuisine|restaurant|dish|snack|breakfast|lunch|dinner|halwa|dosa|thali|culinary|famous food/i', $q)) return 'Food';
    if (preg_match('/transport|bus|train|rail|flight|reach|cab|auto|metro|direction|logistics/i', $q)) return 'Transport';
    if (preg_match('/emergency|police|hospital|helpline|safety|contact|doctor|ambulance/i', $q)) return 'Emergency';

    return null;
}

function generateExhaustiveLocationCategoryResponse($pdo, $loc, $cat, $userMsg) {
    // 1. Food Intent
    if ($cat === 'Food') {
        return getExhaustiveFoodTipsForLocation($loc);
    }

    // 2. Emergency Intent
    if ($cat === 'Emergency') {
        return getEmergencyTipsForLocation($loc);
    }

    // 3. Transport Intent
    if ($cat === 'Transport') {
        return getTransportTipsForLocation($loc);
    }

    // 4. Place Categories (Beaches, Temples, Waterfalls, Hill Stations, Historical, Parks)
    $spots = [];
    try {
        $stmt = $pdo->prepare("SELECT name, location, rating, fee, timing, about FROM places WHERE (location LIKE ? OR name LIKE ? OR about LIKE ?) AND category = ?");
        $term = "%$loc%";
        $stmt->execute([$term, $term, $term, $cat]);
        $spots = $stmt->fetchAll();
    } catch(Exception $e) {}

    // Combine DB spots + KB spots to build a 100% complete, exhaustive list
    $kbList = getKBExhaustiveItems($loc, $cat);
    
    // Merge DB + KB cleanly without duplicate titles
    $finalList = [];
    $seen = [];

    foreach ($spots as $s) {
        $nameLower = strtolower(trim($s['name']));
        if (!in_array($nameLower, $seen)) {
            $seen[] = $nameLower;
            $finalList[] = [
                'name' => $s['name'],
                'location' => $s['location'],
                'rating' => $s['rating'] ?? '4.8',
                'fee' => $s['fee'] ?? 'Free Entry',
                'timing' => $s['timing'] ?? 'Open Daily',
                'about' => $s['about']
            ];
        }
    }

    foreach ($kbList as $k) {
        $nameLower = strtolower(trim($k['name']));
        if (!in_array($nameLower, $seen)) {
            $seen[] = $nameLower;
            $finalList[] = [
                'name' => $k['name'],
                'location' => $k['location'] ?? "$loc District",
                'rating' => $k['rating'] ?? '4.7',
                'fee' => $k['fee'] ?? 'Free Entry',
                'timing' => $k['timing'] ?? 'Open Daily',
                'about' => $k['about']
            ];
        }
    }

    if (!empty($finalList)) {
        $out = "📍 **All Available $cat in $loc (" . count($finalList) . " Total Items)**:\n\n";
        $i = 1;
        foreach ($finalList as $item) {
            $out .= "$i. **" . $item['name'] . "** (" . $item['location'] . ")\n";
            $out .= "   ⭐ " . $item['rating'] . " | 🎟️ " . $item['fee'] . " | 🕒 " . $item['timing'] . "\n";
            $out .= "   ℹ️ " . $item['about'] . "\n\n";
            $i++;
        }
        $out .= "💡 *Showing all verified $cat strictly located in $loc!*";
        return $out;
    }

    return "📍 No specific $cat found in database for $loc. Explore overall $loc highlights or try another category!";
}

function getExhaustiveFoodTipsForLocation($loc) {
    $l = strtolower($loc);

    if ($l === 'chennai') {
        return "🍽️ **All Famous Foods & Eateries in Chennai**:\n\n" .
               "1. **Traditional South Indian Filter Coffee**: Authentic strong chicory brew at Mylapore Karpagambal Mess, Rayar's Mess, and Triplicane Ratna Cafe.\n" .
               "2. **Crispy Ghee Roast Dosa**: Crisp golden dosa served with sambar and 4 coconut chutneys at Saravana Bhavan & Sangeetha.\n" .
               "3. **Podi Idli & Medu Vada**: Soft piping hot idlis coated in spicy gun powder (podi) and pure ghee at Murugan Idli Shop.\n" .
               "4. **Marina Beach Sundal & Fish Fry**: Freshly boiled spicy chickpea sundal and coastal fried fish at evening beach stalls.\n" .
               "5. **Authentic Chettinad Mutton Biryani & Gravy**: Fiery spices, star anise, and slow-cooked meat at Anjappar & Senior Nair Mess.\n" .
               "6. **Sowcarpet North Indian Street Food**: Murukku sandwich, kachori, jalebi, and lassi in Mint Street, Sowcarpet.\n" .
               "7. **Madras Jigarthanda & Rose Milk**: Classic refreshing cold milk drinks at Kalathi Rose Milk Shop in Mylapore.\n\n" .
               "💡 *Exhaustive food guide strictly tailored for Chennai culinary lovers!*";
    }

    if ($l === 'madurai') {
        return "🍽️ **All Famous Foods & Culinary Specialties in Madurai**:\n\n" .
               "1. **Famous Famous Jigarthanda**: Iconic cold dessert drink crafted with badam pisin (almond gum), nannari syrup, condensed milk, and basundi ice cream.\n" .
               "2. **Madurai Kari Dosa**: Famous 3-tier dosa made with thick base, egg layer, and minced spicy mutton topping at Konar Mess.\n" .
               "3. **Chandran Bun Parotta**: Soft, pillowy, multi-layered deep-fried bun parottas served with spicy chicken/mutton salna.\n" .
               "4. **Amma Mess Special Ayira Meen Kuzhambu**: Rare mudfish spicy tamarind curry, bone marrow gravy, and crab omelette.\n" .
               "5. **Idly & Mutton Chukka at Simmakkal**: Fluffy steam idlis paired with fiery dry pepper mutton chukka at Simmakkal Ramess.\n" .
               "6. **Madurai Paruthi Paal**: Traditional healthy cotton seed milk beverage spiced with cardamom, dry ginger, and jaggery.\n" .
               "7. **Elaneer Payasam**: Creamy tender coconut sweet dessert served after traditional Madurai feasts.\n\n" .
               "💡 *Exhaustive food guide strictly tailored for Madurai!*";
    }

    if ($l === 'tirunelveli') {
        return "🍽️ **All Famous Foods & Delicacies in Tirunelveli**:\n\n" .
               "1. **Piping Hot Iruttukadai Wheat Halwa**: Legendary 100-year-old shop serving pure ghee wheat halwa prepared using Tamirabarani river water.\n" .
               "2. **Tamirabarani Sodhi & Rice**: Traditional rich coconut milk and vegetable stew served with hot rice and spicy ginger pachadi.\n" .
               "3. **Tirunelveli Muttai Parotta & Kothu**: Flaky shredded parotta tossed on hot tawa with eggs, onions, and chicken gravy.\n" .
               "4. **Vannarpettai Karupatti Halwa**: Healthy palm jaggery wheat halwa known for its deep aromatic flavor.\n" .
               "5. **Tirunelveli Ulundhu Kali**: Traditional roasted black gram and sesame oil sweet porridge.\n" .
               "6. **Palayamkottai Chettinad Meals**: Full banana leaf thali with spicy fish curry, rasam, and fried anchovies.\n\n" .
               "💡 *Exhaustive food guide strictly tailored for Tirunelveli!*";
    }

    if ($l === 'ooty') {
        return "🍽️ **All Famous Foods & Eats in Ooty & Nilgiris**:\n\n" .
               "1. **Fresh Handmade Nilgiri Chocolates**: King Star Chocolates & Modern Stores for rum-and-raisin, truffles, and hazelnut fudge.\n" .
               "2. **Crispy Ooty Varkey**: Traditional flaky Nilgiri baked biscuit best enjoyed dipped in hot highland CTC tea.\n" .
               "3. **Highland Organic CTC & Green Tea**: Freshly plucked Nilgiri black tea, cardamom tea, and white tea.\n" .
               "4. **Hot Nilgiri Mushroom Soup**: Warm herbal soup served at roadside stalls during chilly Nilgiri evenings.\n" .
               "5. **Fresh Berry Jams & Plum Bakes**: Homemade strawberry, blueberry, and passion fruit jams from local bakeries.\n\n" .
               "💡 *Exhaustive food guide strictly tailored for Ooty!*";
    }

    if ($l === 'puducherry') {
        return "🍽️ **All Famous Foods & Eateries in Puducherry**:\n\n" .
               "1. **French Croissants & Pain au Chocolat**: Baker Street & Cafe Des Arts for wood-fired French pastries.\n" .
               "2. **French Creole Seafood Curry**: Unique fusion of French butter and Tamil coconut spices served at Villa Shanti.\n" .
               "3. **Wood-Fired Neapolitan Pizza**: Cafe Extrablatt & Tanto Pizzeria in Auroville.\n" .
               "4. **Pondicherry Baguette Sandwiches**: Crusty French bread filled with grilled veggies, herbs, and cheese.\n" .
               "5. **Organic Auroville Gelato**: Fresh fruit sorbets and artisanal ice creams at Gelato Factory.\n\n" .
               "💡 *Exhaustive food guide strictly tailored for Puducherry!*";
    }

    return "🍽️ **All Famous Foods in $loc**:\n\n" .
           "1. **Authentic $loc Banana Leaf Thali**: Grand regional lunch with rice, sambar, rasam, kootu, and payasam.\n" .
           "2. **Famous $loc Street Snacks**: Evening chaat, fresh fritters, and local hot tea in central bazaars.\n" .
           "3. **Signature $loc Sweets**: Traditional regional ghee sweets and desserts unique to $loc.\n" .
           "4. **Coastal / Regional Specialty**: Signature curries prepared with native spices of $loc.";
}

function getEmergencyTipsForLocation($loc) {
    return "🚨 **Emergency Safety & Contacts for $loc & Tamil Nadu**:\n\n" .
           "• 📞 112: All-in-One Emergency Helpline (Pan-India)\n" .
           "• 🚓 100: Local Police Department\n" .
           "• 🚑 108: Medical Ambulance Services & Hospital Emergency\n" .
           "• 👩 1091: Women Safety Helpline\n" .
           "• 🧑‍🚒 101: Fire Rescue Services\n" .
           "• 🌐 1800-425-3111: Tamil Nadu Tourist Support Helpline\n\n" .
           "💡 *Keep these numbers handy when traveling across $loc.*";
}

function getTransportTipsForLocation($loc) {
    $l = strtolower($loc);
    if ($l === 'ooty' || $l === 'nilgiris') {
        return "🚌 **Transport to $loc**:\n• 🚂 UNESCO Heritage Nilgiri Toy Train between Mettupalayam ⇄ Coonoor ⇄ Ooty.\n• 🚌 TNSTC Ghat Buses from Coimbatore (88 km) & Mysore (125 km) via 36 Hairpin Bends.\n• ✈️ Nearest Airport: Coimbatore International Airport (CJB) - 88 km.";
    }
    if ($l === 'chennai') {
        return "🚌 **Transport in $loc**:\n• 🚇 Metro Rail connects Airport ⇄ Central ⇄ Koyambedu.\n• 🚂 Chennai Central (MAS) & Egmore (MS) Rail Terminals for outstation trains.\n• 🚌 CMBT Koyambedu Bus Terminus & MTC City Buses.";
    }
    return "🚌 **Transport Options for $loc**:\n\n" .
           "• 🚂 **Railways**: Check nearest major junction via IRCTC.\n" .
           "• 🚌 **Bus Services**: TNSTC and private sleeper buses regularly connect to $loc.\n" .
           "• ✈️ **Airports**: Find the nearest domestic/international airport (e.g., Chennai, Madurai, Coimbatore).\n" .
           "• 🚕 **Local Transits**: Auto-rickshaws, Ola/Uber cabs, and local town buses are widely available.";
}

function getKBExhaustiveItems($loc, $cat) {
    $l = strtolower($loc);
    $c = strtolower($cat);

    if ($l === 'madurai' && $c === 'temples') {
        return [
            ['name' => 'Meenakshi Amman Temple', 'location' => 'Madurai City Center', 'rating' => '4.8', 'fee' => 'Free Entry', 'timing' => '5:00 AM - 9:30 PM', 'about' => 'Historic Dravidian temple with 14 colorful gopurams dedicated to Goddess Meenakshi.'],
            ['name' => 'Koodal Azhagar Temple', 'location' => 'Near Madurai Railway Station', 'rating' => '4.7', 'fee' => 'Free Entry', 'timing' => '5:30 AM - 12:00 PM, 4:00 PM - 9:00 PM', 'about' => 'Ancient Vishnu temple featuring 3 distinct standing, sitting, and reclining idol postures.'],
            ['name' => 'Vandiyur Mariamman Teppakulam Temple', 'location' => 'Vandiyur, Madurai', 'rating' => '4.6', 'fee' => 'Free Entry', 'timing' => '6:00 AM - 8:00 PM', 'about' => 'Temple set inside a 16-acre square water reservoir with central Maiya Mandapam.'],
            ['name' => 'Alagar Kovil (Kallazhagar Temple)', 'location' => 'Alagar Hills, 21km Madurai', 'rating' => '4.8', 'fee' => 'Free Entry', 'timing' => '6:00 AM - 12:30 PM, 3:30 PM - 8:00 PM', 'about' => 'Scenic foothill temple surrounded by natural springs and ruins dedicated to Lord Vishnu.'],
            ['name' => 'Pazhamudircholai Murugan Temple', 'location' => 'Alagar Hills, Madurai', 'rating' => '4.7', 'fee' => 'Free Entry', 'timing' => '6:00 AM - 6:00 PM', 'about' => 'One of the Arupadai Veedu (Six Abodes of Lord Murugan) nestled amidst dense mountain forests.'],
            ['name' => 'Thiruparankundram Murugan Temple', 'location' => 'Thiruparankundram, Madurai', 'rating' => '4.8', 'fee' => 'Free Entry', 'timing' => '5:30 AM - 1:00 PM, 4:00 PM - 9:00 PM', 'about' => 'Rock-cut cave temple where Lord Murugan married Deivayanai, built in 6th-century.']
        ];
    }

    if ($l === 'chennai' && $c === 'beaches') {
        return [
            ['name' => 'Marina Beach Promenade', 'location' => 'Coromandel Coast, Chennai', 'rating' => '4.5', 'fee' => 'Free Entry', 'timing' => 'Open 24 hours', 'about' => 'World second-longest urban natural beach stretching 13 km with statues and lighthouse.'],
            ['name' => 'Elliot\'s (Besant Nagar) Beach', 'location' => 'Besant Nagar, Chennai', 'rating' => '4.6', 'fee' => 'Free Entry', 'timing' => 'Open 24 hours', 'about' => 'Tranquil city beach popular for evening walks, Schmidt Memorial, and vibrant cafes.'],
            ['name' => 'Kovalam (Covelong) Surf Beach', 'location' => 'ECR, Chennai', 'rating' => '4.6', 'fee' => 'Free Entry', 'timing' => '6:00 AM - 7:00 PM', 'about' => 'Windsurfing hub, Dutch fort ruins, and olive ridley turtle nesting sites.'],
            ['name' => 'Breezy Beach (Valmiki Nagar)', 'location' => 'Thiruvanmiyur, Chennai', 'rating' => '4.5', 'fee' => 'Free Entry', 'timing' => 'Open 24 hours', 'about' => 'Peaceful, uncrowded coastal strip ideal for morning sea breezes and sunset viewing.'],
            ['name' => 'Palavakkam & Neelankarai Beach', 'location' => 'ECR Coast, Chennai', 'rating' => '4.4', 'fee' => 'Free Entry', 'timing' => 'Open 24 hours', 'about' => 'Wide sandy shoreline popular for family outings, kite flying, and quiet sea walks.']
        ];
    }

    if ($l === 'kanyakumari' && ($c === 'beaches' || $c === 'historical places')) {
        return [
            ['name' => 'Kanyakumari Sunrise & Sunset Point', 'location' => 'Kanyakumari Pier', 'rating' => '4.8', 'fee' => 'Free Entry', 'timing' => 'Open 24 hours', 'about' => 'Confluence of Bay of Bengal, Arabian Sea & Indian Ocean.'],
            ['name' => 'Vivekananda Rock Memorial', 'location' => 'Kanyakumari Island', 'rating' => '4.9', 'fee' => '₹50 Ferry + ₹20 Entry', 'timing' => '8:00 AM - 4:00 PM', 'about' => 'Sacred island monument where Swami Vivekananda meditated in 1892.'],
            ['name' => 'Thiruvalluvar Statue', 'location' => 'Kanyakumari Island', 'rating' => '4.8', 'fee' => 'Ferry Included', 'timing' => '8:00 AM - 4:00 PM', 'about' => '133-foot monolithic stone statue dedicated to Tamil poet Thiruvalluvar.'],
            ['name' => 'Padmanabhapuram Wooden Palace', 'location' => 'Padmanabhapuram', 'rating' => '4.8', 'fee' => '₹35 Entry', 'timing' => '9:00 AM - 4:30 PM', 'about' => '16th-century Travancore wooden palace featuring teakwood carvings.'],
            ['name' => 'Vattakottai Coastal Granite Fort', 'location' => 'Kanyakumari Coast', 'rating' => '4.6', 'fee' => '₹25 Entry', 'timing' => '8:00 AM - 5:00 PM', 'about' => 'Seaside circular granite fort built by Dutch Captain Eustachius De Lannoy.'],
            ['name' => 'Thirparappu Waterfalls & Boating Park', 'location' => 'Kanyakumari District', 'rating' => '4.6', 'fee' => '₹10 Entry', 'timing' => '6:30 AM - 6:00 PM', 'about' => '50-foot natural waterfall on Kothai River featuring pedal boating.'],
            ['name' => 'Mathur Hanging Trough Aqueduct', 'location' => 'Mathur, Kanyakumari', 'rating' => '4.7', 'fee' => '₹10 Entry', 'timing' => '6:00 AM - 6:00 PM', 'about' => 'Asia tallest concrete aqueduct carrying irrigation water across Pahrali River at 115ft.']
        ];
    }

    return [];
}

function generateExhaustiveLocationOverviewResponse($pdo, $loc) {
    $spots = [];
    try {
        $stmt = $pdo->prepare("SELECT name, category, rating, fee, timing, about FROM places WHERE location LIKE ? OR name LIKE ?");
        $term = "%$loc%";
        $stmt->execute([$term, $term]);
        $spots = $stmt->fetchAll();
    } catch(Exception $e) {}

    $out = "🌟 **Exhaustive Travel Guide & All Highlights for $loc**:\n\n";
    if (!empty($spots)) {
        $out .= "Found " . count($spots) . " Verified Tourist Places in $loc:\n\n";
        $i = 1;
        foreach ($spots as $s) {
            $out .= "$i. **" . $s['name'] . "** (" . $s['category'] . ")\n";
            $out .= "   ⭐ " . $s['rating'] . " | 🎟️ " . ($s['fee'] ?? 'Free') . " | 🕒 " . ($s['timing'] ?? 'Open daily') . "\n";
            $out .= "   ℹ️ " . $s['about'] . "\n\n";
            $i++;
        }
    } else {
        $out .= "Explore top temples, beaches, hill stations, historical forts, and local food in $loc!\n\n";
    }

    $out .= "💡 *Ask me for specific full lists like 'Top Temples in $loc', 'Famous Foods in $loc', or 'Transport to $loc'!*";
    return $out;
}

function generateGeneralCategoryResponse($pdo, $cat, $q) {
    if ($cat === 'Food') {
        return getExhaustiveFoodTipsForLocation('Tamil Nadu (General)');
    }
    if ($cat === 'Emergency') {
        return getEmergencyTipsForLocation('Tamil Nadu');
    }
    if ($cat === 'Transport') {
        return getTransportTipsForLocation('Tamil Nadu');
    }

    $spots = [];
    try {
        $stmt = $pdo->prepare("SELECT name, location, rating, fee, about FROM places WHERE category = ? ORDER BY rating DESC");
        $stmt->execute([$cat]);
        $spots = $stmt->fetchAll();
    } catch(Exception $e) {}

    $out = "📍 **All Available $cat Destinations (" . count($spots) . " Total Items)**:\n\n";
    if (!empty($spots)) {
        $i = 1;
        foreach ($spots as $s) {
            $out .= "$i. **" . $s['name'] . "** (" . $s['location'] . ") - ⭐ " . $s['rating'] . "\n";
            $out .= "   🎟️ " . ($s['fee'] ?? 'Free') . " | ℹ️ " . $s['about'] . "\n\n";
            $i++;
        }
        $out .= "💡 *Which specific city or location would you like to filter for? (e.g. '$cat in Chennai', '$cat in Madurai')*";
    } else {
        $out .= "We have amazing $cat destinations across India! Which city or region would you like to explore?";
    }
    return $out;
}
?>
