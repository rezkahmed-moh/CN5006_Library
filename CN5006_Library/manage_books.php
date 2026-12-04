<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/book_model.php';

// Μόνο ο βιβλιοθηκάριος
require_role(2);

// Φέρνουμε τα βιβλία
$books = get_all_books();
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title>Διαχείριση βιβλίων</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
<link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/books.js" defer></script>
</head>

<body data-theme="light">
<section class="section">
    <div class="container">

        <h1 class="title">Διαχείριση βιβλίων</h1>
        <div id="message" class="notification is-hidden"></div>

        <!-- Φόρμα προσθήκης βιβλίου -->
        <form id="add-book-form" class="box">
            <input type="hidden" id="book-id" value="">
            <div class="field">
                <label class="label" for="title">Τίτλος</label>
                <input class="input" type="text" id="title">
            </div>

            <div class="field">
                <label class="label" for="author">Συγγραφέας</label>
                <input class="input" type="text" id="author">
            </div>

            <div class="field">
            <label class="label" for="isbn">ISBN</label>
                <input class="input" type="text" id="isbn">
            </div>

            <div class="field">
                <label class="label" for="copies">Αντίτυπα</label>
            <input class="input" type="number" id="copies" min="1" value="1">
            </div>

            <button class="button is-warning" type="submit">Προσθήκη</button>
        </form>

        <!-- Πίνακας βιβλίων -->
        <div class="table-container">
        <table class="table is-fullwidth is-striped">
            <thead>
                <tr>
                    <th>Τίτλος</th>
                    <th>Συγγραφέας</th>
                    <th>ISBN</th>
                    <th>Αντίτυπα</th>
                    <th>Ενέργεια</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($books as $book) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($book['title']); ?></td>
                <td><?php echo htmlspecialchars($book['author']); ?></td>
                    <td><?php echo htmlspecialchars($book['isbn']); ?></td>
                    <td><?php echo (int)$book['copies']; ?></td>
                    <td>
                        <button class="button is-small is-warning edit-btn"
data-book-id="<?php echo (int)$book['id']; ?>"
    data-title="<?php echo htmlspecialchars($book['title']); ?>"
data-author="<?php echo htmlspecialchars($book['author']); ?>"
    data-isbn="<?php echo htmlspecialchars($book['isbn']); ?>"
        data-copies="<?php echo (int)$book['copies']; ?>">
Επεξεργασία
</button>
    <button class="button is-small is-danger delete-btn"
        data-book-id="<?php echo (int)$book['id']; ?>">
        Διαγραφή
    </button>
</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
        </div>

        <a class="button" href="dashboard.php">Πίσω στον πίνακα ελέγχου</a>

    </div>
</section>
</body>
</html>