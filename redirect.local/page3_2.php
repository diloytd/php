<?php
session_start();
$_SESSION['flash'][] = "sms two";
header("Location: index.php");
?>