<?php

require_once __DIR__ . '/../config/database.php';

// αναζητηση χρηστη με email (για το login)
function find_user_by_email(string $email) {
    $pdo = get_db_connection();

    $stmt = $pdo->prepare("SELECT id, username, email, password_hash, role_id
                           FROM users
                           WHERE email = :email LIMIT 1");

    $stmt->execute(['email' => $email]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}


// αναζητηση χρηστη με username (ελεγχος διπλοτυπων)
function find_user_by_username(string $username) {
    $pdo = get_db_connection();

    $stmt = $pdo->prepare("SELECT id FROM users
                           WHERE username = :username LIMIT 1");

    $stmt->execute(['username' => $username]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}


// εισαγωγη νεου χρηστη στη βαση
function insert_user(string $username, string $email, string $password_hash, int $role_id): int {
    $pdo = get_db_connection();

    $sql = "INSERT INTO users (username, email, password_hash, role_id)
            VALUES (:username, :email, :password_hash, :role_id)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'username' => $username,
        'email' => $email,
        'password_hash' => $password_hash,
        'role_id' => $role_id
    ]);

    return (int)$pdo->lastInsertId();
}