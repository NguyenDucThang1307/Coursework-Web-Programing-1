<form action="" method="post">
    <input type="hidden" name="id" value="<?= $question['id']; ?>">
    <label for="text">Edit your question here:</label>
    <textarea name="text" rows="3" cols="40"><?= $question['text'] ?></textarea>

    <label for='user'>Select a User:</label>
    <select id="user" name="userid" required>
        <option value="<?=$user['id']?>">Current:<?=$user['name']?></option>
        <?php foreach ($users as $user): ?>
            <option value="<?=htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8'); ?>">
            <?=htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8'); ?>
            </option>
            <?php endforeach;?>
    </select>
    
    <label for='module'>Select a Module:</label>
    <select id="module" name="moduleid" required>
        <option value="<?=$module['id']?>">Current:<?=$module['modulename']?></option>
        <?php foreach ($modules as $module): ?>
            <option value="<?=htmlspecialchars($module['id'], ENT_QUOTES, 'UTF-8'); ?>">
            <?=htmlspecialchars($module['modulename'], ENT_QUOTES, 'UTF-8'); ?>
            </option>
            <?php endforeach;?>
    </select>

    <p>
        <label for="current-image">Current Image:</label>
        <?php if (!empty($question['image'])): ?>
            <img id="current-image" src="../image/<?=htmlspecialchars($question['image'], ENT_QUOTES, 'UTF-8')?>" alt="<?= $question['image'] ?>" style="vertical-align:middle; height:100px; margin-left:10px;">
        <?php else: ?>
            <em>No image</em>
        <?php endif; ?>
    </p>

    <label for="text">Edit your image here:</label>
    <textarea name="image" rows="3" cols="40"><?= $question['image'] ?></textarea>
    <input type="submit" name="submit" value="Save">
</form>
