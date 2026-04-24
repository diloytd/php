<?php
    //1
    //Выведите с его помощью элементы с текстом 'l', 'e', 'g' и 'a'.
    $arr = [
		['a', 'b', 'c'],
		['d', 'e', 'f'],
		['g', 'h', 'i'],
		['j', 'k', 'l'],
	];
    echo $arr[3][2];
    echo $arr[1][1];
    echo $arr[2][0];
    echo $arr[0][0];

    //2
    $arr = [[1, 2], [3, 4], [5, 6]];
    $sum = 0;
    for($i = 0; $i < count($arr); $i++) {
        for($j = 0; $j < count($arr[$i]); $j++){
            $sum += $arr[$i][$j];
            
        }
    }
    echo $sum;
?>