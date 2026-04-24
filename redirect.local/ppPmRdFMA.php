<?php
session_start();
	$_SESSION['flash'][] = 'sms three'; 
    header("Location: page3.php");

?>