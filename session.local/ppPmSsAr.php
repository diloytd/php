<?php
if(!empty($_GET)){
    $_SESSION['data'] = $_GET;
    
}
?>

<form method="GET">
    <input type="text" name="nam" placeholder="name">
    <input type="text" name="salary" placeholder="salary">
    <input type="text" name="job" placeholder="job">
    <input type="submit">
</form>
<a href = "ppPmSsAr2.php"> получить данные о пользователе </a>