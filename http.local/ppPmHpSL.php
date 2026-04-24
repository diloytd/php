<?php
	$arr = ['a', 'b', 'c'];
	$key = $_GET['key'];
	
	if (isset($arr[$key])) {
		echo $arr[$key];
	} else {
		header('HTTP/1.1404 Not Found');
		echo 'error';
	}
?>