// Βασισμένο στο υλικό του μαθήματος CN5006 (Εβδομάδα 7)

const messageBox = document.getElementById('message');
const form = document.getElementById('add-book-form');

// Εμφάνιση μηνύματος (πράσινο για επιτυχία, κόκκινο για σφάλμα)
function showMessage(text, success) {
messageBox.textContent = text;
    messageBox.className = success ? 'notification is-success' : 'notification is-danger';
}

// Όταν στέλνεται η φόρμα
form.addEventListener('submit', async function (event) {
    // Σταματάμε την κανονική αποστολή της φόρμας
    event.preventDefault();

    const book = {
        book_id: document.getElementById('book-id').value,
        title: document.getElementById('title').value,
        author: document.getElementById('author').value,
        isbn: document.getElementById('isbn').value,
        copies: document.getElementById('copies').value
    };

    // αν υπάρχει id κανουμε ενημερωση, αλλιως προσθηκη
    const url = book.book_id ? 'api/update_book.php' : 'api/add_book.php';

    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(book)
        });

        const result = await response.json();

        showMessage(result.message, response.ok);

        // Αν πετυχε, ανανεωνουμε τη σελιδα για να φανει η αλλαγη
        if (response.ok) {
            setTimeout(function () {
                location.reload();
            }, 1000);
        }
    } catch (error) {
        showMessage('Σφάλμα σύνδεσης', false);
    }
});
// Όταν πατηθεί ένα κουμπί διαγραφής
const deleteButtons = document.querySelectorAll('.delete-btn');

deleteButtons.forEach(function (button) {
button.addEventListener('click', async function () {
    const bookId = button.dataset.bookId;

        // Ζητάμε επιβεβαίωση πριν τη διαγραφή
        if (!confirm('Να διαγραφεί το βιβλίο;')) {
        return;
        }

    try {
        const response = await fetch('api/delete_book.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ book_id: bookId })
        });

        const result = await response.json();

    showMessage(result.message, response.ok);

            // Αν πέτυχε, ανανεώνουμε τη σελίδα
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
// οταν πατηθει ενα κουμπι επεξεργασιας
const editButtons = document.querySelectorAll('.edit-btn');

editButtons.forEach(function (button) {
    button.addEventListener('click', function () {
        // Γεμίζουμε τη φόρμα με τα στοιχεία του βιβλίου
        document.getElementById('book-id').value = button.dataset.bookId;
        document.getElementById('title').value = button.dataset.title;
        document.getElementById('author').value = button.dataset.author;
        document.getElementById('isbn').value = button.dataset.isbn;
        document.getElementById('copies').value = button.dataset.copies;

        // ανεβαίνουμε στη φορμα
        form.scrollIntoView();
    });
});