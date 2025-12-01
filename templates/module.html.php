<a class="btn-add" href="addmodule.php">Add Module</a>
<p><?=$totalModules?> modules are registered.</p>

<?php foreach($modules as $module): ?>
    <blockquote>
        <strong><em><?=htmlspecialchars($module['modulename'], ENT_QUOTES, 'UTF-8')?></em></strong>

        <form class="action-buttons" action="deletemodule.php" method="post">
            <input type="hidden" name="id" value="<?=$module['id']?>">

            <a class="btn-edit" href="editmodule.php?id=<?=$module['id']?>">Edit</a>

            <input class="btn-delete" type="submit" value="Delete">
        </form>
    </blockquote>
<?php endforeach; ?>
