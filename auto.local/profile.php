<?php
session_start();
require_once("./link.php");

$id = $_GET['id'];
$queryGetUser = "SELECT * FROM profile WHERE id = $id";
$res = mysqli_query($link, $queryGetUser);
$person = mysqli_fetch_assoc($res);
$arr = array_filter($person, function ($v, $k) {
    return $k != 'password';
}, ARRAY_FILTER_USE_BOTH);
foreach ($arr as $key => $e) {
    echo "<ul>";
    if ($key == 'birthday' && $e !== NULL) {
        $diff = time() - strtotime($arr['birthday']);
        $old  =  floor($diff / (365 * 24 * 60 * 60));
        echo "<li>Возраст:$old</li></ul>";
    }
    echo
    "<li>$key:$e</li></ul>";
    //echo "</ul>";
}
