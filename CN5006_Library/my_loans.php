<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/reservation_model.php';
require_once __DIR__ . '/includes/loan_model.php';

// Μόνο τα μέλη
require_role(1);

// Φέρνουμε τις κρατήσεις, τους δανεισμούς και το ιστορικό του μέλους
$reservations = get_user_reservations($_SESSION['user_id']);
$loans = get_user_loans($_SESSION['user_id']);
$history = get_user_loan_history($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="el">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Οι κρατήσεις μου</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body data-theme="light">
<section class="section">
    <div class="container">

    <h1 class="title">Οι κρατήσεις μου</h1>

        <div class="table-container">
        <table class="table is-fullwidth is-striped">
                <thead>
                <tr>
                    <th>Τίτλος</th>
                    <th>Συγγραφέας</th>
                <th>Ημερομηνία</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($reservations as $r) { ?>
                    <tr>
                    <td><?php echo htmlspecialchars($r['title']); ?></td>
                        <td><?php echo htmlspecialchars($r['author']); ?></td>
                    <td><?php echo htmlspecialchars($r['reserved_at']); ?></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>

        <h2 class="subtitle">Οι δανεισμοί μου</h2>

    <div class="table-container">
            <table class="table is-fullwidth is-striped">
                <thead>
                <tr>
                    <th>Τίτλος</th>
                <th>Συγγραφέας</th>
                    <th>Ημερομηνία δανεισμού</th>
                    <th>Λήξη</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($loans as $loan) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($loan['title']); ?></td>
                    <td><?php echo htmlspecialchars($loan['author']); ?></td>
                        <td><?php echo htmlspecialchars($loan['loan_date']); ?></td>
                    <td><?php echo htmlspecialchars($loan['due_date']); ?></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>

        <h2 class="subtitle">Ιστορικό δανεισμών</h2>

        <div class="table-container">
        <table class="table is-fullwidth is-striped">
                <thead>
                <tr>
                    <th>Τίτλος</th>
                    <th>Συγγραφέας</th>
                    <th>Ημερομηνία δανεισμού</th>
                <th>Επιστροφή</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($history as $item) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['title']); ?></td>
                        <td><?php echo htmlspecialchars($item['author']); ?></td>
                    <td><?php echo htmlspecialchars($item['loan_date']); ?></td>
                        <td><?php echo htmlspecialchars($item['return_date']); ?></td>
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