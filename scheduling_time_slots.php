<?php
require __DIR__ . '/Includes/config.php';

header('Content-Type: application/json');

$date = isset($_GET['date']) ? trim($_GET['date']) : '';
$allowed_time_slots = [
    '12:00:00',
    '15:00:00',
    '18:00:00',
    '21:00:00'
];

$response = [
    'takenTimes' => []
];

if ($date !== '') {
    $date_time = DateTime::createFromFormat('Y-m-d', $date);
    $is_valid_date = $date_time && $date_time->format('Y-m-d') === $date;

    if ($is_valid_date) {
        try {
            $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $pdo->prepare("SELECT TIME_FORMAT(preferred_time, '%H:%i:%s') FROM appointments WHERE preferred_date = ?");
            $stmt->execute([$date]);
            $taken = $stmt->fetchAll(PDO::FETCH_COLUMN);

            $response['takenTimes'] = array_values(array_intersect($allowed_time_slots, $taken));
        } catch (PDOException $e) {
            $response['takenTimes'] = [];
        }
    }
}

echo json_encode($response);
