<?php
session_start();
$_SESSION['authorization'] = NULL;
header("Refresh: 2;url=login.php ");
?>