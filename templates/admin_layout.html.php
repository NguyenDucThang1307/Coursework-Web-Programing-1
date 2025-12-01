<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../questions.css">
        <title><?=$title?></title>
    </head>
    <body>
        <header id="admin">
        <h1>Student Forum Admin Area<br />
        Manage questions, modules and users</h1></header>
        <nav>
            <ul>
                <!--<li><a href="index.php">Home</a></li>-->
                <li><a href="addquestion.php">Add a new question</a></li>
                <li><a href="questions.php">Question List</a></li>
                <li><a href="user.php">User</a></li>
                <li><a href="module.php">Module</a></li>
                <li><a href="message.php">Message</a></li>
                <li><a href="../questions.php">Public Site/Logout</a></li>
                
            </ul>
        </nav>
        <main>
            <?=$output?>
        </main>
        <footer>&copy; IJDB 2023</footer>
    </body>
</html>