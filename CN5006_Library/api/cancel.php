
<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/reservation_model.php';

// μονο POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
send_json(405, ['success' => false, 'message' => 'Μη επιτρεπτή μέθοδος']);
}

start_app_session();

// μονο συνδεδεμενα μελη
if (!isset($_SESSION['user_id'])) {
    send_json(401, ['success' => false, 'message' => 'Πρέπει να συνδεθείτε']);
}

if ($_SESSION['role_id'] != 1) {
send_json(403, ['success' => false, 'message' => 'Forbidden Action']);
}

$data = json_decode(file_get_contents('php://input'), true);
$book_id = (int)($data['book_id'] ?? 0);

if ($book_id <= 0) {
    send_json(422, ['success' => false, 'message' => 'Μη έγκυρο βιβλίο']);
}

try {
    if (!cancel_reservation($_SESSION['user_id'], $book_id)) {
    send_json(404, ['success' => false, 'message' => 'Δεν υπάρχει ενεργή κράτηση']);
    }

send_json(200, ['success' => true, 'message' => 'Η κράτηση ακυρώθηκε']);

} catch (PDOException $e) {
    error_log($e->getMessage());
send_json(500, ['success' => false, 'message' => 'Σφάλμα διακομιστή']);
}