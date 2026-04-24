<form action="" method="GET">
    <input type="text" name="country" placeholder="country" value="<?= $_GET["country"] ?? null; ?>">
    <input type="text" name="city" placeholder="city">
    <input type="submit" name="btn" placeholder="send">
</form>

<?php
echo $_GET["country"] .  "</br>" .  $_GET["city"];
?>