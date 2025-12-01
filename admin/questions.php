<?php
require "login/check.php";
try{
    include '../includes/DatabaseConnection.php';
    include '../includes/DatabaseFunctions.php';

    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit = 3;
    $offset = ($page - 1) * $limit;

    if ($search) {

        $questions = searchQuestions($pdo, $search, $limit, $offset);
        $countQuestions = countSearchQuestions($pdo, $search);
        $totalPages = ceil($countQuestions / $limit);
    } else {
        
        $questions = fetchQuestions($pdo, $limit, $offset);
        $totalQuestions = totalQuestions($pdo);
        $totalPages = ceil($totalQuestions / $limit);
    }

    $title = 'Question List';
    ob_start();
    include '../templates/admin_questions.html.php';
    $output = ob_get_clean();
} catch(PDOException $e){
    $title = 'An error has occured';
    $output = 'Database error: ' . $e->getMessage();
}
include '../templates/admin_layout.html.php';
?>