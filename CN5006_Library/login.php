<!DOCTYPE html>
<html lang="el" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Σύνδεση | Alexandria Public Library</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
<!--  ο κωδικας javaScript της φορμας συνδεσης  -->
    <script src="assets/js/login.js" defer></script>
</head>

<body>

<section class="section">
    <div class="container" style="max-width: 500px;">

        <h1 class="title">Σύνδεση</h1>
<!-- φορμα συνδεσης (ο ελεγχος γινεται απο login.js) -->
 <form id="loginForm" novalidate>

<div class="field">
  <label class="label" for="email">Email</label>

  <div class="control">
      <input class="input" type="email" id="email" name="email">
        </div>
 </div>


            <div class="field">
        <label class="label" for="password">Κωδικός</label>

 <div class="control">
                    <input class="input" type="password" id="password" name="password">
      </div>
            </div>


   <div class="field">
                <button class="button is-warning" type="submit">
                    Σύνδεση
     </button>
</div>

        </form>

<!-- εδω εμφανιζονται τα μηνυματα Επιτυχιας η σφάλματος -->
        <div id="message" class="notification is-hidden"></div>
<!-- συνδεσμοι προς εγρραφη και αρχικη -->
        <p>
            <a href="register.php">Δεν έχετε λογαριασμό; Εγγραφή</a>
</p>

 <p>
            <a href="index.php">Πίσω στην αρχική</a>
  </p>

    </div>
</section>

</body>
</html>