<?php
    //1
       $arr = ['a' => 1, 'b' => 2, 'c' => 3, 'd' => 4, 'e' 
		=> 5]; 

        function getArr($arr) {
           
            print_r(key($arr));
            print_r(current($arr));
            array_shift($arr);
            if(count($arr) !== 0 ) {
                getArr($arr);
                
            }
};
getArr($arr);
?>