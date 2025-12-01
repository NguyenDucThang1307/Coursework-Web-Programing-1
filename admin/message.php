<?php
try{
    include '../includes/DatabaseConnection.php';
    include '../includes/DatabaseFunctions.php';

    $messages = allMessages($pdo);
    $title = 'Message List';
    $totalMessages = totalMessages($pdo);

    ob_start();
    include '../templates/message.html.php';
    $output = ob_get_clean();
} catch(PDOException $e){
    $title = 'An error has occured';
    $output = 'Database error: ' . $e->getMessage();
}
include '../templates/admin_layout.html.php';
?>