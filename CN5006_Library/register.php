<!DOCTYPE html>
<html lang="el" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Εγγραφή | Alexandria Public Library</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
    <link rel="stylesheet" href="assets/css/style.css">

    <script src="assets/js/validation.js" defer></script>
</head>

<body>

<section class="section">
    <div class="container" style="max-width: 500px;">

        <h1 class="title">Εγγραφή</h1>

        <form id="registerForm" novalidate>

            <div class="field">
                <label class="label" for="username">Όνομα χρήστη</label>
                <div class="control">
                    <input class="input" type="text" id="username" name="username">
                </div>
            </div>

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
                <label class="label" for="confirmPassword">Επιβεβαίωση κωδικού</label>
                <div class="control">
                    <input class="input" type="password" id="confirmPassword" name="confirmPassword">
                </div>
            </div>

            <div class="field">
                <label class="label" for="role">Ρόλος</label>
                <div class="control">
                    <div class="select is-fullwidth">
                        <select id="role" name="role">
                            <option value="">Επιλέξτε ρόλο</option>
                            <option value="member">Μέλος</option>
                            <option value="librarian">Βιβλιοθηκάριος</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="field">
                <label class="label" for="code">Ειδικός κωδικός</label>
                <div class="control">
                    <input class="input" type="text" id="code" name="code">
                </div>
            </div>

            <div class="field">
                <button class="button gold-button" type="submit">
                    Εγγραφή
                </button>
            </div>

        </form>

        <div id="message" class="notification is-hidden"></div>

        <p>
            <a href="index.php">Πίσω στην αρχική</a>
        </p>

    </div>
</section>

</body>
</html>