<?php
session_start();
$page = "page.php";
// header("Location: $page");
// die();
// include "ppPmRdIns.php";
//header("Location: action.php");
//include "ppPmRdSWP.php";
//include "ppPmRdFM.php";
include "ppPmRdFS.php";
if(isset($_SESSION['flash'])){
        echo "Всего сообщений: " . count($_SESSION['flash']) . "<br>";
foreach($_SESSION['flash'] as $elem) {
        echo $elem . "<br>";
         }
         $_SESSION['flash'] = [];

 } else {
    echo "nothing";
 }

if(isset($_GET['success'])) {
    echo "всё успешно &#9989" ;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   <a href="action.php">link</a>
    <a href="ppPmRdFMA.php">link to get array of sessions</a>
</body>
</html>
