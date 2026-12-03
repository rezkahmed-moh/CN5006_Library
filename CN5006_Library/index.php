<?php


require_once __DIR__ . '/includes/auth.php';

// εκκινηση session
start_app_session();

// ελεγχος αν ο χρηστης εχει συδεθει
$logged_in = isset($_SESSION['user_id']);

?>

<!DOCTYPE html>
<html lang="el">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Alexandria Public Library</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
</head>

<body data-theme="light">
<!-- μενου πλοηγησης (αλλαζει αν ο χρηστης ειναι συνδεδεμενος) -->
    <nav class="navbar is-dark">

<div class="navbar-menu is-active">

<div class="navbar-start">
  <a class="navbar-item" href="index.php">Αρχική</a>
 </div>
<div class="navbar-end">

<?php if ($logged_in) { ?>

 <a class="navbar-item" href="dashboard.php">Πίνακας ελέγχου</a>
 <a class="navbar-item" href="logout.php">Αποσύνδεση</a>

<?php } else { ?>

  <a class="navbar-item" href="login.php">Σύνδεση</a>
<a class="navbar-item" href="register.php">Εγγραφή</a>

<?php } ?>

 </div>

 </div>

    </nav>


<!-- κυριο banner της αρχικης σελιδα -->
    <section class="hero is-dark is-medium">

<div class="hero-body">

 <h1 class="title">Alexandria Public Library</h1>

            <p class="subtitle">
                Καλώς ήρθατε στη δημόσια βιβλιοθήκη της Αλεξάνδρειας
            </p>

            <?php if (!$logged_in) { ?>

     <a class="button is-warning" href="register.php">
                    Γίνε μέλος
                </a>

            <?php } ?>

 </div>

    </section>

<!-- χαρτης με θεση της βιβλιοθηκης -->
    <section class="section">

<div class="container">

<h2 class="title is-4">Πού βρισκόμαστε</h2>

<div id="map" style="height: 400px;"></div>

 </div>

</section>

<!-- υποσελιδο -->
    <footer class="footer">

 <div class="content has-text-centered">

  <p>Alexandria Public Library &copy; 2026</p>

 </div>

</footer>
<!-- φορτωση leaflet και του κωδικα του χαρτη  -->
 <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
 <script src="assets/js/map.js"></script>

</body>
</html>