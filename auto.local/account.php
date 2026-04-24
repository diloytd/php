<?php
session_start();
require_once("./link.php");
$_SESSION['author'] = true;
$id = $_SESSION['id'];
$query = "SELECT * FROM profile WHERE id=$id";
$res = mysqli_query($link, $query);
$user = mysqli_fetch_assoc($res);
if (!empty($_POST['submit'])) {
  $name = $_POST['name'];
  $surname = $_POST['surname'];
  $newQuery = "UPDATE profile SET name='$name',surname='$surname' where id='$id'";
  mysqli_query($link, $newQuery);
  echo " данные изменены";
  echo "<div><a href='deleteAccount.php'>удалить аккаунт</a></div>";
} else {
  echo "заполните форму";
}
?>

<form action="" method="POST">
  <input name="name" placeholder="имя" value="<?= $user['name'] ?? '' ?>">
  <input name="surname" placeholder="фамилия" value="<?= $user['surname'] ?? '' ?>">
  <input type="submit" name="submit">
</form>