<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $days = array("Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday");
    $days[0] = "Sunday";
    $days[1] = "Monday";
    $days[2] = "Tuesday";
    $days[3] = "Wednesday";
    $days[4] = "Thursday";
    $days[5] = "Friday";
    $days[6] = "Saturday";
    $days[7] = "Flipperdag";

    echo "<br/>";

    echo "Het aantal dagen in een week is: " . count($days) . "<br/>";
    echo "<br/>";
    foreach ($days as $day)
        {
            echo $day . "<br/>";
        }
    
    
    ?>
</body>
</html>