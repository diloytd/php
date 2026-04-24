<form action="" method="GET">
    <input type="radio" name="lang" value="fr" checked <?php 
    if(isset($_GET['lang']) && $_GET['lang'] == "fr") echo "checked" ?>
    >
    <span>Français</span>

    <input type="radio" name="lang" value="it" <?php 
    if(isset($_GET['lang']) && $_GET['lang'] == "it") echo "checked" ?>
    >
    <span>Italiano</span>

    <input type="radio" name="lang" value="es" <?php 
    if(isset($_GET['lang']) && $_GET['lang'] == "es") echo "checked" ?>
    >
    <span>Español</span>

    <input type="submit">

</form>

