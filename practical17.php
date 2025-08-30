<!DOCTYPE html>
<html>
<head>
    <title>Odd Numbers between 20 and 80</title>
</head>
<body>
    <h2>Odd Numbers between 20 and 80:</h2>
    <?php
    for ($i = 20; $i <= 80; $i++) {
        if ($i % 2 != 0) {  // odd check
            echo $i . " ";
        }
    }
    ?>
</body>
</html>
