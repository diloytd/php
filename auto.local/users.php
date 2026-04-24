<?php
require_once("./link.php");
$query = "SELECT * FROM profile";
$res = mysqli_query($link, $query);
for($users = []; $row = mysqli_fetch_assoc($res);$users[] = $row);
print_r($users);
foreach($users as $user) {
    
    echo "<a href='profile.php?id={$user['id']}'>". $user['login'] . "</a><br>";
    // foreach($user as $key => $elem){
    //     echo "<a>$</a>"
    // }
   
}
?>