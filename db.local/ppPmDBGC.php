<?php
require_once("./database/database.php");
//обновить таблицу для первого задания
$queryUpdate = "UPDATE users SET salary=300 WHERE id=1";
mysqli_query($link, $queryUpdate);



//Подсчитайте всех юзеров с зарплатой 300.
$query = "SELECT COUNT(*) as count FROM users WHERE salary = 300";
$res = mysqli_query($link, $query) or die(mysqli_error($link));
$task1 = mysqli_fetch_assoc($res);
echo "<hr>";
print_r($task1);


//Подсчитайте всех юзеров с зарплатой 300 или возрастом 23.
$query1 = "SELECT COUNT(*) as count FROM users WHERE salary=300 OR age=23";
$res1 = mysqli_query($link,$query1) or die(mysqli_error($link));
$task2 = mysqli_fetch_assoc($res1);
echo "<hr>";
print_r($task2);
?>