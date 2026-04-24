<form action="" method="GET">
    <select name="country">
        <option value="1">Country 1</option>
        <option value="2">Country 2</option>
        <option value="3">Country 3</option>
        <option value="4">Country 4</option>
        <option value="5">Country 5</option>
    </select>
    <input type="submit">
</form>

<?php
if(isset($_GET['country']))
	echo ($_GET['country']);
?>