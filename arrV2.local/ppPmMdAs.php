<?php
	$arr = [
		'boys'  => [1 => 'John', 2 => 'Jack', 3 => 'Ryan'],
		'girls' => [1 => 'Emma', 2 => 'Lily', 3 => 'Anna'],
	];
    echo $arr['boys'][1];
    echo $arr['girls'][1];
    echo "<hr>";
   
	$arr2 = [
		[
			'name'   => 'user1',
			'age'    => 30,
			'salary' => 1000,
		],
		[
			'name'   => 'user2',
			'age'    => 31,
			'salary' => 2000,
		],
		[
			'name'   => 'user3',
			'age'    => 32,
			'salary' => 3000,
		],
	];
    $sum = $arr2[0]['salary'] + $arr2[2]['salary'];
    echo $sum;

?>