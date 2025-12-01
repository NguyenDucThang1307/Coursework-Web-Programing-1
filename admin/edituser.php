<?php
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';

try {
    if (isset($_POST['name'])) {

        updateUser($pdo, $_POST['id'], $_POST['name'], $_POST['email']);
        header('location: user.php');

    } else {

        $user = getUser($pdo, $_GET['id']);

        $title = 'Edit User';

        ob_start();
        include '../templates/edituser.html.php';
        $output = ob_get_clean();
    }
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Error editing user: ' . $e->getMessage();
}

include '../templates/admin_layout.html.php';
?>
