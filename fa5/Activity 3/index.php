<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Favorite Colors</title>
    <link rel="stylesheet" href="style3.css">
</head>
<body>

<div class="container">
    <h2>Enter Your Favorite Colors</h2>

    <form action="colors.php" method="POST">
        <label>Favorite Color 1:</label>
        <input type="text" name="color1" required>

        <label>Favorite Color 2:</label>
        <input type="text" name="color2" required>

        <label>Favorite Color 3:</label>
        <input type="text" name="color3" required>

        <label>Favorite Color 4:</label>
        <input type="text" name="color4" required>

        <label>Favorite Color 5:</label>
        <input type="text" name="color5" required>

        <button type="submit">Send Colors</button>
    </form>
</div>

</body>
</html>