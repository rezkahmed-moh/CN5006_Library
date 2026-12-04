<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/book_model.php';

// μονο POST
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

$book_id = (int)($data['book_id'] ?? 0);
$title = trim($data['title'] ?? '');
$author = trim($data['author'] ?? '');
$isbn = trim($data['isbn'] ?? '');
$copies = (int)($data['copies'] ?? 0);

// ελεγχος στοιχειων
if ($book_id <= 0 || $title === '' || $author === '' || $isbn === '' || $copies < 1) {
    send_json(422, ['success' => false, 'message' => 'Συμπληρώστε σωστά όλα τα πεδία']);
}

try {
    update_book($book_id, $title, $author, $isbn, $copies);

send_json(200, ['success' => true, 'message' => 'Το βιβλίο ενημερώθηκε']);

} catch (PDOException $e) {
    error_log($e->getMessage());
send_json(500, ['success' => false, 'message' => 'Σφάλμα διακομιστή']);
}