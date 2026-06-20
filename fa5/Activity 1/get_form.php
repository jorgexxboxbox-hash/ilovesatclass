<!DOCTYPE html>
<html>
<head>
    <title>Personal Info Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Enter Personal Information</h2>

    <form action="post_form.php" method="POST">
        <label>First Name:</label>
        <input type="text" name="firstname" required>

        <label>Middle Name:</label>
        <input type="text" name="middlename" required>

        <label>Last Name:</label>
        <input type="text" name="lastname" required>

        <label>Date of Birth:</label>
        <input type="text" name="dob" required>

        <label>Address:</label>
        <textarea name="address" required></textarea>

        <button type="submit">Submit</button>
    </form>
</div>

</body>
</html>
