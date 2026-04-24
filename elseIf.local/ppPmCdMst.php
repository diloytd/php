<?php 
    //1
    	$num1 = '1';
	$num2 = '2';
	
	if ($num1 + $num2 == '3') {
		echo '+++'; // должно вывести это
	} else {
		echo '---';
	}

    //2
    $num = 123;
	
	if (((string)$num)[0] == 1) {
		echo '+++';
	} else {
		echo '---';
	}

    //4
    $num4 = 123;
	$str4 = (string) $num4;
	
	if (((int)$str4[0] )=== 1) {
		echo '+++';
	} else {
		echo '---';
	}

    //5
    	$num = 12;
	//echo strlen((string)$num);
	if (strlen((string)$num) === 2) {
		echo '+++';
	} else {
		echo '---';
	}

    //6
    	$num = 123;
	$str = (string) $num;
	
	if ($str[0] === '1') {
		echo '+++';
	} else {
		echo '---';
	}

    //7
    $num = 12;
	$str = (int) $num;
	
	if (strlen($str) === 2) { //strlen автоматически преобр число в строку
		echo '+++';
	} else {
		echo '---';
	}

    //8
    	$num = 1;
	
	if ($num !== 1 or $num !== 2) { //false or true = true
		echo '+++';
	} else {
		echo '---'; // должно вывести это
	}


    //9
    	$var1 = '1';
	$var2 = '2';
	
	if ($var1 + 1 === $var2) { // $var1 + 1 преобраз в число и ===  не дает привед. типов
		echo '+++'; // должно сработать это
	} else {
		echo '---';
	}

?>