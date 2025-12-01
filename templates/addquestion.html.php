<form action="" method="post" onsubmit="return validateForm()">
    <label for='text'>Type your question here:</label>
    <textarea name="text" rows="2" cols="40" id="text" required></textarea>

    <label for='user'>Select a User:</label>
    <select id="user" name="userid" required>
        <option value="">User</option>
        <?php foreach ($users as $user): ?>
            <option value="<?=htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8'); ?>">
            <?=htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8'); ?>
            </option>
            <?php endforeach;?>
    </select>
    
    <label for='module'>Select a Module:</label>
    <select id="module" name="moduleid" required>
        <option value="">Module</option>
        <?php foreach ($modules as $module): ?>
            <option value="<?=htmlspecialchars($module['id'], ENT_QUOTES, 'UTF-8'); ?>">
            <?=htmlspecialchars($module['modulename'], ENT_QUOTES, 'UTF-8'); ?>
            </option>
            <?php endforeach;?>
    </select>

    <label for='image'>Type your image here: (ex: pic1, pic2, pic3, pic4)</label>
    <textarea name="image" rows="2" cols="40"></textarea>

    <!--select id="image" name="image">
        <option value="pic1.jpg">pic1</option>
        <option value="pic2.jpg">pic2</option>
        <option value="pic3.jpg">pic3</option>
        <option value="pic4.jpg">pic4</option>
    </select-->
    <input type="submit" name="submit" value="Add">
</form>
<script>
    function validateForm() {
        var messageText = document.getElementById("text").value.trim();
        
        if (messageText === "") {
            alert("Please enter a question.");
            return false;
        }
        return true;
    }
</script>
