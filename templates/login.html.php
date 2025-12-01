<form method="POST" action="admin/login/validate.php" onsubmit="return validateLoginForm()">

    <?php if (isset($errorMessage) && $errorMessage != ''): ?>
        <div class="error-message"><?php echo $errorMessage; ?></div>
    <?php endif; ?>

    <label for="password">Please enter the password to access admin page: (hint: 123)</label>
    <input type="password" name="password" id="password" size="40" required>
    <br>
    <br>
    <input type="submit" value="Login">
</form>

<script>
    function validateLoginForm() {
        var password = document.getElementById("password").value.trim();
        
        if (password === "") {
            alert("Please enter the password.");
            return false;
        }
        return true;
    }
</script>
