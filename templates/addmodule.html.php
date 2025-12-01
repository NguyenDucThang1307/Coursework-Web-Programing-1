<form action="" method="post" onsubmit="return validateModuleForm()">
    <label for='modulename'>Module Name:</label>

    <input type="text" id="modulename" name="modulename" required>

    <input type="submit" name="submit" value="Add">
</form>

<script>
    function validateModuleForm() {
        var moduleName = document.getElementById("modulename").value.trim();
        var description = document.getElementById("description").value.trim();

        if (moduleName === "") {
            alert("Please enter a module name.");
            return false;
        }
        return true;
    }
</script>
