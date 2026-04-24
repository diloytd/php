<?php
    //1
    $arr = [1, 2, 3, [4, 5, [6, 7]], [8, [9, 10]]];

    function getSum($arr) {
        $sum = 0;
        foreach($arr as $elem) {
            if(is_array($elem)) {
                $sum += getSum($elem);
            }
            else {
                $sum += $elem;
            }
        }
        return $sum;
    }

    //2
    	$arr2 = ['a', ['b', 'c', 'd'], ['e', 'f', ['g', ['j', 
		'k']]]]; 
        function getString($arr2) {
            $str = "";
            foreach($arr2 as $elem) {
                if(is_array($elem)) {
                    $str .= $elem;
                }
                else {
                    $str .= $elem;
                }
            }
            return $str;
        }
?>