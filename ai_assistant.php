<?php
header('Content-Type: application/json');

// ================== CORS ==================
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ================== CONFIG ==================
// ⚠️ BEST PRACTICE: store API key in environment variable
$API_KEY = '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';

if (!$API_KEY) {
    echo json_encode(['error' => 'API key not configured']);
    exit;
}

$endpoint = 'https://openrouter.ai/api/v1/chat/completions';

// ================== INPUT ==================
$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

if (!isset($data['message']) || trim($data['message']) === '') {
    echo json_encode(['error' => 'Message is required']);
    exit;
}

$message = trim($data['message']);

// ================== PAYLOAD ==================
$payload = [
    'model' => 'google/gemini-2.0-flash-001',
    'messages' => [
        [
            'role' => 'system',
            'content' => 'You are a helpful travel planner assistant.'
        ],
        [
            'role' => 'user',
            'content' => $message
        ]
    ],
    'max_tokens' => 300,
    'temperature' => 0.7,
    'top_p' => 0.9
];

// ================== cURL REQUEST ==================
$ch = curl_init($endpoint);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($payload),
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $API_KEY,
        'HTTP-Referer: https://yourdomain.com', // required by OpenRouter
        'X-Title: Travel Planner API'            // app name
    ]
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

// ================== ERROR HANDLING ==================
if ($response === false) {
    echo json_encode(['error' => 'cURL error', 'details' => $error]);
    exit;
}

if ($httpCode !== 200) {
    echo json_encode([
        'error' => 'API request failed',
        'status' => $httpCode,
        'response' => json_decode($response, true)
    ]);
    exit;
}

// ================== RESPONSE PARSING ==================
$decoded = json_decode($response, true);

$reply = $decoded['choices'][0]['message']['content'] ?? null;

if (!$reply) {
    echo json_encode([
        'error' => 'No reply received from model',
        'raw_response' => $decoded
    ]);
    exit;
}

// ================== SUCCESS ==================
echo json_encode([
    'reply' => $reply
]);
