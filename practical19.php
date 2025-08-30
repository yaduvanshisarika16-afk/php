<!DOCTYPE html>
<html>
<head>
    <title>Student Marksheet</title>
    <style>
        table {
            border-collapse: collapse;
            width: 50%;
            text-align: center;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
        }
        h2 {
            text-align: center;
        }
    </style>
</head>
<body>
    <?php
        $name = "XYZ";

        // Subjects marks
        $marks = [
            "Sub1" => 40,
            "Sub2" => 30,
            "Sub3" => 45,
            "Sub4" => 48,
            "Sub5" => 34
        ];

        $maxMarks = 50;
        $totalMax = $maxMarks * count($marks);
        $totalObtained = array_sum($marks);
        $percentage = ($totalObtained / $totalMax) * 100;

        // Result condition
        if ($percentage >= 75) {
            $result = "Passed with Distinction";
        } elseif ($percentage >= 40) {
            $result = "Passed";
        } else {
            $result = "Failed";
        }
    ?>

    <h2>Name : <?= $name ?></h2>
    <table align="center">
        <tr>
            <th>Subject Name</th>
            <th>Max Marks</th>
            <th>Obtained Marks</th>
        </tr>

        <?php foreach($marks as $sub => $mark): ?>
            <tr>
                <td><?= $sub ?></td>
                <td><?= $maxMarks ?></td>
                <td><?= $mark ?></td>
            </tr>
        <?php endforeach; ?>

        <tr>
            <td><b>Total</b></td>
            <td><b><?= $totalMax ?></b></td>
            <td><b><?= $totalObtained ?></b></td>
        </tr>
        <tr>
            <td><b>Percentage</b></td>
            <td colspan="2"><?= number_format($percentage, 2) ?>%</td>
        </tr>
        <tr>
            <td><b>Result</b></td>
            <td colspan="2"><?= $result ?></td>
        </tr>
    </table>
</body>
</html>
