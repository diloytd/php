<?php
session_start();
require_once("./link.php");
$id = $_SESSION['id'];
$query = "SELECT * FROM profile WHERE id=$id";
$res = mysqli_query($link, $query);
$user = mysqli_fetch_assoc($res);
$hash = $user['password'];
$password = $_POST['password'];
if (password_verify($password, $hash)) {
    $delQuery = "DELETE FROM profile WHERE id=$id";
    mysqli_query($link, $delQuery);
    echo "аккаунт удален";
}
?>
<form action="" method="POST">
    <input name="password" type="password">
    <input type="submit" name="submit">
</form>