<?php
$appointment_notice = '';
$allowed_time_slots = [
    '12:00:00',
    '15:00:00',
    '18:00:00',
    '21:00:00'
];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_appointment'])) {
    if (!isset($_SESSION['user_id'])) {
        $appointment_notice = 'You must be logged in to schedule an appointment.';
    } else {
        $appointment_type = isset($_POST['appointment_type']) ? trim($_POST['appointment_type']) : '';
        $preferred_date = isset($_POST['preferred_date']) ? trim($_POST['preferred_date']) : '';
        $preferred_time = isset($_POST['preferred_time']) ? trim($_POST['preferred_time']) : '';
        if (preg_match('/^\d{2}:\d{2}$/', $preferred_time)) {
            $preferred_time .= ':00';
        }
        $notes = isset($_POST['notes']) ? trim($_POST['notes']) : '';

        if ($appointment_type === '' || $preferred_date === '' || $preferred_time === '') {
            $appointment_notice = 'Please complete all required fields.';
        } elseif (!in_array($preferred_time, $allowed_time_slots, true)) {
            $appointment_notice = 'Please select one of the available time slots.';
        } elseif (strlen($notes) > 500) {
            $appointment_notice = 'Notes must be 500 characters or fewer.';
        } else {
            try {
                $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                $availability_stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE preferred_date = ? AND preferred_time = ?");
                $availability_stmt->execute([$preferred_date, $preferred_time]);
                $slot_count = (int) $availability_stmt->fetchColumn();

                if ($slot_count > 0) {
                    $appointment_notice = 'That time slot is no longer available. Please choose another.';
                } else {
                    $stmt = $pdo->prepare("INSERT INTO appointments (user_id, appointment_type, preferred_date, preferred_time, notes, status, created_at) VALUES (?, ?, ?, ?, ?, 'pending', NOW())");
                    $stmt->execute([
                        $_SESSION['user_id'],
                        $appointment_type,
                        $preferred_date,
                        $preferred_time,
                        $notes
                    ]);

                    $appointment_notice = 'Your appointment request has been submitted.';
                }
            } catch (PDOException $e) {
                $appointment_notice = 'Unable to schedule your appointment right now.';
            }
        }
    }
}
?>
