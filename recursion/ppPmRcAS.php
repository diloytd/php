<?php
    //1
	$arr = ['a' => 1, 'b' => 2, 'c' => 3, 'd' => 4, 'e' 
		=> 5]; 
    $sum = 0;
        function getSum($arr) {
             global $sum;
            $elem = array_shift($arr);
            $sum += $elem;
           echo $sum;
            if(count($arr) !== 0) {
                getSum($arr);
                
            }
            return $sum;
        }
        getSum($arr);

     //1
     $arr1 = ['a' => 1, 'b' => 2, 'c' => 3, 'd' => 4, 'e' 
		=> 5];
        
        function getSum1 ($arr1) {
            $sum = array_shift($arr1);

            if(count($arr1) !== 0) {
                $sum += getSum1($arr1);
            }
            return $sum;
        }
?>