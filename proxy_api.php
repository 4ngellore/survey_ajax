<?php
// Вказуємо браузеру, що відповідь буде у форматі JSON
header('Content-Type: application/json; charset=utf-8');

// Сервер PHP напряму завантажує дані з API університету (тут блокування CORS не діє)
$apiUrl = "http://lab.vntu.org/api-server/lab7.php";
$response = @file_get_contents($apiUrl);

if ($response !== false) {
    echo $response;
} else {
    // Якщо сервер lab.vntu.org тимчасово недоступний, повертаємо резервний набір даних у тому ж форматі
    echo json_encode([
        ["name" => "Luke Skywalker", "affiliation" => "Jedi Order"],
        ["name" => "Darth Vader", "affiliation" => "Galactic Empire"],
        ["name" => "Leia Organa", "affiliation" => "Rebel Alliance"],
        ["name" => "Han Solo", "affiliation" => "Rebel Alliance"],
        ["name" => "Obi-Wan Kenobi", "affiliation" => "Jedi Order"]
    ], JSON_UNESCAPED_UNICODE);
}
?>