<!DOCTYPE html>
<html>
<head>
    <title>Print Numbers 1 to 20 using Loops</title>
</head>
<body>
    <h2>1) Using for loop</h2>
    <?php
        for ($i = 1; $i <= 20; $i++) {
            echo $i . " ";
        }
    ?>

    <h2>2) Using while loop</h2>
    <?php
        $i = 1;
        while ($i <= 20) {
            echo $i . " ";
            $i++;
        }
    ?>

    <h2>3) Using do...while loop</h2>
    <?php
        $i = 1;
        do {
            echo $i . " ";
            $i++;
        } while ($i <= 20);
    ?>
</body>
</html>
