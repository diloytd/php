<?php
require_once("./database/database.php");
// mysqli_query($link, "TRUNCATE TABLE users");//здесь я удалила таблицу через DROP пришлось импортировать дамп
// $query = "INSERT INTO users  (name, age, salary) VALUES
// ('user1', 23, 400),
// ('user2', 25, 500),
// ('user3', 23, 500),
// ('user4', 30, 900),
// ('user5', 27, 500),
// ('user6', 28, 900)";
// mysqli_query($link, $query);

// //Юзеру с id 4 поставьте возраст 35 лет.
// $query1 = "UPDATE users SET age=35 WHERE id = 4";
// mysqli_query($link,$query1);

// //Всем, у кого зарплата 500, сделайте ее 700.
// $query3 = "UPDATE users SET salary=700 WHERE salary=500";
// mysqli_query($link, $query3);

// //Работникам с id больше 2 и меньше 5 включительно поставьте возраст 23.
// $query4 = "UPDATE users SET age=23 WHERE id > 2 AND id <=5";
// mysqli_query($link, $query4);

?>