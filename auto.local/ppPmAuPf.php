<?php
session_start();
require_once("link.php");
$error = [];
if(isset($_POST['loginProfile']) && isset($_POST['passwordProfile']) && isset($_POST['confirmProfile'])) {
    if($_POST['passwordProfile'] == $_POST['confirmProfile']) {
        $login = $_POST['loginProfile'];
        $password = password_hash($_POST['passwordProfile'], PASSWORD_DEFAULT);
        $name = $_POST['nameProfile'];
        $surname = $_POST['surnameProfile'];
        $patronomic = $_POST['patronomicProfile'] ? "'" . $_POST['patronomicProfile']  ."'" : "NULL";;
        $email= $_POST['emailProfile'] ? "'" . $_POST['emailProfile']  ."'" : "NULL";
        $birthday= $_POST['birthdayProfile'] ? "'" . $_POST['birthdayProfile']  ."'" : 'NULL';

        // ПРОВЕРКА ВВЕДЕННЫХ ЗНАЧЕНИЙ
        $checkLog = preg_match('/^[A-Za-z0-9]{4,10}$/', "{$_POST['loginProfile']}");
        if (!$checkLog) {
            $error['checkLog'] = "допускаются в логине только цифры и буквы";
        }
        $checkPassword = preg_match('/^[A-Za-z0-9!"№;%:?*()]{6,12}$/', "{$_POST['passwordProfile']}");
        if (!$checkPassword) {
            $error['checkPassword'] = "пароль должен состоять от 6 до 12 символов";
        }
        $checkname = preg_match('/[A-Za-zА-Яа-яЁё]+/', "{$_POST['nameProfile']}");
         $checksurname = preg_match('/[A-Za-zА-Яа-яЁё]+/', "{$_POST['surnameProfile']}");
         $checkpatronomic = preg_match('/[A-Za-zА-Яа-яЁё]+/', "{$_POST['patronomicProfile']}");
         if (!$checkname and !$checksurname and !$checkpatronomic) {
            $error['dates'] = "неверно имя, фамилия или отчество";
        }
        $checkmail = preg_match('/^[A-Za-z0-9_.-]+@[a-z]+\.[a-z]+$/', "{$_POST['emailProfile']}");
        if (!$checkmail) {
            $error['checkmail'] = "неверная почта";
        }
        $checkBirthday = preg_match('/^\d{2}\.\d{2}\.\d{4}/', $_POST['birthdayProfile']);
        if (!$checkBirthday) {
            $errors['checkBirthday'] = "неверная дата";
        }
        $query = "SELECT * FROM profile WHERE login = '$login'";
        $res = mysqli_query($link, $query);
        $user = mysqli_fetch_assoc($res);
        if(empty($user)) {
            $queryPost = "INSERT INTO profile (login, password, name, surname, patronomic, mail, birthday) VALUES('$login', '$password', '$name', '$surname', $patronomic, $email, $birthday)";
            mysqli_query($link, $queryPost);
            $_SESSION['author'] = true;
            $userId = mysqli_insert_id($link);
            $_SESSION['id'] =   $userId;
 } else {
    
 }

}


}
?>

<form action="" method="POST">
    <div><?php if (isset($errors['checkLog'])) echo $errors['checkLog']; ?></div>
    <input name="loginProfile" placeholder="login" type="text">
    <div><?php if (isset($errors['checkPassword'])) echo $errors['checkPassword']; ?></div>
    <input name="passwordProfile" placeholder="password" type="password">
    <input name="confirmProfile" placeholder="password confirm" type="password"><br>
    <input name="nameProfile" placeholder="name" type="text">
    <input name="surnameProfile" placeholder="surname" type="text">
    <input name="patronomicProfile" placeholder="patronomic" type="text">
    <input type="email" placeholder="email" name="emailProfile">
    <input type="date" placeholder="birthday" name="birthdayProfile">
    <input type="submit">
</form>
<div><a href="profile.php?id=<?php echo $userId ?> ">ссылка на профиль</a></div>

<!-- Пусть при регистрации мы спрашивали у пользователя логин, пароль, имя, отчество, фамилию, дату рождения. Выведите в профиле пользователя все эти данные, кроме пароля. -->