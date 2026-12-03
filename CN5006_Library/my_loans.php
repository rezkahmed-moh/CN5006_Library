<?php

require_once __DIR__ . '/includes/auth.php';

// μονο τα μελη μπουρουν να ανοιξουν αυτη τη σελιδα
require_role(1);

?>

<!DOCTYPE html>
<html lang="el">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Τα δανεια μου </title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body data-theme="light">

    <section class="section">

  <div class="container">

      <h1 class="title">Τα δάνειά μου</h1>

     <p class="subtitle">Σύντομα διαθέσιμο (Part B)</p>
 <a class="button is-warning" href="dashboard.php">
                Πίσω στον πίνακα ελέγχου
      </a>

        </div>

</section>

</body>
</html>