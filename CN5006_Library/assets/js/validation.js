document.addEventListener('DOMContentLoaded', function() {

    const form = document.querySelector('#registerForm');
    const message = document.querySelector('#message');


    // εμφανιση μηνυματος (πρασινο για επιτυχια, κοκκινο για σφαλμα)
    function showMessage(text, success) {
        message.className = 'notification ';

        if (success) {
            message.classList.add('is-success');
        } else {
            message.classList.add('is-danger');
        }

        message.textContent = text;
    }


    //οταν υποβαλλεται η φορμα
    form.addEventListener('submit', async function(event) {

        event.preventDefault();

        // παιρνουμε τις τιμες της φορμα
        const username = document.querySelector('#username').value.trim();
        const email = document.querySelector('#email').value.trim();
        const password = document.querySelector('#password').value;
        const confirmPassword = document.querySelector('#confirmPassword').value;
        const role = document.querySelector('#role').value;
        const code = document.querySelector('#code').value.trim();


        // ελεγχοι εγκυροτητας στον browser (ονομα, email,κωδικα,ρολος,ειδοκος κωδικος)
     if (username.length < 3 || username.length > 30) {
            showMessage('Το όνομα χρήστη πρέπει να έχει 3-30 χαρακτήρες.', false);
            return;
        }

        // ελεγχοι email
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            showMessage('Μη έγκυρο email.', false);
            return;
        }

        //  ελεγχοι password
     if (password.length < 8) {
            showMessage('Ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες.', false);
            return;
        }

        // ελεγχοι confirm password
  if (password !== confirmPassword) {
            showMessage('Οι κωδικοί δεν συμφωνούν.', false);
            return;
        }

        // ελεγχοι role
        if (role === '') {
            showMessage('Επιλέξτε ρόλο.', false);
            return;
        }

// ελεγχοι special code
        if (code === '') {
showMessage('Συμπληρώστε τον ειδικό κωδικό.', false);
            return;
 }


// αποστολη των δεδομενων στο php
 try {

            const response = await fetch('api/register.php', {
                method: 'POST',
       headers: {
                    'Content-Type': 'application/json'
                },
   body: JSON.stringify({
      username: username,
       email: email,
        password: password,
        role: role,
       code: code
                })
            });
//αν πετυχε η εγγραφη,δειχνουμε μηνυμα και καθαριζουμε τη φορμα
    const result = await response.json();

 if (response.ok) {
    showMessage(result.message, true);
      form.reset();
  } else {
          showMessage(result.message, false);
   }

        } catch (error) {
            showMessage('Σφάλμα επικοινωνίας με τον διακομιστή.', false);
   }

    });

});