<?php
require_once("./database/database.php");
$query = "SELECT * FROM users LIMIT 4";
$res = mysqli_query($link, $query);
for($users = []; $row = mysqli_fetch_assoc($res); $users[] = $row);
print_r($users);

//Получите юзеров со второго, 3 штуки.
$query1 = "SELECT * FROM users LIMIT 1,3";
$res1 = mysqli_query($link, $query1);
for($users1 = []; $row1 = mysqli_fetch_assoc($res1); $users1[]= $row1);
echo "<hr>";
print_r($users1);

//Отсортируйте юзеров по возрастанию зарплаты и получите первых 3 работника из результата сортировки.
$query2 = "SELECT * FROM users ORDER BY salary LIMIT 3";
$res3 = mysqli_query($link, $query2);
$users3 = [];
while($row = mysqli_fetch_assoc($res3)) {
$users3[] = $row;
}
echo "<hr>";
print_r($users3);
?>