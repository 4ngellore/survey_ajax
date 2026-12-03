<?php
date_default_timezone_set('Europe/Kyiv');

/**
 * 1. Підключення до бази даних SQLite (Бонусне завдання №3)
 */
function getDatabaseConnection() {
    $dbPath = __DIR__ . '/survey_database.sqlite';
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "CREATE TABLE IF NOT EXISTS responses (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        created_at TEXT NOT NULL,
        name TEXT NOT NULL,
        email TEXT NOT NULL,
        q1 TEXT NOT NULL,
        q2 TEXT NOT NULL,
        q3 TEXT NOT NULL,
        q4 TEXT NOT NULL
    )";
    $pdo->exec($sql);

    return $pdo;
}

/**
 * 2. Збереження анкети (у БД SQLite + у JSON-файл у папку survey)
 */
function saveSurveyResponse($postData) {
    $name = trim($postData['user_name'] ?? '');
    $email = trim($postData['user_email'] ?? '');
    $q1 = $postData['question_1'] ?? 'Не вказано';
    $q2 = $postData['question_2'] ?? 'Не вказано';

    $raw_q3 = $postData['question_3'] ?? [];
    if (is_array($raw_q3)) {
        $q3 = !empty($raw_q3) ? implode(", ", $raw_q3) : 'Нічого не додаю';
    } else {
        $q3 = !empty($raw_q3) ? $raw_q3 : 'Нічого не додаю';
    }

    $q4 = trim($postData['question_4'] ?? 'Не вказано');

    $displayDateTime = date("d.m.Y о H:i:s");
    $fileDateTime = date("Y-m-d_H-i-s");

    // А) Зберігаємо у базу даних SQLite
    $pdo = getDatabaseConnection();
    $stmt = $pdo->prepare("INSERT INTO responses (created_at, name, email, q1, q2, q3, q4) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$displayDateTime, $name, $email, $q1, $q2, $q3, $q4]);

    // Б) Зберігаємо у JSON-файл у папку survey
    $folderName = __DIR__ . "/survey";
    if (!is_dir($folderName)) {
        mkdir($folderName, 0777, true);
    }

    $surveyData = [
        "date_time" => $displayDateTime,
        "respondent_name" => $name,
        "respondent_email" => $email,
        "answers" => [
            "Улюблений напій" => $q1,
            "Кількість чашок за день" => $q2,
            "Добавки до напою" => $q3,
            "Улюблена кав'ярня або заклад у місті" => $q4
        ]
    ];
    file_put_contents($folderName . "/coffee_tea_" . $fileDateTime . ".json", json_encode($surveyData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    return "Дякуємо за участь, " . htmlspecialchars($name) . "! Вашу анкету збережено <strong>$displayDateTime</strong>.";
}

/**
 * 3. Отримання всіх відповідей із бази даних
 */
function getAllResponses() {
    $pdo = getDatabaseConnection();
    $stmt = $pdo->query("SELECT * FROM responses ORDER BY id DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * 4. Видалення запису за ID
 */
function deleteResponseById($id) {
    $pdo = getDatabaseConnection();
    $stmt = $pdo->prepare("DELETE FROM responses WHERE id = ?");
    $stmt->execute([(int)$id]);
}

/**
 * 5. Експорт у CSV для Excel
 */
function exportResponsesToCSV() {
    $responses = getAllResponses();

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="coffee_tea_export_' . date('Y-m-d_H-i') . '.csv"');

    $output = fopen('php://output', 'w');
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

    fputcsv($output, ['ID', 'Дата та час', 'Ім\'я', 'Email', 'Напій', 'Кількість чашок', 'Добавки', 'Улюблений заклад'], ';');

    foreach ($responses as $row) {
        fputcsv($output, [
            $row['id'],
            $row['created_at'],
            $row['name'],
            $row['email'],
            $row['q1'],
            $row['q2'],
            $row['q3'],
            $row['q4']
        ], ';');
    }
    fclose($output);
    exit;
}
?>