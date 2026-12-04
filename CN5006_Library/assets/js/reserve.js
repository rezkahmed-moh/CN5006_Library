

const messageBox = document.getElementById('message');

// Εμφάνιση μηνύματος (πράσινο για επιτυχία, κόκκινο για σφάλμα)
function showMessage(text, success) {
messageBox.textContent = text;
    messageBox.className = success ? 'notification is-success' : 'notification is-danger';
}

const buttons = document.querySelectorAll('.reserve-btn');

// Όταν πατηθεί ένα κουμπί κράτησης
buttons.forEach(function (button) {
    button.addEventListener('click', async function () {
    const bookId = button.dataset.bookId;

        // αποστολη του βιβλιου στο PHP
        try {
            const response = await fetch('api/reserve.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ book_id: bookId })
            });

            const result = await response.json();

        showMessage(result.message, response.ok);
        } catch (error) {
            showMessage('Σφάλμα σύνδεσης', false);
        }
    });
});

// Όταν πατηθεί ένα κουμπί ακύρωσης
const cancelButtons = document.querySelectorAll('.cancel-btn');

cancelButtons.forEach(function (button) {
button.addEventListener('click', async function () {
        const bookId = button.dataset.bookId;

    try {
        const response = await fetch('api/cancel.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ book_id: bookId })
        });

        const result = await response.json();

    showMessage(result.message, response.ok);
    } catch (error) {
        showMessage('Σφάλμα σύνδεσης', false);
    }
});
});