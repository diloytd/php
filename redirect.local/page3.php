<?php
session_start();
$_SESSION['flash'][] = "sms one";
header("Location: page3_2.php");
?>