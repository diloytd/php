<form action="" method="GET">
    
    <input type="radio" name="sex" value="man">
    <span>Man</span>
    <input type="radio" name="sex" value="woman" checked>
    <span>Woman</span>
    <input type="submit">
</form>

<?php
if(isset($_GET['sex'])){
    echo $_GET['sex'];

}
?>