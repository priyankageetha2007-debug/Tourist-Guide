<?php
// backend/api/translate.php - Live Custom Text Translation Endpoint
error_reporting(0);
ini_set('display_errors', 0);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');
ob_clean(); // Ensure no output before JSON

$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);
if (!$data) $data = $_POST;

$text = trim($data['text'] ?? '');
$fromLang = trim($data['from'] ?? 'English');
$toLang = trim($data['to'] ?? 'Tamil');

if (empty($text)) {
    echo json_encode(['success' => false, 'message' => 'Please enter text to translate.']);
    exit;
}

$langCodes = [
    'english' => 'en',
    'tamil' => 'ta',
    'hindi' => 'hi',
    'spanish' => 'es',
    'french' => 'fr',
    'japanese' => 'ja'
];

$sourceCode = $langCodes[strtolower($fromLang)] ?? 'en';
$targetCode = $langCodes[strtolower($toLang)] ?? 'ta';

$offlineDict = [
    'where is the nearest bus stand?' => ['ta' => 'அருகிலுள்ள பேருந்து நிலையம் எங்கே?', 'hi' => 'निकटतम बस स्टैंड कहाँ है?', 'es' => '¿Dónde está la parada de autobús más cercana?', 'fr' => "Où est l'arrêt de bus le plus proche ?", 'ja' => '最寄りのバス停は कहां है？'],
    'how much does this cost?' => ['ta' => 'இதன் விலை எவ்வளவு?', 'hi' => 'इसकी कीमत क्या है?', 'es' => '¿Cuánto cuesta esto?', 'fr' => 'Combien ça coûte ?', 'ja' => 'これはいくらですか？'],
    'can you help me?' => ['ta' => 'நீங்கள் எனக்கு உதவ முடியுமா?', 'hi' => 'क्या आप मेरी मदद कर सकते हैं?', 'es' => '¿Puedes ayudarme?', 'fr' => "Pouvez-vous m'aider ?", 'ja' => '手伝ってもらえますか？'],
    'thank you very much' => ['ta' => 'மிக்க நன்றி', 'hi' => 'बहुत बहुत धन्यवाद', 'es' => 'Muchas gracias', 'fr' => 'Merci beaucoup', 'ja' => 'どうもありがとうございます'],
    'where is the hospital?' => ['ta' => 'மருத்துவமனை எங்கே?', 'hi' => 'अस्पताल कहाँ है?', 'es' => '¿Dónde está el hospital?', 'fr' => "Où est l'hôpital ?", 'ja' => '病院はどこですか？'],
    'hello' => ['ta' => 'வணக்கம்', 'hi' => 'नमस्ते', 'es' => 'Hola', 'fr' => 'Bonjour', 'ja' => 'こんにちは'],
    'good morning' => ['ta' => 'காலை வணக்கம்', 'hi' => 'सुप्रभात', 'es' => 'Buenos días', 'fr' => 'Bonjour', 'ja' => 'おはようございます'],
    'welcome' => ['ta' => 'நல்வரவு', 'hi' => 'स्वागत है', 'es' => 'Bienvenido', 'fr' => 'Bienvenue', 'ja' => 'ようこそ']
];

$lowerText = strtolower($text);

if (isset($offlineDict[$lowerText][$targetCode])) {
    echo json_encode([
        'success' => true,
        'translation' => $offlineDict[$lowerText][$targetCode],
        'source' => 'dictionary'
    ]);
    exit;
}

try {
    $apiUrl = "https://api.mymemory.translated.net/get?q=" . urlencode($text) . "&langpair=" . urlencode($sourceCode . "|" . $targetCode);
    
    $opts = [
        "http" => [
            "method" => "GET",
            "timeout" => 4,
            "header" => "User-Agent: TouristAppTranslator/1.0\r\n"
        ]
    ];
    $context = stream_context_create($opts);
    $response = @file_get_contents($apiUrl, false, $context);

    if ($response) {
        $json = json_decode($response, true);
        if (isset($json['responseData']['translatedText']) && !empty($json['responseData']['translatedText'])) {
            $translatedText = html_entity_decode($json['responseData']['translatedText'], ENT_QUOTES, 'UTF-8');

            echo json_encode([
                'success' => true,
                'translation' => $translatedText,
                'source' => 'live_api'
            ]);
            exit;
        }
    }
} catch (Exception $e) {}

// Fallback to Google Translate (Free unofficial endpoint)
try {
    $googleUrl = "https://translate.googleapis.com/translate_a/single?client=gtx&sl=" . urlencode($sourceCode) . "&tl=" . urlencode($targetCode) . "&dt=t&q=" . urlencode($text);
    $response = @file_get_contents($googleUrl);
    if ($response) {
        $json = json_decode($response, true);
        if (isset($json[0][0][0])) {
            $translatedText = '';
            foreach ($json[0] as $segment) {
                if (isset($segment[0])) {
                    $translatedText .= $segment[0];
                }
            }
            echo json_encode([
                'success' => true,
                'translation' => $translatedText,
                'source' => 'google_fallback'
            ]);
            exit;
        }
    }
} catch (Exception $e) {}

echo json_encode([
    'success' => true,
    'translation' => "[" . $toLang . "] " . $text,
    'source' => 'fallback'
]);
?>
