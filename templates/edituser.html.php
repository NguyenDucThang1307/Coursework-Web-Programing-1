<form action="" method="post">
    <input type="hidden" name="id" value="<?= $user['id']; ?>">

    <label for="name">Edit Name:</label>
    <input type="text" name="name" id="name" value="<?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?>" required>

    <label for="email">Edit Email:</label>
    <input type="email" name="email" id="email" value="<?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>" required>
    <br>
    <br>
    <input type="submit" name="submit" value="Save">
</form>
