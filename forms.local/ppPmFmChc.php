<form action="" method="GET">
	<input type="checkbox" name="flag" >
	<input name="name">
	<input type="submit">
</form>

<?php
    
    if(isset($_GET['flag']) && $_GET['flag'] == 'on') {
        echo "hello {$_GET['name']}";
    } elseif (empty($_GET['flag']) && !empty($_GET['name'])) {
        echo "bye {$_GET['name']}";
    } else {
        return null;
    }
?>