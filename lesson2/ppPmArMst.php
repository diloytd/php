<?php
	$arr = [1, 2, 3, 4, 5];
	echo count($arr);

    //2
    $arr = [1, 2, 3, 4, 5];
	echo $arr[count($arr) - 1];

    //3
    	$arr = [1, 2, 3, 4, 5];
	echo $arr[0] + $arr[1] + $arr[2] + $arr[3] + $arr[4];
    
    //4
    	$arr = [1, 2, 3, 4, 5];
	echo count($arr);

    //5
    	$arr = [
		'a' => 1,
		'b' => 2,
		'c' => 3,
	];
	
	echo $arr['a'] + $arr['b'] + $arr['c'];

    //6
    $arr = [
		'a' => 1,
		'b' => 2,
		'c' => 3,
	];
	
	$k = 'a';
	echo $arr[$k];
?>