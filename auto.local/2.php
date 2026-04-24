<?php
session_start();
if(!empty($_SESSION['authorization'])){
    print_r($_SESSION['login']);
}
else {
    echo "<a href='login.php'>страница авторизации</a>";
}
?>