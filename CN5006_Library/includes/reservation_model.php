<?php

require_once __DIR__ . '/../config/database.php';

// ελεγχος αν υπαρχει ηδη ενεργη κρατηση
function has_active_reservation(int $user_id, int $book_id): bool
{
$pdo = get_db_connection();

    $stmt = $pdo->prepare("SELECT id FROM reservations
    WHERE user_id = :user_id AND book_id = :book_id AND status = 'active'
    LIMIT 1");

    $stmt->execute(['user_id' => $user_id, 'book_id' => $book_id]);

return $stmt->fetch() !== false;
}

// δημιουργια νεας κρατησης
function create_reservation(int $user_id, int $book_id): int
{
    $pdo = get_db_connection();

$stmt = $pdo->prepare("INSERT INTO reservations (user_id, book_id, status)
    VALUES (:user_id, :book_id, 'active')");

    $stmt->execute(['user_id' => $user_id, 'book_id' => $book_id]);

return (int)$pdo->lastInsertId();
} // ακύρωση κρατησης του μελους
function cancel_reservation(int $user_id, int $book_id): bool
{
$pdo = get_db_connection();

    $sql = "UPDATE reservations
        SET status = 'cancelled'
        WHERE user_id = :user_id
        AND book_id = :book_id
          AND status = 'active'";

    $stmt = $pdo->prepare($sql);
$stmt->execute([
        ':user_id' => $user_id,
    ':book_id' => $book_id
    ]);

return $stmt->rowCount() > 0;
}
// επιστρεφει τις ενεργες κρατησεις ενος μελους
function get_user_reservations(int $user_id): array
{
    $pdo = get_db_connection();

    $sql = "SELECT r.book_id, r.reserved_at, b.title, b.author
            FROM reservations r
            JOIN books b ON b.id = r.book_id
            WHERE r.user_id = :user_id
              AND r.status = 'active'
            ORDER BY r.reserved_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':user_id' => $user_id]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}