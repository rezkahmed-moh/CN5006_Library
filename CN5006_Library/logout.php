<?php


require_once __DIR__ . '/includes/auth.php';

start_app_session();

// διαγραφη ολων των δεδομενων του session
$_SESSION = [];
session_destroy();

// επιστροφη στη δημοσια αρχικη σελιδα
header('Location: index.php');
exit;