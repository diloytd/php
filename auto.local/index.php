<?php
session_start();
//include("ppPmAuAt.php");
include("login.php");
//   if (isset($_SESSION['flag'])) {
// 	$flag = $_SESSION['flag'];

// var_dump($flag);
//   }
// 	//unset($_SESSION['flag']); 

//     if($flag !== true) {
//         if (isset($_SESSION['success'])) {
// 	echo $_SESSION['success'];
// 	unset($_SESSION['success']);
// } 
//     }
echo "auth = " . ($_SESSION['authorization'] ?? 'не установлена');
echo "строка 19 " . password_hash('12345', PASSWORD_DEFAULT);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <p>общий текст</p>
    <?php
    if (!empty($_SESSION['authorization']) and $_SESSION['authorization'] == true) {
        echo "<p>секретный текст
</p>";
    } else {
        echo "<p>Пожалуйста, авторизуйтесь на странице login.php</p>";
    }
    ?>
    <ul>
        <li><a href="4.php">4.php</a></li>
        <li><a href="2.php">2.php</a></li>
        <li><a href="3.php">3.php</a></li>
        <li><a href="registration.php">регистрация</a></li>
        <li><a href="ppPmAuPf.php">Регистрация для профиля</a></li>
        <li><a href="authorization.php">Авторизация для профиля</a></li>
        <li><a href="login.php">вход</a></li>
        <li><a href="logout.php">выход</a></li>
        <li><a href="users.php">все пользователи</a></li>
    </ul>
</body>

</html>