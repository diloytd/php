<?php
require_once ("./database/database.php");
//Выберите юзеров в возрасте от 25 (не включительно) до 28 лет (включительно).
// $query = "SELECT * FROM users WHERE age > 25  AND age <= 28";
// $res = mysqli_query($link, $query);
// for($users = []; $arr = mysqli_fetch_assoc($res); $users[]= $arr);
// print_r($users);

// //Выберите юзера user1.
// $query1 = "SELECT * FROM users WHERE name = 'user1'";
// $res1 = mysqli_query($link, $query1);
// for($users1 = []; $arr = mysqli_fetch_assoc($res1); $users1[]= $arr);
// print_r($users1);

//Выберите юзеров user1 и user2.
// $query2 = "SELECT * FROM users WHERE name = 'user1'  ||  name = 'user2'";
// $res2 = mysqli_query($link, $query2);
// for($users2 = []; $arr = mysqli_fetch_assoc($res2); $users2[]= $arr);
// print_r($users2);

//Выберите всех юзеров в возрасте 27 лет или с зарплатой 1000.
// $query = "SELECT * FROM users WHERE age=27 OR salary=1000";
// $res3 = mysqli_query($link, $query);
// $user3 = [];
// while($ageSalary = mysqli_fetch_assoc($res3)){
//    $user3[] = $ageSalary;
// }
// echo "здесь будет 27 лет и 1000 ";
// print_r($user3);
?>