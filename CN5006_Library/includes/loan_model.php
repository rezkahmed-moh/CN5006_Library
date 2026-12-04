<?php
require_once __DIR__ . '/../config/database.php';
// Καταχώρηση δανεισμού από κράτηση (με transaction)
function create_loan_from_reservation(int $reservation_id): string
{
$pdo = get_db_connection();

    try {
        $pdo->beginTransaction();

        // 1) βρισκουμε την ενεργη κρατηση και την κλειδωνουμε
        $stmt = $pdo->prepare(
            "SELECT user_id, book_id FROM reservations
             WHERE id = :id AND status = 'active' FOR UPDATE"
        );
    $stmt->execute([':id' => $reservation_id]);
        $reservation = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$reservation) {
        $pdo->rollBack();
            return 'not_found';
        }

        // 2) ελεγχουμε οτι υπαρχει διαθεσιμο αντιτυπο
    $stmt = $pdo->prepare("SELECT copies FROM books WHERE id = :id FOR UPDATE");
        $stmt->execute([':id' => $reservation['book_id']]);
    $book = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$book || $book['copies'] < 1) {
            $pdo->rollBack();
        return 'no_copies';
        }

        // 3) δημιουργουμε τον δανεισμο (ληξη σε 14 ημερες)
        $stmt = $pdo->prepare(
            "INSERT INTO loans (user_id, book_id, loan_date, due_date)
             VALUES (:user_id, :book_id, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 14 DAY))"
        );
        $stmt->execute([
            ':user_id' => $reservation['user_id'],
        ':book_id' => $reservation['book_id'],
        ]);

        // 4) μειωνουμε τα αντιτυπα κατα 1
    $stmt = $pdo->prepare("UPDATE books SET copies = copies - 1 WHERE id = :id");
        $stmt->execute([':id' => $reservation['book_id']]);

        // 5) η κρατηση ολοκληρωθηκε
        $stmt = $pdo->prepare("UPDATE reservations SET status = 'completed' WHERE id = :id");
    $stmt->execute([':id' => $reservation_id]);

        $pdo->commit();
    return 'ok';

    } catch (PDOException $e) {
        $pdo->rollBack();
    throw $e;
    }
}
// επιστρεφει ολες τις ενεργες κρατησεις (με ονομα μελους και τιτλο βιβλιου)
function get_active_reservations(): array
{
$pdo = get_db_connection();

    $sql = "SELECT r.id, r.reserved_at, u.username, b.title
            FROM reservations r
            JOIN users u ON u.id = r.user_id
            JOIN books b ON b.id = r.book_id
            WHERE r.status = 'active'
            ORDER BY r.reserved_at";

$stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}// επιστρεφει τους ενεργους δανεισμους (δεν εχουν επιστραφει ακομα)
function get_active_loans(): array
{
$pdo = get_db_connection();

    $sql = "SELECT l.id, l.loan_date, l.due_date, u.username, b.title
            FROM loans l
            JOIN users u ON u.id = l.user_id
            JOIN books b ON b.id = l.book_id
            WHERE l.return_date IS NULL
            ORDER BY l.loan_date";

    $stmt = $pdo->query($sql);
return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// καταχωρηση επιστροφης βιβλιου (με transaction)
function return_loan(int $loan_id): string
{
    $pdo = get_db_connection();

try {
        $pdo->beginTransaction();

        // 1) βρισκουμε τον δανεισμο που δεν εχει επιστραφει
        $stmt = $pdo->prepare(
            "SELECT book_id FROM loans
             WHERE id = :id AND return_date IS NULL FOR UPDATE"
        );
    $stmt->execute([':id' => $loan_id]);
        $loan = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$loan) {
        $pdo->rollBack();
            return 'not_found';
        }

        // 2) οριζουμε την ημερομηνια επιστροφης
    $stmt = $pdo->prepare("UPDATE loans SET return_date = CURDATE() WHERE id = :id");
        $stmt->execute([':id' => $loan_id]);

        // 3) αυξανουμε τα αντιτυπα κατα 1
        $stmt = $pdo->prepare("UPDATE books SET copies = copies + 1 WHERE id = :id");
    $stmt->execute([':id' => $loan['book_id']]);

        $pdo->commit();
    return 'ok';

    } catch (PDOException $e) {
        $pdo->rollBack();
    throw $e;
    }
}