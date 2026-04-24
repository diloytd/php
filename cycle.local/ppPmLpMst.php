<?php 
    //1
    for ($i = 0; $i <= 10; $i++) {
		echo $i;
	}

    //2
    	for ($i = 10; $i >= 0; $i--) {
		echo $i;
	}

    //3
    //4
    $i = 0;
	
	while ($i <= 10) {
		echo $i;
		$i++;
	}

    //5
    $res = 0;
	
	for ($i = 1; $i <= 10; $i++) {
		$res += $i;
	}
	
	echo $res;

    //6
    $res =1;
	
	for ($i = 1; $i <= 10; $i++) {
		$res *= $i;
	}
	
	echo $res;

    //7
     $arr = [1, 2, 3, 4, 5];

	foreach ($arr as $i => $elem) {
	 echo $arr[$i] = $elem ** 2;
	}
	
	var_dump($arr);

    //8
    $arr = [];
	
	for ($i = 1; $i <= 5; $i++) {
		$arr[] = $i;
	}
	
	var_dump($arr);

    //9
    $res = '';
	$flag = false;
	foreach ($arr as $elem) {
		if ($elem === 3) {
			$flag = true;
		}
	}
	if($flag == true){
	    $res = "+++";
	}
	else {
	    $res = "---";
	}
	
	echo $res;

    //10
    //11

    //12
    	$i = 10;
	
	while ($i >= 0) {
		echo $i;
		$i--;
	}

    //13
    	$arr = [1, 2, 3, 4, 5];
	
	foreach ($arr as $elem) {
		if ($elem % 2 == 0) {
			echo $elem;
		}
	}

    //14
    	$i = 10;
	while ($i >= 1) {
		echo $i;
		$i--;
	}
?>
?>