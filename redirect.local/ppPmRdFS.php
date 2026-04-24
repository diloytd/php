<?php
session_start();
require_once("link.php");
$error = [];
if (isset($_POST['name']) && isset($_POST['age']) && isset($_POST['salary'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $salary = $_POST['salary'];
    if (strlen($name) > 20 || preg_match('/\d/', $name)) {
        $error[] = "misname";
    }
    if (!is_numeric(($age)) || !is_numeric($salary)) {
        $error[] = "enter only number";
    }
    if (count($error) == 0) {
        $query = "INSERT into test(name, age,salary) values('$name', $age, $salary)";
        mysqli_query($link, $query);
        $_SESSION["status"] = "success";
        header("Location:ppPmRdFS.php");
        die();
    }
}
?>
<form method="POST" action="">
    <input name="name" type="text" value="<?php echo htmlspecialchars($_POST['name'] ?? null)?>">
    <input name="age" type="number"value="<?php echo $_POST['age'] ?? null?>">
    <input name=salary type="text"value="<?php echo $_POST['salary'] ?? null?>">
    <input type="submit">
</form>


<?php
if (isset($_SESSION['status'])) {
    echo $_SESSION['status'];
    unset($_SESSION['status']);
}
?>