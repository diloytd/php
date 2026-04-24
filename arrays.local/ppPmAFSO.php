<?php
    //1
    $arr1 = [1, 2, 3, 4, 5];
	$arr2 = [3, 4, 5, 6, 7];
    $arr12 = array_intersect($arr1, $arr2);
    print_r($arr12);

    //2
    $arr3 = [1, 2, 3, 4, 5];
	$arr4 = [3, 4, 5, 6, 7];
    $arr34 = array_diff($arr3, $arr4);
    print_r($arr34);
    ?>