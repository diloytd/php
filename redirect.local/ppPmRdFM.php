<?php
session_start();
$_SESSION['success'] = "it's ok";
header('Location: page2.php');
 
?>