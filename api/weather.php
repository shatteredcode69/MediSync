<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';

$city = 'Mardan';
$apiKey = OPENWEATHER_API_KEY;

if ($apiKey) {
    $url = "https://api.openweathermap.org/data/2.5/weather?q={$city},PK&appid={$apiKey}&units=metric";
    $response = @file_get_contents($url);
    if ($response) {
        $w = json_decode($response, true);
        $temp = round($w['main']['temp'] ?? 0);
        $desc = $w['weather'][0]['description'] ?? '';
        $tip = $temp > 35 ? 'High temperature alert: Stay hydrated and limit outdoor exposure.' :
               ($temp < 10 ? 'Cold weather: Dress warmly and monitor respiratory symptoms.' :
               'Moderate conditions: Good for outdoor activities with precautions.');
        echo json_encode(['success' => true, 'city' => $city, 'temp' => $temp, 'description' => ucfirst($desc), 'health_tip' => $tip]);
        exit;
    }
}

echo json_encode([
    'success' => true,
    'city' => 'Mardan',
    'temp' => 28,
    'description' => 'Partly cloudy (demo data)',
    'health_tip' => 'Add OPENWEATHER_API_KEY in config/database.php for live weather alerts.',
]);
