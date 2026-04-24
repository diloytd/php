<?php
require_once("./database/database.php");
$query = "INSERT INTO users (`id`, `name`, `age`, `salary`) VALUES
(1, 'user1', 23, 400),
(2, 'user2', 25, 500),
(3, 'user3', 23, 500),
(4, 'user4', 30, 900),
(5, 'user5', 27, 500),
(6, 'user6', 28, 900);";
mysqli_query($link,$query);

$query1 = "SELECT * FROM users ORDER BY salary";
mysqli_query($link, $query1);

$query2 = "SELECT * FROM users ORDER BY salary DESC";
mysqli_query($link, $query2);

//Достаньте юзеров с зарплатой 500 и отсортируйте их по возрасту.
$query3 = "SELECT * FROM users WHERE salary=500  ORDER BY salary";
mysqli_query($link, $query3);


?>