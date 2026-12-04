// Βασισμένο στο υλικό του μαθήματος CN5006 (Εβδομάδα 7)

const messageBox = document.getElementById('message');

// Εμφάνιση μηνύματος (πράσινο για επιτυχία, κόκκινο για σφάλμα)
function showMessage(text, success) {
messageBox.textContent = text;
    messageBox.className = success ? 'notification is-success' : 'notification is-danger';
}

// Όταν πατηθεί ένα κουμπί δανεισμού
const loanButtons = document.querySelectorAll('.loan-btn');

loanButtons.forEach(function (button) {
    button.addEventListener('click', async function () {
    const reservationId = button.dataset.reservationId;

        try {
            const response = await fetch('api/create_loan.php', {
            method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ reservation_id: reservationId })
            });

        const result = await response.json();

            showMessage(result.message, response.ok);

            // αν πέτυχε, ανανεωνουμε τη σελιδα
            if (response.ok) {
                setTimeout(function () {
                location.reload();
                }, 1000);
            }
        } catch (error) {
        showMessage('Σφάλμα σύνδεσης', false);
        }
    });
});
// Επιστροφη βιβλίου
document.querySelectorAll('.return-btn').forEach(function (button) {
    button.addEventListener('click', async function () {
        const loanId = button.dataset.loanId;

        try {
            const response = await fetch('api/return_loan.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ loan_id: loanId })
            });
            const result = await response.json();

            showMessage(result.message, response.ok);

            if (response.ok) {
                setTimeout(function () {
                    location.reload();
                }, 1000);
            }
        } catch (error) {
            showMessage('Σφάλμα σύνδεσης', false);
        }
    });
});