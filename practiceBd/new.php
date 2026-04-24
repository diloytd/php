<hr>
<form method="POST" action="">
    <input type="text" name="name" placeholder="Введите имя" value="<?= !empty($_POST['name']) ?  $_POST['name'] : "" ?>"><br>
    <input type="number" name="age" placeholder="Введите возраст"
    value="<?= !empty($_POST['age']) ?  $_POST['age'] : "" ?>"><br>
    <input type="number" name="salary" placeholder="Введите зарплату"
    value="<?= isset($_POST['salary']) ?  $_POST['salary'] : "" ?>"><br>
    <input type="submit">
</form>
<hr>

<?php
require_once("connect.php");
if(isset($_POST['name']) && isset($_POST['age']) && isset($_POST['salary']) ) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $salary = $_POST['salary'];
    echo gettype($name);
    $query = "INSERT INTO test (name, age, salary) VALUES ('$name', $age, $salary)";
     mysqli_query($link, $query);
}
?>