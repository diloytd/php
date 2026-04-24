<?php
$host = "MySQL-8.4";
$user = "root";
$password = "";
$name = "mydb";
$link = mysqli_connect($host,$user,$password,$name);
mysqli_query($link, "SET NAMES 'utf8'");
?>