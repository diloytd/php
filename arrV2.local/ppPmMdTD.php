<?php
	$arr = [
		[
			[1, 2],
			[3, 4],
		],
		[
			[5, 6],
			[7, 8],
		],
	];
    $arr2 = array_merge(...$arr);
    print_r($arr2);
    echo "<hr>";
    $arr3 = array_merge(...$arr2);

    print_r($arr3);
    echo array_sum($arr3);
    // $a = ['a','b'];
    // $b= ['c','d'];
    // print_r([...$b,...$a]);
    // абстракция это лес, конкретика это дерево.

?>