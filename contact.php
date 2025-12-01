<?php
if (isset($_POST['messagetext'])) {
    try {
        include 'includes/DatabaseConnection.php';
        include 'includes/DatabaseFunctions.php';

        insertMessage($pdo, $_POST['messagetext']);

        $output = 'Your message has been successfully delivered!';
    } catch (PDOException $e) {
        $title = 'An error has occurred';
        $output = 'Database error: ' . $e->getMessage();
    }
} else {
    $successMessage = '';

    include 'includes/DatabaseConnection.php';
    include 'includes/DatabaseFunctions.php';

    $title = 'Add a new message';
    ob_start();
    include 'templates/contact.html.php';
    $output = ob_get_clean();
}

include 'templates/layout.html.php';
