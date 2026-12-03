const form = document.getElementById('loginForm');
const messageBox = document.getElementById('message');


// οταν υποβαλλεται η φορμα 
form.addEventListener('submit', async function(event) {

    event.preventDefault();

    // παιρνουμε το email και τον κωδικα
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;


    // ελεγχος για κενα πεδια
    if (email === '' || password === '') {

        messageBox.textContent = 'Συμπληρώστε email και κωδικό';
        messageBox.className = 'notification is-danger';

        return;
    }


    // στελνουμε τα στοιχεια στο php
    try {

        const response = await fetch('api/login.php', {
      method: 'POST',
            headers: {
         'Content-Type': 'application/json'
    },
  body: JSON.stringify({
        email: email,
          password: password
  })
 });

      const result = await response.json();

        messageBox.textContent = result.message;


        // ελεγχος αποτελεσματος συνδεσης
 if (result.success) {

       messageBox.className = 'notification is-success';

  window.location.href = 'dashboard.php';

 } else {

    messageBox.className = 'notification is-danger';

 }

    } catch (error) {

        messageBox.textContent = 'Σφάλμα σύνδεσης';
     messageBox.className = 'notification is-danger';

}

});
