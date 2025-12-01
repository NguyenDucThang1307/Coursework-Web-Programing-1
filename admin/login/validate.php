<?php
$ActualPassword = "123";
if ($_POST["password"] == $ActualPassword) {
    session_start();
    $_SESSION["Authorised"] = "Y";
    header("Location:../questions.php");
} else {
    header("Location:../../login.php");
    echo '<script>alert("Wrong Password")</script>';
}
