<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/loan_model.php';

// Μόνο ο βιβλιοθηκάριος
require_role(2);

// Φέρνουμε τις ενεργές κρατήσεις
$reservations = get_active_reservations();
$loans = get_active_loans();
?>

<!DOCTYPE html>
<html lang="el">

<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
<title>Διαχείριση δανεισμών</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
<link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/loans.js" defer></script>
</head>

<body data-theme="light">

    <section class="section">
<div class="container">

            <h1 class="title">Διαχείριση δανεισμών</h1>

        <div id="message" class="notification is-hidden"></div>

            <!-- Ενεργές κρατήσεις -->
            <h2 class="subtitle">Ενεργές κρατήσεις</h2>

<div class="table-container">
                <table class="table is-fullwidth is-striped">
                    <thead>
                    <tr>
                            <th>Μέλος</th>
                        <th>Βιβλίο</th>
                            <th>Ημερομηνία</th>
                        <th>Ενέργεια</th>
                    </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reservations as $r) { ?>
                        <tr>
                                <td><?php echo htmlspecialchars($r['username']); ?></td>
                            <td><?php echo htmlspecialchars($r['title']); ?></td>
                                <td><?php echo htmlspecialchars($r['reserved_at']); ?></td>
                            <td>
                                <button class="button is-small is-warning loan-btn"
                                    data-reservation-id="<?php echo (int)$r['id']; ?>">
                                    Δανεισμός
                                </button>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <h2 class="subtitle">Ενεργοί δανεισμοί</h2>
<table class="table is-fullwidth">
    <thead>
        <tr>
            <th>Μέλος</th>
            <th>Βιβλίο</th>
            <th>Ημερομηνία δανεισμού</th>
            <th>Λήξη</th>
            <th>Ενέργεια</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($loans as $loan): ?>
            <tr>
                <td><?= htmlspecialchars($loan['username']) ?></td>
                <td><?= htmlspecialchars($loan['title']) ?></td>
                <td><?= htmlspecialchars($loan['loan_date']) ?></td>
                <td><?= htmlspecialchars($loan['due_date']) ?></td>
                <td>
                    <button class="button is-small is-warning return-btn"
                            data-loan-id="<?= (int)$loan['id'] ?>">Επιστροφή</button>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
            </div>

        <a class="button" href="dashboard.php">Πίσω στον πίνακα ελέγχου</a>

        </div>
    </section>

</body>

</html>