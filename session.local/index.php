<?php
session_start(); // ВСЕГДА ПЕРВОЕ, до любого HTML
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
    include "ppPmSsInr1.php";
    include "ppPmSsInr2.php";
    echo "<br>";
    include "ppPmSsOP.php";
    echo "<br>";
    include "ppPmSsRm.php";
    echo "<br>";
    include "ppPmSsFr1.php";
    echo "<br>";
    include "ppPmSsAr.php";
    ?>
    <a href="logout.php">удалить сессию</a>
</body>
</html>