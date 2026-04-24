<?php
echo "<hr>";
echo "<hr>";
	$arr = [
		[
			[1, 2, 3],
			[6, 7, 8],
			[3, 8, 4],
			[6, 7, 9],
		],
		[
			[9, 1, 2],
			[4, 5, 6],
		],
		[
			[9, 1, 2],
			[4, 5, 6],
			[5, 6, 3],
		],
	];
    $sum = 0;
    foreach($arr  as $e) {
        foreach($e as $sube) {
            foreach($sube as $subsube ) {
                $sum +=$subsube;
            }
        }
    }
    echo $sum;