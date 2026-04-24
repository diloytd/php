<?php
require_once('./link.php');
$queryAddColumn = "ALTER TABLE logins  ADD  status VARCHAR(32)";
mysqli_query($link, $queryAddColumn);