<?php
    $pass = '';
    $host = 'MySQL-8.4';
    $user = 'root';
    $name = 'mydb';
    $link = mysqli_connect($host,$user,$pass,$name, 3306);
    mysqli_query($link, "SET NAMES 'utf8'");
    
    

?>