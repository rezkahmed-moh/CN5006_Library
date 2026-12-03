<?php

require_once __DIR__ . '/includes/auth.php';

// ελεγχους αν οχρηστης εχει συνδεθει
require_login();

// παιρνουμε τα στιχεια του χρηστη απο το session
$username = $_SESSION['username'];
$role_id = $_SESSION['role_id'];

?>

<!DOCTYPE html>
<html lang="el">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Πίνακας ελέγχου</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body data-theme="light">
<!-- μενου αναλογα με τον ρολο (μελος ή βιβλιοθηκονομος) -->
    <nav class="navbar is-dark">

<div class="navbar-menu is-active">

   <div class="navbar-start">

      <a class="navbar-item" href="dashboard.php">Αρχική</a>
      <?php if ($role_id == 1) { ?>
    <a class="navbar-item" href="catalogue.php">Κατάλογος</a>
    <a class="navbar-item" href="my_loans.php">Τα δάνειά μου</a>

    <?php } else { ?>

   <a class="navbar-item" href="manage_books.php">Διαχείριση βιβλίων</a>
    <a class="navbar-item" href="manage_loans.php">Δάνεια</a>

 <?php } ?>

   </div>

    <div class="navbar-end">

    <a class="navbar-item" href="logout.php">Αποσύνδεση</a>
   </div>

 </div>

 </nav>


    <section class="section">

        <div class="container">
<!-- καλωσορισμα και εμφανιση -->
  <h1 class="title">
                Καλώς ήρθες, <?php echo htmlspecialchars($username); ?>
</h1>

  <?php if ($role_id == 1) { ?>

 <p class="subtitle">Ρόλος: Μέλος</p>

  <?php } else { ?>

 <p class="subtitle">Ρόλος: Βιβλιοθηκάριος</p>

    <?php } ?>
  </div>
</section>

</body>
</html>