<!DOCTYPE html>
<html>
<head>
    <title>Cookies Activity</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>

<div class="container">

  <div class="top-bar">
        <a href="index.php" class="back-link">
            ← Back to Menu
        </a>
    </div>

<h2>Personal Information Cookies</h2>

<form method="post">

<table>

<tr>
<td>First Name:</td>
<td><input type="text" name="fname" required></td>
</tr>

<tr>
<td>Middle Name:</td>
<td><input type="text" name="mname" required></td>
</tr>

<tr>
<td>Last Name:</td>
<td><input type="text" name="lname" required></td>
</tr>

<tr>
<td colspan="2">
<input type="submit" name="submit" value="Create Cookies">
</td>
</tr>

</table>

</form>

<?php

if(isset($_POST['submit']))
{
    setcookie("firstname", $_POST['fname'], time()+10);
    setcookie("middlename", $_POST['mname'], time()+20);
    setcookie("lastname", $_POST['lname'], time()+30);

    echo "<div class='output'>";
    echo "Cookies Created! Refresh the page to see them.";
    echo "</div>";
}

?>

<div class="output">

<?php

if(isset($_COOKIE['firstname']))
    echo "First Name: ".$_COOKIE['firstname']."<br>";
else
    echo "First Name Cookie Expired<br>";

if(isset($_COOKIE['middlename']))
    echo "Middle Name: ".$_COOKIE['middlename']."<br>";
else
    echo "Middle Name Cookie Expired<br>";

if(isset($_COOKIE['lastname']))
    echo "Last Name: ".$_COOKIE['lastname']."<br>";
else
    echo "Last Name Cookie Expired<br>";

?>

</div>

</div>

</body>
</html>