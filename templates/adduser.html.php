<form action="" method="post" onsubmit="return validateForm()">

    <label for="name">Enter User Name:</label>
    <input type="text" name="name" id="name" required>

    <label for="email">Enter Email Address:</label>
    <input type="email" name="email" id="email" required>
    <br>
    <br>
    <input type="submit" name="submit" value="Add">
</form>

<script>
    function validateForm() {
        var name = document.getElementById("name").value.trim();
        var email = document.getElementById("email").value.trim();

        if (name === "" || email === "") {
            alert("Please fill all required fields.");
            return false;
        }
        return true;
    }
</script>
