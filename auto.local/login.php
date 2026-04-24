<?php
session_start();
require_once("./link.php");

if (isset($_POST['loginOne']) and isset($_POST['passwordOne'])) {
    $login = $_POST['loginOne'];
    //$password = md5($_POST['passwordOne']);
    $query = "SELECT logins.* ,  statuses.name as status FROM logins LEFT JOIN statuses ON logins.status_id = statuses.id WHERE login='$login'";;
    $res = mysqli_query($link, $query);
    $user = mysqli_fetch_assoc($res);
    if (!empty($user)) {
        $hash = $user['password'];
        //ЗАДАЧА С СОЛЬЮ, КОТОРУЮ ЗАМЕНИЛИ НА ФУНКЦИЮ password_verify
        //$salt = $user['salt'];
        //$password = md5($salt . $_POST['passwordOne']);
        //ПРОВЕРКА ВВДЕННОГО ПАРОЛЯ И ХЭША
        if (password_verify($_POST['passwordOne'], $hash)) {


            //МЕНЯЕМ ПОЛЬЗОВАТ НА АВТОРИЗОВАННЫХ, ОПРЕДЕЛЯЕМ СТАТУС
            $_SESSION['authorization'] = true;
            $_SESSION['login'] = $user;
            $_SESSION['status'] = $user['status'];
            //ЕСЛИ АДМИН, ТО ПЕРЕХОДИТ НА СТРАНИЦУ ДЛЯ АДМИНОВ
            if ($user['status'] == "admin") {
                header("Location: admin.php");
            }
            echo "
               <div><a href='./1.php'>1.php</a></div>
    <div><a href='./2.php'>2.php</a></div>
    <div><a href='./3.php'>3.php</a></div>";
        } else {
            echo "некорректные данные";
        }
    } else {
        echo "пользователя не существует";
    }
}
?>

<form action="" method="POST">
    <input type="text" name="loginOne" placeholder="логин">
    <input type="password" name="passwordOne" placeholder="пароль">
    <input type="submit">
    <input type="submit">
</form>