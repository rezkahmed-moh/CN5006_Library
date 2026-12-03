<?php

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/user_model.php';


// δεκτες μονο αιτησεις post
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    send_json(405, [
        'success' => false,
        'message' => 'Method not allowed'
    ]);
}

// διαβαζουμε τα δεδομενα που εστειλε η javascript
$data = json_decode(file_get_contents('php://input'), true);

$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';


// ελεγχος για κενα πεδια 
if ($email == '' || $password == '') {
    send_json(422, [
        'success' => false,
        'message' => 'Συμπληρώστε email και κωδικό'
    ]);
}


try {

    // αναζητηση χρηστη και ελεγχος κωδικου ιδιο μηνυμα σφαλματος για λαθος email ή κωδικο
    $user = find_user_by_email($email);

    // check password
    if (!$user || !password_verify($password, $user['password_hash'])) {
        send_json(401, [
            'success' => false,
            'message' => 'Λανθασμένο email ή κωδικός'
        ]);
    }

    // νεα συνεδρια (session) και αποθηκευση στοιχειων χρηστη
    start_app_session();

    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role_id'] = $user['role_id'];


    // login successful
    send_json(200, [
        'success' => true,
        'message' => 'Επιτυχής σύνδεση'
    ]);

} catch (PDOException $e) {

    error_log($e->getMessage());

    send_json(500, [
        'success' => false,
        'message' => 'Σφάλμα διακομιστή'
    ]);

}