<?php
if(isset($_GET['name']) and isset($_GET['surname']) and isset($_GET['patr'])){
    $_SESSION['name'] = $_GET['name'];
    $_SESSION['surname'] = $_GET['surname'];
    $_SESSION['patr'] = $_GET['patr'];
}
?>

<form method="GET">
    <input type="text" name="name" placeholder="name">
    <input type="text" name="surname" placeholder="surname">
    <input type="text" name="patr" placeholder="patr">
    <input type="submit">
</form>
<a href = "ppPmSsFr2.php"> получить данные из сессии</a>


