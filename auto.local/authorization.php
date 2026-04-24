<?php
session_start();
require_once('./link.php');
if(isset($_POST['log']) and isset($_POST['password'])) {
    $login = $_POST['log'];
    $password = $_POST['password'];
    $query = "SELECT * FROM profile WHERE login = '$login'";
    $res = mysqli_query($link,$query);
    $user = mysqli_fetch_assoc($res);
    if(!empty($user)) {
        $hash= $user['password'];
        if(password_verify($password, $hash)) {
           $_SESSION['author'] = true;
            $_SESSION['id'] = $user['id'];
            header("Refresh:3; url=account.php");
        }
 } else {
        echo "заполните данные";
    }
}
?>

<form action="" method="POST">
    <input type="text" name="log" placeholder="логин">
    <input type="password" name="password" placeholder="пароль">
    <input type="submit">
    
</form>