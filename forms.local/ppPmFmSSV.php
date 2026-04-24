<form action="" method="GET">
    <select name="country">
        <option value="1"
            <?php if (!empty($_GET['country']) && $_GET['country'] == "1") echo "selected"; ?>>Country 1</option>
        <option value="2"
            <?php if (!empty($_GET['country']) && $_GET['country'] == "2 ") echo "selected"; ?>>Country 2</option>
        <option value="3" <?php if (!empty($_GET['country']) && $_GET['country'] == "3") echo "selected"; ?>>Country 3</option>

    </select>
    <input type="submit">
</form>

<?php
if (isset($_GET['country']))
    echo ($_GET['country']);
?>