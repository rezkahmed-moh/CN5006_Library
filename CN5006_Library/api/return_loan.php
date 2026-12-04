<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/loan_model.php';

// μονο POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
send_json(405, ['success' => false, 'message' => 'Μη επιτρεπτή μέθοδος']);
}

start_app_session();

if (!isset($_SESSION['user_id'])) {
    send_json(401, ['success' => false, 'message' => 'Πρέπει να συνδεθείτε']);
}

// μoνο ο βιβλιοθηκαριος
if ($_SESSION['role_id'] != 2) {
send_json(403, ['success' => false, 'message' => 'Forbidden Action']);
}

$data = json_decode(file_get_contents('php://input'), true);
$loan_id = (int)($data['loan_id'] ?? 0);

if ($loan_id <= 0) {
    send_json(422, ['success' => false, 'message' => 'Μη έγκυρος δανεισμός']);
}

try {
    $result = return_loan($loan_id);

    if ($result === 'not_found') {
        send_json(404, ['success' => false, 'message' => 'Ο δανεισμός δεν βρέθηκε']);
    }

send_json(200, ['success' => true, 'message' => 'Η επιστροφή καταχωρήθηκε']);

} catch (PDOException $e) {
    error_log($e->getMessage());
send_json(500, ['success' => false, 'message' => 'Σφάλμα διακομιστή']);
}