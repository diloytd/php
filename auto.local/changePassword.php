<?php
session_start();
require_once("./link.php");
$id = $_SESSION['id'];
$query = "SELECT * FROM PROFILE WHERE id=$id";
$res = mysqli_query($link, $query);
$user = mysqli_fetch_assoc($res);
$hash = $user['password'];
$oldPassword = $_POST['old_password'];
$newPassword = $_POST['new_password'];
if (password_verify($oldPassword, $hash)) {
    if ($oldPassword == $newPassword) {
        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
        //$query = "UPDATE users SET password='$newPasswordHash' WHERE id='$id'";
        $query = "UPDATE profile SET password='$newHash' WHERE id=$id";
        mysqli_query($link, $query);
    } else {
        echo "пароли не совпадают";
    }
}
?>

<form action="" method="POST">
    <input name="old_password" type="password">
    <input name="new_password" type="password">
    <input type="submit" name="submit">
</form>