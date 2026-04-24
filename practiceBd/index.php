<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    require_once("connect.php");
    include "ppPmDPOF.php";
    include "ppPmDPDR.php";
    include "new.php";
    include "ppPmDPDA.php";
    
    $query = "SELECT id,name, age, salary FROM test";
    $res = mysqli_query($link, $query);
    $followers = [];
    while($row = mysqli_fetch_assoc($res)) {
        $followers [] = $row;
    };
    echo "<ul>";
    foreach($followers  as $user) {
        echo "<li><a href='ppPmDPDV.php?id={$user['id']}'>{$user['name']}</a></li>";
     }
     echo "</ul>";

     echo "<ul>";
    foreach($followers  as $user) {
        echo "<li><a href='edit.php?id={$user['id']}'>{$user['name']}</a></li>";
     }
     echo "</ul>";
    ?>

</body>
</html>