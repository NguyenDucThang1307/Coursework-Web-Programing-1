<form action="" method="post" onsubmit="return validateForm()">
    <?php if (isset($successMessage) && $successMessage != ''): ?>
        <div class="success-message"><?php echo $successMessage; ?></div>
    <?php endif; ?>
    
    <label for="messagetext">Type your message here:</label>
    <textarea name="messagetext" rows="2" cols="40" id="messagetext" required></textarea>
    
    <input type="submit" name="submit" value="Send">
</form>

<script>
    function validateForm() {
        var messageText = document.getElementById("messagetext").value.trim();
        
        if (messageText === "") {
            alert("Please enter a message.");
            return false;
        }
        return true;
    }
</script>
