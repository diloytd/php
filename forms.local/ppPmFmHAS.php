<?php
if(empty($_GET)) {
?>
    <form action="" method="GET">
        <input type="text" name="name" placeholder="name">
        <input type="text" name="surname" placeholder="surname">
        <input type="text" name="patronymic" placeholder="patronymic">
        <input type="submit" sub name="btn" value="send">
    </form>


<?php } else {  ?>
    <h2 style="text-align: center; margin: 50px auto;color:blue;">   Welcome my dear 
        <?php echo "{$_GET["name"]} $_GET[patronymic]" ?> </h2>
 <?php } ?>   