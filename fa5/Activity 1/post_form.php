<!DOCTYPE html>
<html>
<head>
    <title>Submitted Information</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Submitted Information</h2>

    <div class="output">
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            echo "First Name: " . htmlspecialchars($_POST['firstname']) . "<br>";
            echo "Middle Name: " . htmlspecialchars($_POST['middlename']) . "<br>";
            echo "Last Name: " . htmlspecialchars($_POST['lastname']) . "<br>";
            echo "Date of Birth: " . htmlspecialchars($_POST['dob']) . "<br>";
            echo "Address: " . htmlspecialchars($_POST['address']) . "<br>";

        } else {
            echo "No data submitted.";
        }
        ?>
    </div>

    <br>
    <a href="get_form.php">
        <button>Go Back</button>
    </a>

</div>

</body>
</html>