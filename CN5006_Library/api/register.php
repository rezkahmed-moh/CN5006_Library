<?php

require_once __DIR__ . '/../includes/user_model.php';
require_once __DIR__ . '/../includes/functions.php';

//δεκτες μονο αιτησεις POST
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    send_json(405, [
        'ok' => false,
        'message' => 'Χρειάζεται POST request.'
    ]);
}

// διαβαζουμε τα δεδομενα που εστειλε η javascript
$data = json_decode(file_get_contents('php://input'), true);

if (!is_array($data)) {
    send_json(400, [
        'ok' => false,
        'message' => 'Μη έγκυρο JSON.'
    ]);
}

// παιρνουμε και καθοριζουμε τα πεδια της φορμας
$username = trim((string)($data['username'] ?? ''));
$email = strtolower(trim((string)($data['email'] ?? '')));
$password = (string)($data['password'] ?? '');
$role = (string)($data['role'] ?? '');
$code = trim((string)($data['code'] ?? ''));


// ελγχοι εγκυροτητας: ονομα χρηστη,email ,κωδικος ανα ρολο
if (strlen($username) < 3 || strlen($username) > 30) {
    send_json(422, [
        'ok' => false,
        'message' => 'Το όνομα χρήστη πρέπει να έχει 3-30 χαρακτήρες.'
    ]);
}

// ελεγχο email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    send_json(422, [
        'ok' => false,
        'message' => 'Μη έγκυρο email.'
    ]);
}

// ελεγχο password
if (strlen($password) < 8 || strlen($password) > 72) {
    send_json(422, [
        'ok' => false,
        'message' => 'Ο κωδικός πρέπει να έχει 8-72 χαρακτήρες.'
    ]);
}

// ελεγχο role
if ($role != 'member' && $role != 'librarian') {
    send_json(422, [
        'ok' => false,
        'message' => 'Μη έγκυρος ρόλος.'
    ]);
}

// ελεγχο ειδικου κωδικου ανα ρολο
$codes = [
    'member' => 'MEMB2026',
    'librarian' => 'LIBR2026'
];

if ($code != $codes[$role]) {
    send_json(403, [
        'ok' => false,
        'message' => 'Λάθος ειδικός κωδικός.'
    ]);
}

// μετατροππη ρολου σε αριθμο (1= μελος, 2=βιβλιοθηκαριος)
if ($role == 'member') {
    $role_id = 1;
} else {
    $role_id = 2;
}

// ελεγχος αν το email ή το ονομα χρηστη υπαρχουν ηδη
if (find_user_by_email($email)) {
    send_json(409, [
        'ok' => false,
        'message' => 'Το email υπάρχει ήδη.'
    ]);
}

// ελεγχος αν το usernameυπαρχει ηδη
if (find_user_by_username($username)) {
    send_json(409, [
        'ok' => false,
        'message' => 'Το όνομα χρήστη υπάρχει ήδη.'
    ]);
}

// κρυπτογραφηση κωδικου και αποθηκευση χρηστη
$password_hash = password_hash($password, PASSWORD_DEFAULT);

try {

    $id = insert_user($username, $email, $password_hash, $role_id);

    send_json(201, [
        'ok' => true,
        'message' => 'Ο λογαριασμός δημιουργήθηκε.',
        'data' => [
            'id' => $id
        ]
    ]);

} catch (PDOException $e) {

    error_log($e->getMessage());

    send_json(500, [
        'ok' => false,
        'message' => 'Πρόβλημα αποθήκευσης.'
    ]);
}