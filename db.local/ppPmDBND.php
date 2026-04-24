<?php
require_once('./database/database.php');
$query = "DELETE FROM users WHERE age=23";
mysqli_query($link, $query);

$query1 = "DELETE FROM users";
mysqli_query($link, $query1);
?>