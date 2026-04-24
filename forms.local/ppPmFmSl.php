<form action="" method="GET">
    <select name="country">
        <option>Country 1</option>
        <option>Country 2</option>
        <option>Country 3</option>
        <option>Country 4</option>
        <option>Country 5</option>
    </select>
    <input type="submit">
</form>

<?php
if(isset($_GET['country']))
	echo ($_GET['country']);
?>
