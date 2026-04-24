<?php 
    //1
    for($i = 0; $i <= 100; $i++) {
        echo "<br> $i <br>";
    }

    //2
    for($i = 100; $i >= 0; $i--) {
        echo "<br> $i <br>";
    }

    //3
    for($i = 0; $i <= 100; $i+=2) {
        echo "<br> $i <br>";
    }

    //4
    $arr = [];
    for($i = 0; $i <=10; $i ++) {
        $arr[$i] = "x";
    }
    var_dump($arr);

    //5
   $arr =[];
    for($i = 0; $i <=10; $i ++) {
        $arr[$i] = $i;
    }
    var_dump($arr);

    //6
    $arr = [3,33,44,2,6,0];
    foreach($arr as $elem) {
        if($elem > 0 && $elem < 10){
            echo $elem;
        }
    }

    //7
    $arr = [3,33,44,2,6,0];
    $flag = false;
    foreach($arr as $elem) {
        if($elem == 5) {
            echo $flag = true;
        }
        else {
            echo $flag = false;
        }
    }

    //8
    $arr = [3,33,44,2,6,5,0];
    
    foreach($arr as $elem) {
        if($elem == 5) {
           echo "yes";
           break; 
        }
       }

       //8, 9
       
        $arr = [3,33,44,2,6,5,0];
        $sum = 0;
        $sumSquare = 0;
       foreach($arr as $elem) {
            $sum += $elem;
            $sumSquare += $elem ** 2;
       }
       echo $sum;
       echo $sumSquare;

       //10
       $arr = [1,2,3];
        $sum = 0;
        $sumMid = 0;
          for($i = 0; $i < count($arr); $i++){
               $sum += $arr[$i];
           }
           
       $sumMid = $sum / count($arr);
       echo $sum . "<br>";
       echo $sumMid;

       //11
       $num = 5;
        $a = 1;

        while ($num - 1 >= 1) {
        $a *= $num;
        $num--;
    
        }
        echo $a;

        //12
     	$arr = [
		'employee1' => 100,
		'employee2' => 200,
		'employee3' => 300,
		'employee4' => 400,
		'employee5' => 500,
		'employee6' => 600,
		'employee7' => 700,
	];
    foreach($arr as $i => $key) {
        $key += $key * 0.1 ;
        echo $key . "<br>";
    }

    //13
    $arr = [
		'employee1' => 100,
		'employee2' => 200,
		'employee3' => 300,
		'employee4' => 400,
		'employee5' => 500,
		'employee6' => 600,
		'employee7' => 700,
	];
    foreach($arr as $i => $key) {
        if($key <= 400){
             $key += $key * 0.1 ;
        echo $key . "<br>";
        }
        }
    //14
    //Найдите сумму ключей этого массива и поделите ее на сумму значений.
    $arr = [1 => 6, 2 => 7, 3 => 8, 4 => 9, 5 => 10];
    $sumKey = 0;
    $sumValue = 0;
    $sum;
    foreach($arr as $key => $val){
        $sumKey += $key;
        $sumValue += $val;

    }    
    $sum = $sumKey /$sumValue;
    echo $sum;

    //15
    	$arr = ['a' => 1, 'b' => 2, 'c' => 3, 'd' => 4, 'e' 
		=> 5]; 
        $keys = [];
        $value = [];
        foreach($arr as $key => $val){
        $keys[] = $key;
        $value[] = $val;

    }    
    var_dump($keys);
    var_dump ($value);

    //16
    	$arr = [
		1 => 125,
		2 => 225,
		3 => 128,
		4 => 356,
		5 => 145,
		6 => 281,
		7 => 452,
	];
    $newArr= [];
    foreach($arr as $key => $val) {
        $val = (string)$val;
        if($val[0] == 1 || $val[0] ==2){
            $newArr[] = (int)$val;
        }
    }
    var_dump($newArr);


?>