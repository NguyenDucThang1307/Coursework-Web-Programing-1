<a class="btn-add" href="adduser.php">Add User</a>

<p><?=$totalUsers?> users are registered.</p>

<?php foreach($users as $user): ?>
    <blockquote>
        <strong><em><?=htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8')?></em></strong>
        <br />Email: <?=htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8')?>

        <form class="action-buttons" action="deleteuser.php" method="post">
            <input type="hidden" name="id" value="<?=$user['id']?>">

            <a class="btn-edit" href="edituser.php?id=<?=$user['id']?>">Edit</a>

            <input class="btn-delete" type="submit" value="Delete">
        </form>
    </blockquote>
<?php endforeach; ?>
