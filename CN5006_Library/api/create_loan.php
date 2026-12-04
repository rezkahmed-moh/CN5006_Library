<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/loan_model.php';

// Μόνο POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(405, ['success' => false, 'message' => 'Μη επιτρεπτή μέθοδος']);
}

start_app_session();

if (!isset($_SESSION['user_id'])) {
    send_json(401, ['success' => false, 'message' => 'Πρέπει να συνδεθείτε']);
}

// μονο ο βιβλιοθηκάριος
if ($_SESSION['role_id'] != 2) {
    send_json(403, ['success' => false, 'message' => 'Forbidden Action']);
}

$data = json_decode(file_get_contents('php://input'), true);
$reservation_id = (int)($data['reservation_id'] ?? 0);

if ($reservation_id <= 0) {
    send_json(422, ['success' => false, 'message' => 'Μη έγκυρη κράτηση']);
}

try {
    $result = create_loan_from_reservation($reservation_id);

    if ($result === 'not_found') {
        send_json(404, ['success' => false, 'message' => 'Η κράτηση δεν βρέθηκε']);
    }

    if ($result === 'no_copies') {
        send_json(409, ['success' => false, 'message' => 'Δεν υπάρχουν διαθέσιμα αντίτυπα']);
    }

    send_json(201, ['success' => true, 'message' => 'Ο δανεισμός καταχωρήθηκε']);
} catch (PDOException $e) {
    error_log($e->getMessage());
    send_json(500, ['success' => false, 'message' => 'Σφάλμα διακομιστή']);
}