<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION['colors'] = [
        $_POST['color1'],
        $_POST['color2'],
        $_POST['color3'],
        $_POST['color4'],
        $_POST['color5']
    ];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Result Colors</title>
    <link rel="stylesheet" href="style3.css">
</head>
<body>

<div class="container">
    <h2>Your Favorite Colors</h2>

    <div class="gallery">
        <?php
        if (isset($_SESSION['colors'])) {

            foreach ($_SESSION['colors'] as $idx => $color) {

                $colorRaw = trim($color);
                $colorName = ucfirst(strtolower($colorRaw));
                $position = $idx + 1;
                $label = 'My Favorite Color ' . $position . ': ';

               
                $map = [
                    'red' => '#e50914',
                    'yellow' => '#FFD700',
                    'orange' => '#ff7f50',
                    'violet' => '#8a2be2',
                    'blue' => '#1e90ff',
                    'pink' => '#ff69b4',
                    'black' => '#000000',
                    'white' => '#ffffff',
                    'green' => '#4caf50'
                ];

                $key = strtolower($colorRaw);
                if (isset($map[$key])) {
                    $colorValue = $map[$key];
                } else {
                 
                    if (preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $colorRaw)) {
                        $colorValue = $colorRaw;
                    } else {
                        $colorValue = '#ffffff';
                    }
                }

                // only set text color (no boxed background)
                $inlineStyle = 'color:' . $colorValue . ';';

                echo '<div class="item">';
                echo '<div class="caption">' . htmlspecialchars($label, ENT_QUOTES) . '</div>';
                echo '<div class="color-sample" style="' . htmlspecialchars($inlineStyle, ENT_QUOTES) . '">' . htmlspecialchars($colorName, ENT_QUOTES) . '</div>';
                echo '</div>';
            }

        } else {
            echo "<p>No colors found.</p>";
        }
        ?>
    </div>

    <br>
    <a href="index.php">
        <button>Go Back</button>
    </a>

</div>

</body>
</html>