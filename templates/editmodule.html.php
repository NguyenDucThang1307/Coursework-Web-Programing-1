<form action="" method="post">
    <input type="hidden" name="id" value="<?= $module['id']; ?>">

    <label for="modulename">Edit Module Name:</label>
    <input type="text" name="modulename" id="modulename" 
           value="<?= htmlspecialchars($module['modulename'], ENT_QUOTES, 'UTF-8') ?>" required>

    <input type="submit" name="submit" value="Save">
</form>
