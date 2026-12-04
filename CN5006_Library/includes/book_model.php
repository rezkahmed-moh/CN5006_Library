<?php

require_once __DIR__ . '/../config/database.php';

// Επιστρέφει όλα τα βιβλία
function get_all_books(): array
{
    $pdo = get_db_connection();

 $sql = "SELECT id, title, author, isbn, copies
            FROM books
    ORDER BY title";

  $stmt = $pdo->query($sql);
 return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
// Επιστρέφει ένα βιβλίο με βάση το id
function find_book_by_id(int $book_id)
{
    $pdo = get_db_connection();

    $sql = "SELECT id, title, copies
            FROM books
            WHERE id = :id
            LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $book_id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Προσθήκη νέου βιβλίου
function add_book(string $title, string $author, string $isbn, int $copies): int
{
    $pdo = get_db_connection();

    $sql = "INSERT INTO books (title, author, isbn, copies)
            VALUES (:title, :author, :isbn, :copies)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':title'  => $title,
        ':author' => $author,
        ':isbn'   => $isbn,
        ':copies' => $copies
    ]);

    return (int)$pdo->lastInsertId();
}

// διαγραφη βιβλιου
function delete_book(int $book_id): bool
{
    $pdo = get_db_connection();

    $stmt = $pdo->prepare("DELETE FROM books WHERE id = :id");
    $stmt->execute([':id' => $book_id]);

    return $stmt->rowCount() > 0;
}

// Ενημερωση βιβλιου
function update_book(int $book_id, string $title, string $author, string $isbn, int $copies): bool
{
    $pdo = get_db_connection();

    $sql = "UPDATE books
            SET title = :title,
                author = :author,
                isbn = :isbn,
                copies = :copies
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':title'  => $title,
        ':author' => $author,
        ':isbn'   => $isbn,
        ':copies' => $copies,
        ':id'     => $book_id
    ]);

    return $stmt->rowCount() > 0;
}