<?php
    //1
    function func1() {
		return 3;
	}
	function func2() {
		return 5;
	}
	
	$res = func1() + func2();
	echo $res;

    //2
    function sum($arr) {
		$res = 0;
		
		foreach ($arr as $elem) {
			$res += $elem;
		
		}
			return $res;
	}
	
	echo sum([1, 2, 3, 4, 5]);

    //3
    	$arr = [1, 2, 3, 4, 5];
	
	function func($arr) {
		$res = 0;
		
		foreach ($arr as $elem) {
			$res += $elem;
		}
		
		echo $res;
        //или return
	}
	
	 func([1,2,3,4]);

     //4
     	function func11() {
		return 3;
	}
	function func12() {
		return 5;
	}
	
	echo func11() + func12();

    //5
    	$res = getSum([1, 2, 3, 4, 5]);
	echo $res;
	
	function getSum($arr) {
		$sum = 0;
		
		foreach ($arr as $elem) {
			$sum += $elem;
		}
		return $sum;
	}

    //6
    	function add($num) {
		if ($num <= 9) {
			return "0" . $num;
		}
        return $num;
	}

    //7
    var_dump(isPrime(13)); // должен вывести true
	var_dump(isPrime(12)); // должен вывести false
	
	function isPrime($num) {
		for ($i = 2; $i < $num; $i++) {
			return $num % $i !== 0;
			
		}
		return false;
	}

?>