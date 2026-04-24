<?php
// Если форма отправлена
if (isset($_POST['login']) && isset($_POST['password'])) {
    require_once("link.php");
    $login = $_POST['login'];
    $password = $_POST['password'];
    $query = "SELECT * FROM logins WHERE login='$login' AND password='$password'";
    $res = mysqli_query($link, $query);
    $user = mysqli_fetch_assoc($res);
    if (!empty($user)) {
        $_SESSION['success'] = "авторизация прошла успешно";
        $_SESSION['auth'] = true; // флаг, что пользователь авторизован
    } else {
        $_SESSION['error'] = "ошибка в логине или в пароле";
        $_SESSION['auth'] = false; // неавторизован
    }
    header('Location: index.php');
    exit();
}
// Показываем форму ТОЛЬКО если пользователь НЕ авторизован
if (!isset($_SESSION['auth']) || $_SESSION['auth'] !== true) {
?>
    <form action="" method="POST">
        <input type="text" name="login" placeholder="логин">
        <input type="password" name="password" placeholder="пароль">
        <input type="submit">
    </form>
<?php
}
?>