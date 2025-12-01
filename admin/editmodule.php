<?php
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';

try {
    if (isset($_POST['modulename'])) {

        updateModule($pdo, $_POST['id'], $_POST['modulename']);
        header('location: module.php');

    } else {

        $module = getModule($pdo, $_GET['id']);

        $title = 'Edit Module';

        ob_start();
        include '../templates/editmodule.html.php';
        $output = ob_get_clean();
    }
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Error editing module: ' . $e->getMessage();
}

include '../templates/admin_layout.html.php';
?>
