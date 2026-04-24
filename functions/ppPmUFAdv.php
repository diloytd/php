<?php
    //1
    //Название функции не отражает того,что делает функция
    //Функция выполняет 2 действия

    //2
    //Название функции
    //Можно использовать вспомогат функцию, а не производить несколько циклов в одной функ.

    	function divideArrays($arr1, $arr2) {
		
		$res1 = getSumArray($arr1);
        $res2 = getSumArray($arr2);
        return $res1 / $res2;
	}

    function getSumArray($arr) {
        $sum = 0;
        foreach($arr as $elem){
            $sum += $elem;
        }
        return $sum;
    }

    //3
    //изменила произвед на сумму, в соотвеств с названием функц.
    	function getSum($arr) {
		$res = 0;
		
		foreach ($arr as $elem) {
			$res += $elem;
		}
		
		return $res;
	}
?>