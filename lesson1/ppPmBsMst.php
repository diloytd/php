<?php
    //1
    $str = 'abc';
	echo $str[-1];
    
    //2
    $num1 = 1;
	$num2 = 2;
	var_dump('result: '. $num1 + $num2);

    //3
    $num = 123;
	echo (string)$num[0];

    //4
    $str = 'abc def';
	echo $str[-1];

    //5
    $num1 = 1;
	$num2 = 2;
	$num3 = 3;
	echo $num1 + $num2 + $num3;

    //6
    echo 1 . 2; 

    //7
    // не учли пробел. начинали счёт с 0.

    //8
    // выводит наэкран начальное значение, потом прибавляет 1

    //9
    $num = 123;
    $num = (string)$num;
	echo $num[0] + $num[1];

    //10
    $str = 'abc';
	echo strlen($str);

    //11
    $a = 24 * 60 * 60;
	echo $a;

    //12
    	echo 1.2 + 1.3;

    //13
    $str = 'abc';
	echo $str[-1];
    
    //14
    $num = (string)123;
	echo $num[0] + $num[1] + $num[2];

    //15
    $a = 123;
	$b = 456;
	$s = $a + $b;
	echo $s;

    //16
    $num1 = (float) '2.5';
	$num2 = (float) '3.5';
	echo $num1 + $num2; 
?>