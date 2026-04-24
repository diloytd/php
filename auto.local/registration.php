<?php
session_start();
require_once('./link.php');
// $addColumn = "ALTER TABLE logins DROP salt";//ALTER TABLE имя_таблицы DROP COLUMN имя_столбца;
// mysqli_query($link, $addColumn);
$errors = [];
// $i = 0;
// $salt = '';
// while ($i <= 8) {
//     $salt .= chr(mt_rand(33, 126));
//     $i++;
// }
if (!empty($_POST['loginReg']) and !empty($_POST['passwordReg']) and !empty($_POST['confirm'])) {
    if ($_POST['passwordReg'] == $_POST['confirm']) {
        $log = $_POST['loginReg'];
        //$pass = md5($salt . $_POST['passwordReg']);
        $pass = password_hash($_POST['passwordReg'], PASSWORD_DEFAULT);
        $email = !empty($_POST['emailReg']) ? "'" . $_POST['emailReg'] . "'" : "NULL";
        $birthday = !empty($_POST['birthday']) ? "'" . $_POST['birthday'] . "'"  : "NULL";
        
        $checkLog = preg_match('/^[A-Za-z0-9]{4,10}$/', "{$_POST['loginReg']}");
       if (!$checkLog) {
            $errors['checkLog'] = "допускаются в логине только цифры и буквы";
        }
        $checkPassword = preg_match('/^[A-Za-z0-9!"№;%:?*()]{6,12}$/', "{$_POST['passwordReg']}");
        if (!$checkPassword) {
            $errors['checkPassword'] = "пароль должен состоять от 6 до 12 символов";
        }
        $checkmail = preg_match('/^[A-Za-z0-9_.-]+@[a-z]+\.[a-z]+$/', "{$_POST['emailReg']}");
        if (!$checkmail) {
            $errors['checkmail'] = "неверная почта";
        }
        $checkBirthday = preg_match('/^\d{2}\.\d{2}\.\d{4}/', $_POST['birthday']);
        if (!$checkBirthday) {
            $errors['checkBirthday'] = "неверная дата";
        }
        $queryGetuser = "SELECT * FROM logins WHERE login='$log'";
        $res = mysqli_query($link, $queryGetuser);
        $user = mysqli_fetch_assoc($res);
        if (empty($user)) {
            if (!isset($errors['checkLog']) && !isset($errors['checkPassword']) ) {
                $query = "INSERT INTO logins (login, password, email, birthday, status, status_id) VALUES('$log', '$pass',  $email, $birthday, 'user', 1)";
                $res = mysqli_query($link, $query);
                $_SESSION['authorization'] = true;
            }
           
            header("Refresh: 2; url=index.php");
            mysqli_insert_id($link);
            $_SESSION['id'] = true;
        } else {
            echo  "логин занят";
        }
    } else {
        echo "пароль не сопадает";
    }
} else {
    echo "заполните все поля";
}



?>
<form action="" method="POST">
    <div><?php if (isset($errors['checkLog'])) echo $errors['checkLog']; ?></div>

    <input name="loginReg" placeholder="login">
    <div><?php if (isset($errors['checkPassword'])) echo $errors['checkPassword']; ?></div>
    <input name="passwordReg" placeholder="password" type="password">
    <input name="confirm" placeholder="password confirm" type="password">
  <!-- ///<div><?php /* if (isset($errors['checkmail'])) echo $errors['checkmail'];*/?></div>  -->
    <input type="email" placeholder="email" name="emailReg">
    <input type="date" placeholder="birthday" name="birthday">
    <select name="country">
        <option value="france">france</option>
        <option value="spain">spain</option>
        <option value="italy">italy</option>
        <select>
            <input type="submit">
</form>

<!-- 5 Модифицируйте ваш код так, чтобы, если логин или пароль вбиты некорректно, над соответствующим инпутом выводилось сообщение об этом. НЕ ПОЛУЧАЕТСЯ -->
<!-- $checkLog = preg_match('/^[A-Za-z0-9]{4,10}$/', "{$_POST['loginReg']}");
if (!$checkLog) {
$errors['checkLog'] = "допускаются в логине только цифры и буквы";
}
$checkPassword = preg_match('/^[A-Za-z0-9!"№;%:?*()]{6,12}$/', "$pass");
if (!$checkPassword) {
$errors['checkPassword'] = "пароль должен состоять от 6 до 12 символов" ;
}
$checkmail = preg_match('/^[A-Za-z0-9_-.]+@[a-z]+\.[a-z]+$/', "$email");
if (!$checkmail) {
$errors['checkmail'] = "неверная почта";
}

// if (empty($_POST['loginReg']) || empty($_POST['passwordReg'])) {
// echo "заполните все поля";
// die();
// } -->