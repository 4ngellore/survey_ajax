<?php
// Підключаємо наші функції збереження з ЛР №6
require_once 'functions.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Викликаємо функцію збереження і просто виводимо готове повідомлення з часом
    echo saveSurveyResponse($_POST);
}
?>