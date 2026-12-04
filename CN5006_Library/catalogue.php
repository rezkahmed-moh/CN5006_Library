<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/book_model.php';

// Μόνο τα μέλη μπορούν να δουν τον κατάλογο
require_role(1);

// Φέρνουμε τα βιβλία από τη βάση
$books = get_all_books();
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Κατάλογος</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
<script src="assets/js/reserve.js" defer></script>
</head>

<body data-theme="light">
<section class="section">
    <div class="container">

        <h1 class="title">Κατάλογος</h1>
        <div id="message" class="notification is-hidden"></div>

        <!-- Πινακας με τα διαθεσιμα βιβλια -->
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
                    <button class="button is-small is-warning reserve-btn"
                        data-book-id="<?php echo (int)$book['id']; ?>">
                        Κράτηση
                    </button>
                    <button class="button is-small is-danger cancel-btn"
               data-book-id="<?php echo (int)$book['id']; ?>">
                    Ακύρωση
    </button>
    
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
        </div>

        <a class="button gold-button" href="dashboard.php">
            Πίσω στον πίνακα ελέγχου
        </a>

    </div>
</section>
</body>
</html>