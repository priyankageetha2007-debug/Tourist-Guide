<?php
// backend/db.php - MySQL Database Connection & Auto-Seeder for tourist_db

$host = 'localhost';
$user = 'root';
$dbname = 'tourist_db';
$passwordsToTry = ['Murali@21', ''];

$pdo = null;
$connected = false;

foreach ($passwordsToTry as $pass) {
    try {
        $pdo = new PDO("mysql:host=$host", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
        $connected = true;
        break;
    } catch (PDOException $e) {
        continue;
    }
}

if (!$connected || !$pdo) {
    if (defined('IS_API')) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Database connection failed for user root.']);
        exit;
    } else {
        die('Database connection error: Access denied for MySQL root.');
    }
}

try {
    // Create database if missing
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$dbname` ");

    // Create users table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `users` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `fullname` VARCHAR(100) NOT NULL,
        `email` VARCHAR(100) NOT NULL UNIQUE,
        `phone` VARCHAR(20) NOT NULL,
        `password` VARCHAR(255) NOT NULL,
        `profession` VARCHAR(100) DEFAULT 'Traveler',
        `language` VARCHAR(20) DEFAULT 'English',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Ensure profession, language & role columns exist on existing users table
    try { $pdo->exec("ALTER TABLE `users` ADD COLUMN `profession` VARCHAR(100) DEFAULT 'Traveler'"); } catch(Exception $e){}
    try { $pdo->exec("ALTER TABLE `users` ADD COLUMN `language` VARCHAR(20) DEFAULT 'English'"); } catch(Exception $e){}
    try { $pdo->exec("ALTER TABLE `users` ADD COLUMN `role` VARCHAR(20) DEFAULT 'user'"); } catch(Exception $e){}

    // Seed default admin account if not exists
    $adminPassword = password_hash('Admin@123', PASSWORD_BCRYPT);
    $pdo->exec("INSERT INTO `users` (`fullname`, `email`, `phone`, `password`, `profession`, `language`, `role`)
        VALUES ('System Admin', 'admin@touristguide.com', '9999999999', '$adminPassword', 'Administrator', 'English', 'admin')
        ON DUPLICATE KEY UPDATE `role` = 'admin'");

    // Create places table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `places` (
        `id` VARCHAR(50) PRIMARY KEY,
        `name` VARCHAR(150) NOT NULL,
        `location` VARCHAR(150) NOT NULL,
        `category` VARCHAR(50) NOT NULL,
        `rating` FLOAT DEFAULT 4.5,
        `reviews` INT DEFAULT 10,
        `timing` VARCHAR(100),
        `fee` VARCHAR(50),
        `best` VARCHAR(50),
        `about` TEXT,
        `img` VARCHAR(255),
        `nearby` TEXT,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Create reviews table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `reviews` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `place_id` VARCHAR(50) NOT NULL,
        `user_name` VARCHAR(100) NOT NULL,
        `rating` INT NOT NULL,
        `comment` TEXT NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`place_id`) REFERENCES `places`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Create favorites table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `favorites` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `user_id` INT NOT NULL,
        `place_id` VARCHAR(50) NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
        FOREIGN KEY (`place_id`) REFERENCES `places`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Create trips table for trip planner
    $pdo->exec("CREATE TABLE IF NOT EXISTS `trips` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `user_id` INT DEFAULT 0,
        `city` VARCHAR(100) NOT NULL,
        `days` INT NOT NULL,
        `budget` VARCHAR(50) NOT NULL,
        `travel_type` VARCHAR(50) NOT NULL,
        `itinerary_json` LONGTEXT NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Seed/Update places with rich regional attraction dataset
    $seedPlaces = [
        // --- KANYAKUMARI ---
        ["kanyakumari-sunrise", "Kanyakumari Sunrise & Sunset Confluence Point", "Kanyakumari, Tamil Nadu", "Beaches", 4.8, 14200, "Open 24 hours", "Free", "Oct - Mar", "Tricontinental ocean confluence of Bay of Bengal, Arabian Sea & Indian Ocean, featuring majestic sunrise and sunset views.", "https://images.unsplash.com/photo-1544644181-1484b3fdfc62?w=800&q=80", "[\"Vivekananda Rock Memorial\", \"Thiruvalluvar Statue\", \"Sunset View Point\"]"],
        ["vivekananda-rock", "Vivekananda Rock Memorial & Ferry Pier", "Kanyakumari, Tamil Nadu", "Historical Places", 4.9, 18500, "8:00 AM - 4:00 PM", "₹50 Ferry + ₹20 Entry", "Oct - Mar", "Sacred island monument built in 1970 on a rock island where Swami Vivekananda meditated in 1892 before his Chicago address.", "https://images.unsplash.com/photo-1627894006066-b45053214d64?w=800&q=80", "[\"Thiruvalluvar Statue\", \"Kanyakumari Pier\", \"Bhagavathy Amman Temple\"]"],
        ["thiruvalluvar-statue", "Thiruvalluvar Statue (133-ft Stone Monument)", "Kanyakumari, Tamil Nadu", "Historical Places", 4.8, 13400, "8:00 AM - 4:00 PM", "Ferry Included", "Oct - Mar", "133-foot tall monolithic stone statue dedicated to legendary Tamil poet Thiruvalluvar, representing 133 chapters of Tirukkural.", "https://images.unsplash.com/photo-1609946782701-d820b784918e?w=800&q=80", "[\"Vivekananda Rock\", \"Kanyakumari Beach\", \"Gandhi Memorial\"]"],
        ["suchindram", "Suchindram Thanumalayan Temple", "Suchindram, Kanyakumari, TN", "Temples", 4.7, 9800, "4:30 AM - 8:30 PM", "Free", "Nov - Mar", "Renowned for its unique trinity deity (Brahma, Vishnu, Shiva), 18-foot Hanuman statue, and four monolithic musical pillars.", "https://images.unsplash.com/photo-1627894006066-b45053214d64?w=800&q=80", "[\"Padmanabhapuram Palace\", \"Kanyakumari Pier\", \"Nagercoil\"]"],
        ["padmanabhapuram", "Padmanabhapuram Wooden Palace", "Kanyakumari District, TN", "Historical Places", 4.8, 11200, "9:00 AM - 4:30 PM", "₹35", "Oct - Mar", "Magnificent 16th-century Travancore wooden palace featuring traditional Kerala teakwood architecture, murals, and royal courtyards.", "https://images.unsplash.com/photo-1564507592333-c60657eea523?w=800&q=80", "[\"Thirparappu Waterfalls\", \"Suchindram Temple\", \"Mathur Aqueduct\"]"],
        ["vattakottai-fort", "Vattakottai Coastal Granite Fort", "Kanyakumari, Tamil Nadu", "Historical Places", 4.6, 7500, "8:00 AM - 5:00 PM", "₹25", "Nov - Mar", "18th-century seaside circular granite fort built by Dutch Captain Eustachius De Lannoy, overlooking coconut groves and black sand beach.", "https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800&q=80", "[\"Kanyakumari Beach\", \"Sunset View Point\", \"Suchindram\"]"],
        ["thirparappu-falls", "Thirparappu Waterfalls & Boating Park", "Kanyakumari District, TN", "Waterfalls", 4.6, 8900, "6:30 AM - 6:00 PM", "₹10", "Jul - Jan", "50-foot natural waterfall on Kothai River featuring a man-made swimming pool, children's park, pedal boating, and Mahadevar temple.", "https://images.unsplash.com/photo-1490750967868-88aa4486c946?w=800&q=80", "[\"Mathur Aqueduct\", \"Padmanabhapuram Palace\", \"Pechiparai Dam\"]"],
        ["mathur-aqueduct", "Mathur Hanging Trough Aqueduct", "Kanyakumari District, TN", "Historical Places", 4.7, 6800, "6:00 AM - 6:00 PM", "₹10", "Oct - Mar", "Asia's tallest and longest concrete aqueduct structure, carrying irrigation water across Pahrali River at 115-foot height.", "https://images.unsplash.com/photo-1432405972618-c60b0225b8f9?w=800&q=80", "[\"Thirparappu Falls\", \"Padmanabhapuram Palace\", \"Thiruvattar Temple\"]"],
        ["gandhi-memorial-kk", "Gandhi Memorial Mandapam", "Kanyakumari, Tamil Nadu", "Historical Places", 4.5, 6200, "7:00 AM - 7:00 PM", "Free", "All Year", "Pink central tower designed so sun rays hit the exact spot where Mahatma Gandhi's ashes were kept for public view on Oct 2nd.", "https://images.unsplash.com/photo-1582510003544-4d00b7f74220?w=800&q=80", "[\"Kanyakumari Beach\", \"Tsunami Memorial\", \"Our Lady of Ransom Church\"]"],

        // --- TIRUNELVELI ---
        ["nellaiappar", "Swami Nellaiappar & Kanthimathi Amman Temple", "Tirunelveli, Tamil Nadu", "Temples", 4.8, 15400, "5:30 AM - 9:00 PM", "Free", "Oct - Mar", "7th-century Dravidian Shiva temple complex featuring 1,000-pillar hall, musical pillars, intricate stone carvings, and giant wooden chariot.", "https://images.unsplash.com/photo-1584551246679-0daf3d275d0f?w=800&q=80", "[\"Iruttukadai Halwa Street\", \"Tamirabarani Ghats\", \"Krishnapuram Temple\"]"],
        ["manimuthar-falls", "Manimuthar Waterfalls & Dam Eco-Park", "Tirunelveli District, TN", "Waterfalls", 4.7, 8200, "8:00 AM - 4:00 PM", "₹30", "Jun - Feb", "Cascading herbal waterfall situated at the foothills of Western Ghats inside KMTR, featuring natural mountain pools and deer park.", "https://images.unsplash.com/photo-1490750967868-88aa4486c946?w=800&q=80", "[\"Agasthiyar Falls\", \"KMTR Tiger Reserve\", \"Manjolai Tea Estate\"]"],
        ["agasthiyar-falls", "Agasthiyar Waterfalls & Papanasam Temple", "Papanasam, Tirunelveli, TN", "Waterfalls", 4.7, 9100, "6:00 AM - 6:00 PM", "₹15", "All Year", "Sacred 100-foot waterfall on Tamirabarani River where Sage Agastya witnessed Lord Shiva's divine wedding, famous for herbal bath.", "https://images.unsplash.com/photo-1432405972618-c60b0225b8f9?w=800&q=80", "[\"Papanasam Dam\", \"Manimuthar Falls\", \"Nellaiappar Temple\"]"],
        ["kmtr-reserve", "Kalakkad Mundanthurai Tiger Reserve (KMTR)", "Tirunelveli, Tamil Nadu", "Parks", 4.8, 6400, "6:00 AM - 5:00 PM", "Safari ₹350", "Oct - Mar", "Biodiverse sanctuary in Southern Western Ghats home to tigers, lion-tailed macaques, elephants, and endemic orchid species.", "https://images.unsplash.com/photo-1534188753412-3e26d0d618d6?w=800&q=80", "[\"Manimuthar Dam\", \"Agasthiyar Falls\", \"Kani Tribe Settlements\"]"],
        ["iruttukadai-halwa", "Historic Iruttukadai Wheat Halwa Tasting Street", "Tirunelveli, Tamil Nadu", "Food & Bazaars", 4.9, 21000, "5:00 PM - 9:30 PM", "₹50 - ₹200", "All Year", "World-famous iconic 100-year-old shop serving piping hot, authentic ghee-laden Tirunelveli wheat halwa made using Tamirabarani water.", "https://images.unsplash.com/photo-1514222709107-a180c68d72b4?w=800&q=80", "[\"Nellaiappar Temple\", \"Palayamkottai Market\", \"District Science Centre\"]"],
        ["krishnapuram-temple", "Krishnapuram Venkatachalapathy Temple", "Tirunelveli, Tamil Nadu", "Temples", 4.7, 5800, "6:00 AM - 8:00 PM", "Free", "All Year", "Famous for life-sized monolithic granite sculptures displaying unmatched carving details of warriors, maidens, and mythological scenes.", "https://images.unsplash.com/photo-1600100397608-f010e423b971?w=800&q=80", "[\"Nellaiappar Temple\", \"Palayamkottai\", \"Tirunelveli Town\"]"],
        ["district-science-center", "Tirunelveli District Science Centre & Park", "Palayamkottai, Tirunelveli, TN", "Parks", 4.5, 4900, "10:30 AM - 6:30 PM", "₹25", "All Year", "Interactive science museum, digital 3D planetarium, dinosaur park, and riverside fun mirrors located on Tamirabarani bank.", "https://images.unsplash.com/photo-1593693397690-362cb9666fc2?w=800&q=80", "[\"Tamirabarani River Walk\", \"Palayamkottai Cathedral\", \"Nellaiappar Temple\"]"],
        ["manjolai-estate", "Manjolai Hill Station & Tea Plantation", "Tirunelveli District, TN", "Hill Stations", 4.6, 5100, "7:00 AM - 4:00 PM", "Free / Permitted", "Oct - Mar", "Serene mist-covered hill station inside KMTR elevated at 1,162 meters featuring sprawling organic tea gardens and Kodayar Dam view.", "https://images.unsplash.com/photo-1601050690597-df0568f70950?w=800&q=80", "[\"Manimuthar Dam\", \"Upper Kodayar\", \"Naterikal Viewpoint\"]"],

        // --- MADURAI ---
        ["meenakshi", "Meenakshi Amman Temple", "Madurai, Tamil Nadu", "Temples", 4.8, 12500, "5:00 AM - 9:30 PM", "Free", "Oct - Mar", "Historic Hindu temple dedicated to Goddess Meenakshi and Lord Sundareswarar, renowned for its 14 towering colorful gopurams.", "https://images.unsplash.com/photo-1582510003544-4d00b7f74220?w=800&q=80", "[\"Thirumalai Nayakkar Palace\", \"Gandhi Museum\", \"Mariamman Teppakulam\"]"],
        ["thirumalai-palace", "Thirumalai Nayakkar Palace", "Madurai, Tamil Nadu", "Historical Places", 4.6, 6800, "9:00 AM - 5:00 PM", "₹10", "All Year", "17th-century Indo-Saracenic royal palace constructed by King Thirumalai Nayak, featuring giant white pillars and light-and-sound show.", "https://images.unsplash.com/photo-1564507592333-c60657eea523?w=800&q=80", "[\"Meenakshi Temple\", \"Gandhi Memorial Museum\", \"Koodal Azhagar Temple\"]"],
        ["gandhi-museum-madurai", "Gandhi Memorial Museum Madurai", "Madurai, Tamil Nadu", "Historical Places", 4.6, 7200, "10:00 AM - 5:45 PM", "Free", "All Year", "One of the five Gandhi Sanghralayas in India housed in the historic Tamukkam Palace, preserving Gandhi blood-stained garment.", "https://images.unsplash.com/photo-1582510003544-4d00b7f74220?w=800&q=80", "[\"Meenakshi Temple\", \"Mariamman Teppakulam\", \"Thirumalai Palace\"]"],
        ["teppakulam", "Vandiyur Mariamman Teppakulam", "Madurai, Tamil Nadu", "Temples", 4.5, 6100, "Open 24 hours", "Free", "Jan - Feb", "Huge square water reservoir covering 16 acres with a grand Maiya Mandapam pavilion in the center, famous for float festival.", "https://images.unsplash.com/photo-1621831985871-7422f019d10f?w=800&q=80", "[\"Meenakshi Temple\", \"Thirumalai Nayakkar Palace\", \"Gandhi Museum\"]"],

        // --- OOTY / NILGIRIS ---
        ["ooty-lake", "Ooty Lake & Nilgiri Hills", "Ooty, Tamil Nadu", "Hill Stations", 4.5, 6100, "9:00 AM - 6:00 PM", "₹15", "Apr - Jun", "Serene artificial lake built in 1824 surrounded by eucalyptus trees, popular for boating, horse riding, and toy train rides.", "https://images.unsplash.com/photo-1601050690597-df0568f70950?w=800&q=80", "[\"Government Botanical Garden\", \"Doddabetta Peak\", \"Rose Garden\"]"],
        ["botanical-garden-ooty", "Government Botanical Garden Ooty", "Ooty, Tamil Nadu", "Parks", 4.7, 14500, "7:00 AM - 6:30 PM", "₹40", "Apr - Jun", "55-acre terraced botanical garden established in 1848, featuring 20-million-year-old fossilized tree trunk and annual flower show.", "https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=800&q=80", "[\"Doddabetta Peak\", \"Rose Garden\", \"Ooty Lake\"]"],
        ["doddabetta", "Doddabetta Peak & Telescope House", "Ooty, Tamil Nadu", "Hill Stations", 4.6, 12800, "9:00 AM - 6:30 PM", "₹10", "All Year", "Highest mountain peak in the Nilgiri Hills at 2,637m altitude, offering sweeping views of Bandipur reserve and misty valleys.", "https://images.unsplash.com/photo-1586375300773-8384e3e4916f?w=800&q=80", "[\"Botanical Garden\", \"Tea Museum\", \"Rose Garden\"]"],
        ["pykara-lake", "Pykara Lake & Waterfalls", "Ooty, Tamil Nadu", "Waterfalls", 4.7, 9800, "8:30 AM - 5:00 PM", "Boating ₹250", "All Year", "Pristine Toda sacred river lake and cascading waterfalls surrounded by shola forests and speed boating experiences.", "https://images.unsplash.com/photo-1490750967868-88aa4486c946?w=800&q=80", "[\"Shooting Point\", \"Wenlock Downs\", \"Mudumalai Sanctuary\"]"],

        // --- CHENNAI ---
        ["marina-beach", "Marina Beach Promenade", "Chennai, Tamil Nadu", "Beaches", 4.5, 18500, "Open 24 hours", "Free", "Nov - Feb", "World's second-longest natural urban beach stretching 13 km along the Coromandel Coast, lined with statues, food stalls, and lighthouse.", "https://images.unsplash.com/photo-1506929562872-bb421503ef21?w=800&q=80", "[\"Chennai Lighthouse\", \"MGR Memorial\", \"San Thome Basilica\"]"],
        ["kapaleeshwarar", "Kapaleeshwarar Temple", "Mylapore, Chennai, TN", "Temples", 4.7, 7200, "5:30 AM - 10:00 PM", "Free", "Oct - Mar", "7th-century Dravidian temple dedicated to Lord Shiva, located in historic Mylapore featuring a vibrant 120-foot gopuram.", "https://images.unsplash.com/photo-1584551246679-0daf3d275d0f?w=800&q=80", "[\"San Thome Cathedral\", \"Marina Beach\", \"Luz Church\"]"],
        ["san-thome", "San Thome Basilica Cathedral", "Mylapore, Chennai, TN", "Historical Places", 4.7, 9100, "6:00 AM - 9:00 PM", "Free", "All Year", "Neo-Gothic Roman Catholic minor basilica built over the tomb of Saint Thomas, one of the 12 apostles of Jesus Christ.", "https://images.unsplash.com/photo-1510414842594-a61c69b5ae57?w=800&q=80", "[\"Marina Beach\", \"Kapaleeshwarar Temple\", \"Elliot's Beach\"]"],
        ["elliots-beach", "Elliot's (Besant Nagar) Beach", "Besant Nagar, Chennai, TN", "Beaches", 4.6, 8900, "Open 24 hours", "Free", "All Year", "Clean, tranquil city beach popular for evening walks, featuring Schmidt Memorial, Velankanni Church, and vibrant modern cafes.", "https://images.unsplash.com/photo-1510414842594-a61c69b5ae57?w=800&q=80", "[\"Karl Schmidt Memorial\", \"Ashtalakshmi Temple\", \"Annai Velankanni Church\"]"],

        // --- COURTALLAM / TENKASI ---
        ["courtallam", "Courtallam (Kuttalam) Main Falls", "Tenkasi, Tamil Nadu", "Waterfalls", 4.7, 8500, "Open 24 hours", "Free", "Jun - Sep", "'Spa of South India' nestled in Western Ghats, celebrated for herbal medicinal water cascades across Main, Five, and Old Falls.", "https://images.unsplash.com/photo-1490750967868-88aa4486c946?w=800&q=80", "[\"Five Falls\", \"Old Courtallam Falls\", \"Kutralanathar Temple\"]"],
        ["five-falls-courtallam", "Five Falls (Aintharuvi)", "Tenkasi, Tamil Nadu", "Waterfalls", 4.8, 9200, "6:00 AM - 6:00 PM", "Free", "Jun - Oct", "Famous waterfall splitting into five distinct streams reminiscent of the five heads of a sacred serpent.", "https://images.unsplash.com/photo-1432405972618-c60b0225b8f9?w=800&q=80", "[\"Main Falls\", \"Eco Park\", \"Kasiviswanathar Temple Tenkasi\"]"]
    ];

    // Upsert seed places into database
    $stmtInsert = $pdo->prepare("INSERT INTO places (id, name, location, category, rating, reviews, timing, fee, best, about, img, nearby) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE name=VALUES(name), location=VALUES(location), category=VALUES(category), about=VALUES(about), fee=VALUES(fee), timing=VALUES(timing)");
    foreach ($seedPlaces as $p) {
        try {
            $stmtInsert->execute($p);
        } catch (Exception $e) {}
    }

} catch (PDOException $e) {
    if (defined('IS_API')) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Database operation error: ' . $e->getMessage()]);
        exit;
    } else {
        die('Database error: ' . $e->getMessage());
    }
}
?>
